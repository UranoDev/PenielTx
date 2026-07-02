<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\PermissionRegistrar;

class InitialDataImportSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Limpiar caché de Spatie antes de insertar
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $users = [
            ["id"=>2,"name"=>"Administrador Peniel","email"=>"admin@penieltequis.org","email_verified_at"=>"2026-07-02 03:10:48","password"=>'$2y$12$VfK2m3kKeXc3YaPWCkj8Oepaf0XeeyIsL09G.NSGAb0jipcQ0gkpi',"remember_token"=>"73J45lLFCWx3VAWLJdcNJJUQ8tdX18H3wiYNyydC4Ev7lCW2lL9UsU2KAiAy","is_active"=>1,"created_at"=>"2026-07-01 23:03:50","updated_at"=>"2026-07-02 03:10:48","stripe_id"=>null,"pm_type"=>null,"pm_last_four"=>null,"trial_ends_at"=>null],
            ["id"=>3,"name"=>"Test User","email"=>"test@example.com","email_verified_at"=>"2026-07-01 23:03:50","password"=>'$2y$12$Ci2xXFw6vmTBe4wApMp/KuzRq/NSV/1R1Pgr5edhyrm9Jz03W4bzi',"remember_token"=>"53W9i44DCF","is_active"=>1,"created_at"=>"2026-07-01 23:03:50","updated_at"=>"2026-07-01 23:03:50","stripe_id"=>null,"pm_type"=>null,"pm_last_four"=>null,"trial_ends_at"=>null]
        ];

        $permissions = [
            ["id"=>1,"name"=>"manage settings","guard_name"=>"web","created_at"=>"2026-07-01 23:03:49","updated_at"=>"2026-07-01 23:03:49"],
            ["id"=>2,"name"=>"manage users","guard_name"=>"web","created_at"=>"2026-07-01 23:03:49","updated_at"=>"2026-07-01 23:03:49"],
            ["id"=>3,"name"=>"manage locations","guard_name"=>"web","created_at"=>"2026-07-01 23:03:49","updated_at"=>"2026-07-01 23:03:49"],
            ["id"=>4,"name"=>"manage services","guard_name"=>"web","created_at"=>"2026-07-01 23:03:49","updated_at"=>"2026-07-01 23:03:49"],
            ["id"=>5,"name"=>"manage credos","guard_name"=>"web","created_at"=>"2026-07-01 23:03:49","updated_at"=>"2026-07-01 23:03:49"],
            ["id"=>6,"name"=>"manage ministries","guard_name"=>"web","created_at"=>"2026-07-01 23:03:49","updated_at"=>"2026-07-01 23:03:49"],
            ["id"=>7,"name"=>"manage team","guard_name"=>"web","created_at"=>"2026-07-01 23:03:49","updated_at"=>"2026-07-01 23:03:49"],
            ["id"=>8,"name"=>"manage sermons","guard_name"=>"web","created_at"=>"2026-07-01 23:03:49","updated_at"=>"2026-07-01 23:03:49"],
            ["id"=>9,"name"=>"view donations","guard_name"=>"web","created_at"=>"2026-07-01 23:03:49","updated_at"=>"2026-07-01 23:03:49"],
            ["id"=>10,"name"=>"manage contact","guard_name"=>"web","created_at"=>"2026-07-01 23:03:49","updated_at"=>"2026-07-01 23:03:49"],
            ["id"=>11,"name"=>"manage reservations","guard_name"=>"web","created_at"=>"2026-07-01 23:03:49","updated_at"=>"2026-07-01 23:03:49"]
        ];

        $roles = [
            ["id"=>1,"name"=>"Admin","guard_name"=>"web","created_at"=>"2026-07-01 23:03:49","updated_at"=>"2026-07-01 23:03:49"],
            ["id"=>2,"name"=>"Editor","guard_name"=>"web","created_at"=>"2026-07-01 23:03:49","updated_at"=>"2026-07-01 23:03:49"],
            ["id"=>3,"name"=>"Servidor","guard_name"=>"web","created_at"=>"2026-07-01 23:03:49","updated_at"=>"2026-07-01 23:03:49"]
        ];

        $role_has_permissions = [
            ["permission_id"=>1,"role_id"=>1],["permission_id"=>2,"role_id"=>1],["permission_id"=>3,"role_id"=>1],["permission_id"=>4,"role_id"=>1],["permission_id"=>5,"role_id"=>1],["permission_id"=>6,"role_id"=>1],["permission_id"=>7,"role_id"=>1],["permission_id"=>8,"role_id"=>1],["permission_id"=>9,"role_id"=>1],["permission_id"=>10,"role_id"=>1],["permission_id"=>11,"role_id"=>1],["permission_id"=>3,"role_id"=>2],["permission_id"=>4,"role_id"=>2],["permission_id"=>5,"role_id"=>2],["permission_id"=>6,"role_id"=>2],["permission_id"=>7,"role_id"=>2],["permission_id"=>8,"role_id"=>2],["permission_id"=>10,"role_id"=>2],["permission_id"=>11,"role_id"=>2],["permission_id"=>4,"role_id"=>3],["permission_id"=>6,"role_id"=>3],["permission_id"=>10,"role_id"=>3],["permission_id"=>11,"role_id"=>3]
        ];

        $model_has_roles = [
            ["role_id"=>1,"model_type"=>"App\\Models\\User","model_id"=>2]
        ];

        $locations = [
            ["id"=>1,"name"=>"Sede Principal Tequisquiapan","address"=>"Gregorio Moreno 16, Adolfo López Mateos, 76753 Tequisquiapan, Qro., México","latitude"=>"20.52731900","longitude"=>"-99.91012400","is_active"=>1,"created_at"=>"2026-07-02 01:03:29","updated_at"=>"2026-07-02 19:39:55"],
            ["id"=>2,"name"=>"Célula Colonia","address"=>"Av. Juárez 45, Centro, 76800 San Juan del Río, Qro., México","latitude"=>"20.38888900","longitude"=>"-100.00000000","is_active"=>1,"created_at"=>"2026-07-02 01:03:29","updated_at"=>"2026-07-02 18:48:08"],
            ["id"=>3,"name"=>"Célula Vista Alta","address"=>"Geranio, Vista Alta, Barrio de los Tepetates, 76755 Tequisquiapan, Qro., Mexico","latitude"=>"20.51241600","longitude"=>"-99.87963840","is_active"=>1,"created_at"=>"2026-07-02 18:50:02","updated_at"=>"2026-07-02 19:03:52"]
        ];

        $services = [
            ["id"=>1,"name"=>"Servicio Familiar de Celebración","description"=>"Nuestra reunión principal de alabanza, adoración y enseñanza de la Palabra de Dios para toda la familia.","image_path"=>null,"location_id"=>1,"type"=>"hibrido","virtual_link"=>"https://www.youtube.com/@PenielTequisquiapan","schedule_days"=>"[\"Sunday\"]","schedule_time"=>"10:00:00","schedule_end_time"=>"12:00:00","is_active"=>1,"created_at"=>"2026-07-02 01:52:23","updated_at"=>"2026-07-02 19:13:05"],
            ["id"=>2,"name"=>"Reunión de Oración","description"=>"Un tiempo de intercesión unida, clamor ferviente, alabanza y búsqueda de milagros para las familias.","image_path"=>null,"location_id"=>2,"type"=>"presencial","virtual_link"=>null,"schedule_days"=>"[\"Tuesday\"]","schedule_time"=>"19:00:00","schedule_end_time"=>"21:00:00","is_active"=>1,"created_at"=>"2026-07-02 01:52:23","updated_at"=>"2026-07-02 19:04:40"],
            ["id"=>3,"name"=>"Estudio Bíblico Aprendamos Juntos","description"=>"Profundiza en el conocimiento de las escrituras de manera interactiva mientras crecemos en comunión y amor mutuo.","image_path"=>null,"location_id"=>2,"type"=>"presencial","virtual_link"=>null,"schedule_days"=>"[\"Thursday\"]","schedule_time"=>"20:00:00","schedule_end_time"=>"21:00:00","is_active"=>1,"created_at"=>"2026-07-02 01:52:23","updated_at"=>"2026-07-02 19:06:39"]
        ];

        $ministries = [
            ["id"=>1,"name"=>"Peniel Kids (Niños)","description"=>"Un espacio seguro y dinámico donde los niños de 3 a 12 años aprenden verdades bíblicas de forma interactiva y divertida.","image_path"=>null,"location_id"=>1,"schedule_text"=>"todos los domingos a las 10:00","is_active"=>1,"created_at"=>"2026-07-02 03:10:48","updated_at"=>"2026-07-02 03:10:48"],
            ["id"=>2,"name"=>"Jóvenes Peniel (Youth)","description"=>"Comunidad de adolescentes y jóvenes apasionados por conocer a Dios, construir amistades firmes y transformar su entorno.","image_path"=>null,"location_id"=>1,"schedule_text"=>"todos los sábados a las 17:00","is_active"=>1,"created_at"=>"2026-07-02 03:10:48","updated_at"=>"2026-07-02 03:10:48"],
            ["id"=>3,"name"=>"Células en Hogares (Grupos de Conexión)","description"=>"Grupos pequeños que se reúnen semanalmente en diferentes hogares para orar, compartir la Palabra y crecer en comunión familiar.","image_path"=>null,"location_id"=>null,"schedule_text"=>"los miércoles a las 19:30","is_active"=>1,"created_at"=>"2026-07-02 03:10:48","updated_at"=>"2026-07-02 03:10:48"],
            ["id"=>4,"name"=>"Ministerio de Alabanza","description"=>"Servidores comprometidos a guiar a la congregación a la presencia del Señor a través de la música, el canto y la adoración genuina.","image_path"=>null,"location_id"=>1,"schedule_text"=>"los jueves a las 18:30","is_active"=>1,"created_at"=>"2026-07-02 03:10:48","updated_at"=>"2026-07-02 03:10:48"],
            ["id"=>5,"name"=>"Ujieres y Bienvenida","description"=>"Nuestra misión es recibir con amor, orden y amabilidad a cada persona que cruza las puertas del templo.","image_path"=>null,"location_id"=>1,"schedule_text"=>"todos los domingos a las 09:30","is_active"=>1,"created_at"=>"2026-07-02 03:10:48","updated_at"=>"2026-07-02 03:10:48"],
            ["id"=>6,"name"=>"Acción Social y Misiones","description"=>"Extendemos el amor práctico de Jesús mediante ayuda alimentaria, visitas comunitarias y apoyo social a familias vulnerables.","image_path"=>null,"location_id"=>2,"schedule_text"=>"los sábados a las 10:00","is_active"=>1,"created_at"=>"2026-07-02 03:10:48","updated_at"=>"2026-07-02 03:10:48"]
        ];

        $team_members = [
            ["id"=>1,"name"=>"Pr. Salvador Hernandez","position"=>"Pastor Principal","photo_path"=>"https://images.unsplash.com/photo-1500648767791-00dcc994a43e?q=80&w=400&auto=format&fit=crop","bio"=>"Con más de 15 años de ministerio y un profundo amor por la enseñanza expositiva. Esteban lidera la visión pastoral, consejería y la predicación dominical de la iglesia Peniel.","sort_order"=>10,"tag"=>"Fundador","is_active"=>1,"created_at"=>"2026-07-02 03:10:48","updated_at"=>"2026-07-02 19:15:08"],
            ["id"=>2,"name"=>"Diseñadora Vale","position"=>"Audio Visual","photo_path"=>"https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?q=80&w=400&auto=format&fit=crop","bio"=>"Apasionado por el desarrollo de la vida comunitaria en los hogares. Carlos coordina la red de células, capacitaciones bíblicas familiares y el soporte logístico.","sort_order"=>30,"tag"=>"Servicio","is_active"=>1,"created_at"=>"2026-07-02 03:10:48","updated_at"=>"2026-07-02 19:16:06"],
            ["id"=>3,"name"=>"Pasora Angelica Said","position"=>"Directora de Educación Infantil","photo_path"=>"https://images.unsplash.com/photo-1544005313-94ddf0286df2?q=80&w=400&auto=format&fit=crop","bio"=>"Diana dirige al equipo de maestras de Peniel Kids, asegurando que cada niño de la congregación aprenda las historias sagradas en un entorno interactivo y muy seguro.","sort_order"=>20,"tag"=>"Peniel Kids","is_active"=>1,"created_at"=>"2026-07-02 03:10:48","updated_at"=>"2026-07-02 19:16:15"]
        ];

        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        DB::table('users')->truncate();
        DB::table('roles')->truncate();
        DB::table('permissions')->truncate();
        DB::table('model_has_roles')->truncate();
        DB::table('role_has_permissions')->truncate();
        DB::table('locations')->truncate();
        DB::table('services')->truncate();
        DB::table('ministries')->truncate();
        DB::table('team_members')->truncate();

        DB::table('users')->insert($users);
        DB::table('permissions')->insert($permissions);
        DB::table('roles')->insert($roles);
        DB::table('role_has_permissions')->insert($role_has_permissions);
        DB::table('model_has_roles')->insert($model_has_roles);
        DB::table('locations')->insert($locations);
        DB::table('services')->insert($services);
        DB::table('ministries')->insert($ministries);
        DB::table('team_members')->insert($team_members);

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // Limpiar caché de Spatie después de insertar
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $this->command->info('Datos de Usuarios, Roles, Localidades, Servicios, Ministerios y Pastores importados exitosamente.');
    }
}