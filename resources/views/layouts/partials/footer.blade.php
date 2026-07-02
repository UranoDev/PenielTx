<!-- FOOTER & WHATSAPP INTEGRATION -->
<footer class="bg-[#040C22] text-gray-400 pt-16 pb-8 border-t border-white/5 relative">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- CTA WhatsApp Section (Integrated inside footer) -->
        <div class="bg-gradient-to-r from-navy via-[#071333] to-[#0a1840] rounded-3xl p-8 sm:p-10 border border-white/10 shadow-2xl mb-16 flex flex-col lg:flex-row justify-between items-center gap-8 relative overflow-hidden">
            <div class="absolute -right-10 -bottom-10 h-32 w-32 bg-whatsapp/10 rounded-full blur-2xl"></div>
            <div class="text-center lg:text-left">
                <h3 class="font-serif text-2xl font-bold text-white mb-2">¿Tienes preguntas o necesitas oración?</h3>
                <p class="text-sm text-sky-100/70 max-w-xl">
                    Nuestros pastores y líderes están listos para escucharte y orar por ti de manera absolutamente privada. Escríbenos directamente por WhatsApp.
                </p>
            </div>
            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', function_exists('setting') ? setting('whatsapp_number', '52123456789') : '52123456789') }}?text={{ urlencode('Necesito hablar con un Pastor') }}" target="_blank" class="bg-whatsapp hover:bg-whatsapp/90 text-white font-bold px-8 py-4 rounded-full shadow-lg hover:shadow-whatsapp/30 hover:-translate-y-0.5 transition-all duration-300 flex items-center gap-2 text-base shrink-0">
                <i class="fa-brands fa-whatsapp text-2xl"></i> Conversa con un Pastor
            </a>
        </div>

        <!-- Footer Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-12">
            <!-- Branding & Logo -->
            <div class="space-y-4">
                <a href="{{ url('/') }}" class="flex items-center gap-3">
                    <img src="{{ function_exists('setting') && setting('site_logo') ? asset(setting('site_logo')) : asset('logo.jpeg') }}" alt="Peniel Tequis" class="h-12 w-12 rounded-full object-cover border border-white/10">
                    <div class="flex flex-col">
                        <span class="font-serif font-bold text-white text-lg leading-none">
                            {{ function_exists('setting') ? setting('site_name_short', 'Peniel') : 'Peniel' }}
                        </span>
                        <span class="text-[10px] font-semibold tracking-wider text-gold uppercase mt-1">
                            {{ function_exists('setting') ? setting('site_location_short', 'Tequisquiapan') : 'Tequisquiapan' }}
                        </span>
                    </div>
                </a>
                <p class="text-sm text-gray-400 leading-relaxed">
                    Una comunidad cristiana en Tequisquiapan, Querétaro. Un lugar consagrado a compartir la verdad del evangelio y el amor sanador de Jesús.
                </p>
                <div class="flex gap-4 pt-2">
                    <a href="{{ function_exists('setting') ? setting('facebook_url', 'https://facebook.com') : 'https://facebook.com' }}" target="_blank" class="h-10 w-10 rounded-full bg-white/5 hover:bg-white/10 hover:text-gold flex items-center justify-center text-white transition-all" aria-label="Facebook">
                        <i class="fa-brands fa-facebook-f text-sm"></i>
                    </a>
                    <a href="{{ function_exists('setting') ? setting('instagram_url', 'https://instagram.com') : 'https://instagram.com' }}" target="_blank" class="h-10 w-10 rounded-full bg-white/5 hover:bg-white/10 hover:text-gold flex items-center justify-center text-white transition-all" aria-label="Instagram">
                        <i class="fa-brands fa-instagram text-sm"></i>
                    </a>
                    <a href="{{ function_exists('setting') ? setting('youtube_url', 'https://youtube.com') : 'https://youtube.com' }}" target="_blank" class="h-10 w-10 rounded-full bg-white/5 hover:bg-white/10 hover:text-gold flex items-center justify-center text-white transition-all" aria-label="YouTube">
                        <i class="fa-brands fa-youtube text-sm"></i>
                    </a>
                </div>
            </div>

            <!-- Navigation Links -->
            <div>
                <h4 class="font-serif font-bold text-white text-base mb-6">Enlaces Rápidos</h4>
                <ul class="space-y-3.5 text-sm">
                    <li><a href="{{ url('/') }}" class="hover:text-gold hover:translate-x-1 inline-block transition-all">Inicio</a></li>
                    <li><a href="{{ url('/quienes-somos') }}" class="hover:text-gold hover:translate-x-1 inline-block transition-all">¿Quiénes Somos?</a></li>
                    <li><a href="{{ url('/ministerios') }}" class="hover:text-gold hover:translate-x-1 inline-block transition-all">Ministerios</a></li>
                    <li><a href="{{ url('/recursos') }}" class="hover:text-gold hover:translate-x-1 inline-block transition-all">Recursos Multimedia</a></li>
                    <li><a href="{{ url('/donaciones') }}" class="hover:text-gold hover:translate-x-1 inline-block transition-all">Generosidad / Ofrendar</a></li>
                    <li><a href="{{ url('/contacto') }}" class="hover:text-gold hover:translate-x-1 inline-block transition-all">Contacto y Consejería</a></li>
                </ul>
            </div>

            <!-- Meeting Times -->
            <div>
                <h4 class="font-serif font-bold text-white text-base mb-6">Horarios de Reunión</h4>
                <ul class="space-y-3.5 text-sm">
                    <li class="flex justify-between items-start border-b border-white/5 pb-2">
                        <div>
                            <span class="font-medium text-white block">Domingos</span>
                            <span class="text-xs text-gray-500">Servicio General / Niños</span>
                        </div>
                        <span class="text-gold font-semibold">11:00 AM</span>
                    </li>
                    <li class="flex justify-between items-start border-b border-white/5 pb-2">
                        <div>
                            <span class="font-medium text-white block">Miércoles</span>
                            <span class="text-xs text-gray-500">Estudio de la Biblia</span>
                        </div>
                        <span class="text-gold font-semibold">07:00 PM</span>
                    </li>
                </ul>
            </div>

            <!-- Official Contact -->
            <div>
                <h4 class="font-serif font-bold text-white text-base mb-6">Información Oficial</h4>
                <ul class="space-y-4 text-sm">
                    <li class="flex gap-3">
                        <i class="fa-solid fa-location-dot text-gold mt-1 shrink-0"></i>
                        <span>{{ function_exists('setting') ? setting('office_address', 'Tequisquiapan, Querétaro, México.') : 'Tequisquiapan, Querétaro, México.' }}</span>
                    </li>
                    <li class="flex gap-3">
                        <i class="fa-solid fa-envelope text-gold mt-1 shrink-0"></i>
                        <a href="mailto:{{ function_exists('setting') ? setting('office_email', 'contacto@penieltequis.org') : 'contacto@penieltequis.org' }}" class="hover:text-white transition-colors">
                            {{ function_exists('setting') ? setting('office_email', 'contacto@penieltequis.org') : 'contacto@penieltequis.org' }}
                        </a>
                    </li>
                    <li class="flex gap-3">
                        <i class="fa-solid fa-phone text-gold mt-1 shrink-0"></i>
                        <span class="text-gray-300">Oficina: {{ function_exists('setting') ? setting('office_phone', '+52 414 123 4567') : '+52 414 123 4567' }}</span>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Bottom Copyright -->
        <div class="pt-8 border-t border-white/5 flex flex-col sm:flex-row justify-between items-center gap-4 text-xs text-gray-500">
            <p>&copy; {{ date('Y') }} {{ function_exists('setting') ? setting('site_name', 'Iglesia Cristiana Peniel Tequisquiapan') : 'Iglesia Cristiana Peniel Tequisquiapan' }}. Todos los derechos reservados.</p>
            <div class="flex gap-4">
                <a href="#" class="hover:text-white">Aviso de Privacidad</a>
                <a href="#" class="hover:text-white">Términos de Uso</a>
            </div>
        </div>
    </div>
</footer>

<!-- FLOATING WHATSAPP BUTTON -->
<a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', function_exists('setting') ? setting('whatsapp_number', '52123456789') : '52123456789') }}?text={{ urlencode('Quiero más información de ' . url()->current()) }}" target="_blank" rel="noopener noreferrer"
   class="fixed bottom-6 right-6 z-50 bg-whatsapp hover:bg-whatsapp/90 text-white h-14 w-14 rounded-full shadow-lg hover:shadow-whatsapp/40 flex items-center justify-center text-2xl hover:-translate-y-0.5 transition-all duration-300 group focus:outline-none focus:ring-4 focus:ring-whatsapp/40"
   aria-label="Conversa con un pastor por WhatsApp">
    <i class="fa-brands fa-whatsapp"></i>
    <span class="absolute right-full mr-3 whitespace-nowrap bg-navy text-white text-xs font-semibold px-3 py-1.5 rounded-lg shadow-md opacity-0 group-hover:opacity-100 group-focus:opacity-100 pointer-events-none transition-opacity duration-300 hidden sm:block">Conversa con un Pastor</span>
</a>