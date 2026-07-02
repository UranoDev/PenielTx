<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\File;

class GenerateTranslationDraftCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'i18n:generate-draft {--force : Sobrescribe el borrador existente si ya existe}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Genera un borrador de traducción al inglés (en) desde español (es) de forma semiautomática.';

    /**
     * Predefined local dictionary for instant, perfect translations of key terms.
     *
     * @var array
     */
    protected array $dictionary = [
        'Inicio' => 'Home',
        '¿Quiénes Somos?' => 'About Us',
        'Ministerios' => 'Ministries',
        'Recursos' => 'Resources',
        'Donaciones' => 'Donations',
        'Contacto' => 'Contact',
        'Soy Nuevo' => 'I Am New',
        'Dashboard' => 'Dashboard',
        'Perfil' => 'Profile',
        'Cerrar Sesión' => 'Log Out',
        'Iniciar Sesión' => 'Log In',
        'Iglesia Cristiana Peniel' => 'Peniel Christian Church',
        'Un lugar para conocer a Dios y caminar en comunidad' => 'A place to know God and walk in community',
        '"Un lugar para sanar, crecer y compartir el amor de Dios." Somos una congregación en Tequisquiapan, Querétaro, listos para recibirte con los brazos abiertos.' => '"A place to heal, grow and share the love of God." We are a congregation in Tequisquiapan, Queretaro, ready to receive you with open arms.',
        'Planifica tu visita' => 'Plan your visit',
        'Ver prédicas' => 'Watch sermons',
        'Nuestra Esencia' => 'Our Essence',
        'Aquí hay un lugar para ti y tu familia' => 'There is a place here for you and your family',
        'Creemos firmemente en que Dios tiene un propósito maravilloso para cada vida. En la Iglesia Peniel Tequis, no nos importa de dónde vienes ni en qué etapa de tu camino espiritual te encuentres; nuestro deseo es ser un refugio de amor, sanidad y restauración.' => 'We firmly believe that God has a wonderful purpose for every life. At Peniel Tequis Church, we do not care where you come from or what stage of your spiritual journey you are in; our desire is to be a haven of love, healing, and restoration.',
        'Nos reunimos para adorar a Jesús, ser instruidos de manera fiel y práctica en Su Palabra, y construir lazos de comunidad reales y significativos. Queremos caminar a tu lado, apoyándote para que puedas crecer en tu fe y compartir la luz del evangelio con tu entorno.' => 'We gather to worship Jesus, be instructed in a faithful and practical way in His Word, and build real and meaningful community bonds. We want to walk by your side, supporting you so you can grow in your faith and share the light of the gospel with your surroundings.',
        'Conoce más sobre nuestra fe e historia' => 'Learn more about our faith and history',
        'Horarios y Ubicación' => 'Schedules and Location',
        'Acompáñanos en nuestras reuniones' => 'Join us in our meetings',
        'Queremos que tu visita sea lo más cómoda posible. Encuéntranos de manera presencial o conéctate en línea a nuestras transmisiones.' => 'We want your visit to be as comfortable as possible. Find us in person or connect online to our broadcasts.',
        'Reunión General de Domingo' => 'Sunday General Meeting',
        'Estudio de la Biblia' => 'Bible Study',
        'Horarios de Reunión' => 'Meeting Schedules',
        'Servicio General / Niños' => 'General Service / Children',
        '¿Tienes preguntas o necesitas oración?' => 'Do you have questions or need prayer?',
        'Nuestros pastores y líderes están listos para escucharte y orar por ti de manera absolutamente privada. Escríbenos directamente por WhatsApp.' => 'Our pastors and leaders are ready to listen and pray for you absolutely privately. Write to us directly via WhatsApp.',
        'Conversa con un Pastor' => 'Chat with a Pastor',
        'Enlaces Rápidos' => 'Quick Links',
        'Información Oficial' => 'Official Information',
        'Todos los derechos reservados.' => 'All rights reserved.',
        'Aviso de Privacidad' => 'Privacy Policy',
        'Términos de Uso' => 'Terms of Use',
        'Domingo' => 'Sunday',
        'Lunes' => 'Monday',
        'Martes' => 'Tuesday',
        'Miércoles' => 'Wednesday',
        'Jueves' => 'Thursday',
        'Viernes' => 'Friday',
        'Sábado' => 'Saturday',
    ];

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->info('Iniciando la generación de borrador de traducción (es -> en)...');

        $esPath = base_path('lang/es');
        $enPath = base_path('lang/en');

        if (!File::exists($esPath)) {
            $this->error('No se encontró el directorio de origen: ' . $esPath);
            return 1;
        }

        if (!File::exists($enPath)) {
            File::makeDirectory($enPath, 0755, true);
        }

        $files = File::allFiles($esPath);

        foreach ($files as $file) {
            $relativePath = $file->getRelativePathname();
            $enFile = $enPath . '/' . $relativePath;

            if (File::exists($enFile) && !$this->option('force')) {
                $this->warn("El archivo {$relativePath} ya existe en 'lang/en'. Usa --force para sobrescribir.");
                continue;
            }

            $this->info("Procesando archivo: {$relativePath}");

            $esData = require $file->getPathname();

            if (!is_array($esData)) {
                $this->error("El archivo {$relativePath} no devuelve un array PHP.");
                continue;
            }

            $enData = $this->translateArray($esData);

            $content = "<?php\n\nreturn " . $this->formatArray($enData) . ";\n";

            File::put($enFile, $content);
            $this->info("Archivo de traducción borrador generado con éxito: lang/en/{$relativePath}");
        }

        $this->info('¡Borrador de internacionalización en inglés generado correctamente!');
        return 0;
    }

    /**
     * Translate an array recursively.
     */
    protected function translateArray(array $array): array
    {
        $result = [];

        foreach ($array as $key => $value) {
            if (is_array($value)) {
                $result[$key] = $this->translateArray($value);
            } else {
                $result[$key] = $this->translateString($value);
            }
        }

        return $result;
    }

    /**
     * Translate a single string using local dictionary or external API.
     */
    protected function translateString(string $string): string
    {
        // 1. Check local dictionary
        if (isset($this->dictionary[$string])) {
            return $this->dictionary[$string];
        }

        // 2. Fallback to API translation
        try {
            $response = Http::timeout(3)->get('https://api.mymemory.translated.net/get', [
                'q' => $string,
                'langpair' => 'es|en',
            ]);

            if ($response->successful()) {
                $data = $response->json();
                if (isset($data['responseData']['translatedText'])) {
                    return $data['responseData']['translatedText'];
                }
            }
        } catch (\Exception $e) {
            // Silence exceptions, use local fallback
        }

        // 3. Absolute fallback: [Draft] Spanish
        return '[Draft] ' . $string;
    }

    /**
     * Format PHP array to beautiful string representation recursively.
     */
    protected function formatArray(array $array, int $indent = 1): string
    {
        $spaces = str_repeat('    ', $indent);
        $output = "[\n";

        foreach ($array as $key => $value) {
            $formattedKey = var_export($key, true);

            if (is_array($value)) {
                $output .= "{$spaces}{$formattedKey} => " . $this->formatArray($value, $indent + 1) . ",\n";
            } else {
                $formattedValue = var_export($value, true);
                $output .= "{$spaces}{$formattedKey} => {$formattedValue},\n";
            }
        }

        $backSpaces = str_repeat('    ', $indent - 1);
        $output .= "{$backSpaces}]";

        return $output;
    }
}
