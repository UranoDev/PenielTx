@extends('layouts.app')

@section('title', 'Contacto y Consejería')

@section('content')
    <!-- HERO SECTION -->
    <section class="relative bg-navy text-white py-16 sm:py-24 overflow-hidden">
        <div class="absolute inset-0 z-0">
            <img src="https://images.unsplash.com/photo-1423666639041-f56000c27a9a?q=80&w=1600&auto=format&fit=crop" alt="Contacto" class="w-full h-full object-cover object-center opacity-30">
            <div class="absolute inset-0 bg-gradient-to-b from-navy/95 to-navy/70"></div>
            <div class="absolute inset-0 bg-black/20"></div>
        </div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center drop-shadow-xl">
            <span class="text-sm font-bold tracking-wider text-gold uppercase block mb-3 drop-shadow-md">Estamos para servirte</span>
            <h1 class="font-serif text-3xl sm:text-5xl font-bold mb-6">Contacto y Consejería</h1>
            <p class="text-lg sm:text-xl text-sky-50 font-medium max-w-2xl mx-auto leading-relaxed drop-shadow-lg">
                Ponte en contacto con nuestro equipo, comparte tus peticiones de oración o agenda una consejería pastoral privada.
            </p>
        </div>
    </section>

    <!-- MAIN CONTACT & PRAYER FORM SECTION -->
    <section class="py-20 bg-white" id="contacto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-start">
                
                <!-- Left: Contact Details & Map -->
                <div class="lg:col-span-5 space-y-8">
                    <div>
                        <span class="text-sm font-bold tracking-wider text-gold uppercase block mb-3">Canales Oficiales</span>
                        <h2 class="font-serif text-3xl font-bold text-navy">Datos de Contacto</h2>
                        <p class="text-gray-600 mt-2 text-sm">No dudes en llamarnos, escribirnos o visitarnos en nuestras instalaciones.</p>
                    </div>

                    <div class="space-y-4">
                        <div class="flex gap-4 items-start">
                            <div class="h-10 w-10 rounded-xl bg-gold/15 text-gold flex items-center justify-center shrink-0">
                                <i class="fa-solid fa-location-dot"></i>
                            </div>
                            <div>
                                <h4 class="font-serif font-bold text-navy text-sm">Dirección Física</h4>
                                <p class="text-xs text-gray-500 mt-0.5">{{ setting('office_address', 'Tequisquiapan, Querétaro, México.') }}</p>
                            </div>
                        </div>

                        <div class="flex gap-4 items-start">
                            <div class="h-10 w-10 rounded-xl bg-gold/15 text-gold flex items-center justify-center shrink-0">
                                <i class="fa-solid fa-envelope"></i>
                            </div>
                            <div>
                                <h4 class="font-serif font-bold text-navy text-sm">Correo Electrónico</h4>
                                <a href="mailto:{{ setting('office_email', 'contacto@penieltequis.org') }}" class="text-xs text-steel hover:text-navy transition-colors mt-0.5 block">
                                    {{ setting('office_email', 'contacto@penieltequis.org') }}
                                </a>
                            </div>
                        </div>

                        <div class="flex gap-4 items-start">
                            <div class="h-10 w-10 rounded-xl bg-gold/15 text-gold flex items-center justify-center shrink-0">
                                <i class="fa-solid fa-phone"></i>
                            </div>
                            <div>
                                <h4 class="font-serif font-bold text-navy text-sm">Teléfono de Oficina</h4>
                                <p class="text-xs text-gray-500 mt-0.5">Lunes a Viernes · 9:00 AM a 2:00 PM <br>{{ setting('office_phone', '+52 414 123 4567') }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Map Card -->
                    <div class="bg-light p-4 rounded-3xl border border-sky/15">
                        <div class="rounded-2xl overflow-hidden shadow-inner border border-sky/5">
                            <x-google-map :locations="$locations" height="240px" />
                        </div>
                    </div>
                </div>

                <!-- Right: Contact / Prayer Request Form -->
                <div class="lg:col-span-7 bg-light border border-sky/15 p-8 sm:p-10 rounded-3xl shadow-xl space-y-6">
                    <div>
                        <span class="text-xs bg-gold/15 text-gold font-bold px-3 py-1 rounded-full uppercase tracking-wider inline-block">¿Cómo podemos ayudarte?</span>
                        <h3 class="font-serif text-2xl sm:text-3xl font-bold text-navy mt-3">Envíanos un Mensaje</h3>
                        <p class="text-gray-600 text-sm mt-1 leading-relaxed">
                            Escríbenos para compartir tus dudas, comentarios o peticiones de oración privadas. Estaremos encantados de interceder por ti y ayudarte en lo que necesites.
                        </p>
                    </div>

                    @if(session('success'))
                        <div class="p-4 bg-emerald-50 border border-emerald-100 rounded-xl text-emerald-800 text-sm flex items-center gap-2">
                            <i class="fa-solid fa-circle-check text-emerald-600 text-lg"></i>
                            <span>{{ session('success') }}</span>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="p-4 bg-red-50 border border-red-100 rounded-xl text-red-800 text-sm">
                            <div class="flex items-center gap-2 mb-2">
                                <i class="fa-solid fa-circle-exclamation text-red-600 text-lg"></i>
                                <span class="font-semibold">Por favor, corrige los siguientes errores:</span>
                            </div>
                            <ul class="list-disc pl-5 space-y-1">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- Contact Form -->
                    <form action="{{ route('contact.store') }}" method="POST" class="space-y-4 pt-2">
                        @csrf
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-steel mb-2">Nombre completo:</label>
                                <input type="text" name="name" required value="{{ old('name') }}" placeholder="Su nombre" class="w-full px-4 py-3 rounded-xl border border-sky/15 focus:outline-none focus:border-gold text-sm bg-white">
                            </div>
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-steel mb-2">Correo Electrónico:</label>
                                <input type="email" name="email" required value="{{ old('email') }}" placeholder="ejemplo@correo.com" class="w-full px-4 py-3 rounded-xl border border-sky/15 focus:outline-none focus:border-gold text-sm bg-white">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-steel mb-2">Asunto:</label>
                            <input type="text" name="subject" required value="{{ old('subject') }}" placeholder="Asunto del mensaje" class="w-full px-4 py-3 rounded-xl border border-sky/15 focus:outline-none focus:border-gold text-sm bg-white">
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-steel mb-2">Detalle de tu Petición / Mensaje:</label>
                            <textarea rows="4" name="message" required placeholder="Describe brevemente su mensaje o petición..." class="w-full px-4 py-3 rounded-xl border border-sky/15 focus:outline-none focus:border-gold text-sm bg-white resize-none">{{ old('message') }}</textarea>
                        </div>

                        <div class="flex items-start gap-2.5 text-xs text-gray-500 bg-white p-4 rounded-xl border border-sky/5 shadow-inner">
                            <i class="fa-solid fa-lock text-gold mt-0.5 shrink-0"></i>
                            <span><strong>Privacidad Garantizada:</strong> Solo los pastores y líderes autorizados leerán tu mensaje. Bajo ninguna circunstancia será divulgada de manera pública sin tu consentimiento expreso.</span>
                        </div>

                        <button type="submit" class="w-full bg-gold hover:bg-gold/90 text-white font-bold py-3.5 px-4 rounded-xl text-center flex items-center justify-center gap-2 shadow-lg hover:-translate-y-0.5 transition-all cursor-pointer">
                            <i class="fa-regular fa-paper-plane"></i> Enviar Mensaje
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </section>

    <!-- PASTORAL COUNSELING / SCHEDULER WIDGET -->
    <section class="py-20 bg-light border-t border-sky/10" id="consejeria">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <span class="text-sm font-bold tracking-wider text-gold uppercase block mb-3">Soporte Espiritual</span>
                <h2 class="font-serif text-3xl sm:text-4xl font-bold text-navy mb-4">Agenda una Consejería Pastoral</h2>
                <p class="text-gray-600">
                    Nuestros pastores disponen de tiempos dedicados durante la semana para conversar y brindarte guía espiritual. Agenda tu cita de forma directa interactuando con nuestro calendario interactivo.
                </p>
            </div>

            @if(session('reservation_success'))
                <div class="max-w-5xl mx-auto mb-8 p-6 bg-emerald-50 border border-emerald-150 rounded-3xl text-emerald-900 shadow-md">
                    <div class="flex items-start gap-3">
                        <i class="fa-solid fa-circle-check text-emerald-600 text-2xl mt-0.5"></i>
                        <div>
                            <h4 class="font-serif font-bold text-emerald-800 text-lg mb-1">¡Solicitud Registrada!</h4>
                            <p class="text-sm leading-relaxed">{{ session('reservation_success') }}</p>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Booking Section Grid -->
            <div x-data="{ 
                days: @js($availableDays), 
                selectedDayIndex: 0, 
                selectedSlotId: {{ old('counseling_slot_id', 'null') }},
                selectedDate: '{{ old('date', '') }}',
                init() {
                    // Match selected date from old inputs if exists
                    if (this.selectedDate) {
                        const idx = this.days.findIndex(d => d.date === this.selectedDate);
                        if (idx !== -1) {
                            this.selectedDayIndex = idx;
                        }
                    }
                },
                get selectedDay() { return this.days[this.selectedDayIndex]; }
            }" class="bg-white border border-sky/15 rounded-3xl p-6 sm:p-8 shadow-xl max-w-5xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-8 items-stretch">
                
                <!-- Info Left -->
                <div class="lg:col-span-4 flex flex-col justify-between space-y-6 border-b lg:border-b-0 lg:border-r border-sky/10 pb-6 lg:pb-0 lg:pr-8">
                    <div class="space-y-4">
                        <div class="h-12 w-12 rounded-xl bg-gold/15 text-gold flex items-center justify-center text-xl">
                            <i class="fa-regular fa-calendar-days"></i>
                        </div>
                        <h3 class="font-serif text-xl font-bold text-navy">¿Cómo agendar?</h3>
                        <p class="text-gray-600 text-xs leading-relaxed">
                            1. Selecciona un día disponible en el calendario (marcados con indicador dorado). <br><br>
                            2. Elige una de las franjas de horario disponibles de 45 min. <br><br>
                            3. Completa el formulario con tus datos para registrar la solicitud.
                        </p>
                    </div>

                    <div class="space-y-4">
                        <h4 class="font-serif text-sm font-bold text-navy">Detalles de las Sesiones:</h4>
                        <p class="text-gray-600 text-xs leading-relaxed font-light">
                            Todas las consejerías son estrictamente privadas. Pueden ser presenciales en las oficinas de la iglesia o mediante videollamada de Zoom, según lo acuerdes con el pastor.
                        </p>
                    </div>

                    <div class="pt-4 border-t border-sky/5 text-xs text-gray-500 space-y-2">
                        <p class="flex items-center gap-2 font-medium">
                            <span class="w-2.5 h-2.5 rounded-full bg-gold block"></span> Días con Horarios Disponibles
                        </p>
                        <p class="flex items-center gap-2 font-medium">
                            <span class="w-2.5 h-2.5 rounded-full bg-gray-200 block"></span> Ocupado / No Laboral
                        </p>
                    </div>
                </div>

                <!-- Interactive Scheduler Right -->
                <div class="lg:col-span-8 flex flex-col space-y-6">
                    <div>
                        <h4 class="font-serif text-lg font-bold text-navy">1. Selecciona el Día</h4>
                        <p class="text-xs text-gray-500 mt-1">Mostrando disponibilidad para las próximas dos semanas</p>
                    </div>

                    <!-- Days Carousel / Grid -->
                    <div class="grid grid-cols-3 sm:grid-cols-7 gap-2">
                        <template x-for="(day, index) in days" :key="day.date">
                            <button 
                                type="button"
                                @click="selectedDayIndex = index; selectedSlotId = null; selectedDate = day.date"
                                :class="{
                                    'border-gold bg-gold/5 text-navy font-bold ring-2 ring-gold/20': selectedDayIndex === index,
                                    'border-sky/15 bg-white text-gray-700 hover:border-sky/40': selectedDayIndex !== index
                                }"
                                class="border p-3 rounded-2xl flex flex-col items-center justify-center text-center transition-all cursor-pointer min-h-[85px] relative"
                            >
                                <span x-text="day.day_name_es.substring(0, 3)" class="text-[10px] uppercase tracking-wider text-gray-400"></span>
                                <span x-text="day.day_number" class="text-lg font-bold block my-0.5"></span>
                                <span x-text="day.month_name_es.substring(0, 3)" class="text-[9px] uppercase tracking-wide text-gray-400"></span>

                                <!-- Status Badge/Dot -->
                                <template x-if="day.has_availability">
                                    <span class="absolute top-1.5 right-1.5 w-2 h-2 rounded-full bg-gold"></span>
                                </template>
                                <template x-if="!day.has_availability && day.has_slots">
                                    <span class="absolute top-1.5 right-1.5 w-2 h-2 rounded-full bg-red-400"></span>
                                </template>
                            </button>
                        </template>
                    </div>

                    <!-- Slots Selection for selected day -->
                    <div class="pt-4 border-t border-sky/10">
                        <h4 class="font-serif text-lg font-bold text-navy mb-3">
                            2. Selecciona la Franja Horaria para el <span x-text="selectedDay.day_name_es + ' ' + selectedDay.day_number + ' de ' + selectedDay.month_name_es" class="text-gold"></span>
                        </h4>

                        <!-- No slots at all on this day (e.g. Saturday/Sunday) -->
                        <template x-if="!selectedDay.has_slots">
                            <div class="p-6 bg-light rounded-2xl border border-sky/5 text-center text-gray-500 text-xs">
                                <i class="fa-solid fa-calendar-minus text-2xl text-gray-300 mb-2 block"></i>
                                No hay horarios de atención disponibles para este día de la semana. Por favor, selecciona un día con indicador dorado.
                            </div>
                        </template>

                        <!-- Slots exist on this day -->
                        <template x-if="selectedDay.has_slots">
                            <div class="space-y-3">
                                <!-- All slots are reserved -->
                                <template x-if="!selectedDay.has_availability">
                                    <div class="p-6 bg-red-50/50 rounded-2xl border border-red-100 text-center text-red-800 text-xs">
                                        <i class="fa-solid fa-user-lock text-2xl text-red-300 mb-2 block"></i>
                                        Todos los horarios de consejería para esta fecha ya han sido reservados. Por favor, intente con otra fecha disponible.
                                    </div>
                                </template>

                                <!-- Some slots are available -->
                                <template x-if="selectedDay.has_availability">
                                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                                        <template x-for="slot in selectedDay.slots" :key="slot.id">
                                            <button 
                                                type="button"
                                                @click="if(slot.is_available) { selectedSlotId = slot.id }"
                                                :disabled="!slot.is_available"
                                                :class="{
                                                    'bg-gold text-white border-gold font-bold shadow-md shadow-gold/20': selectedSlotId === slot.id,
                                                    'bg-white text-navy border-sky/15 hover:border-gold': selectedSlotId !== slot.id && slot.is_available,
                                                    'bg-gray-100 text-gray-400 border-gray-100 cursor-not-allowed line-through': !slot.is_available
                                                }"
                                                class="border p-3.5 rounded-xl text-center text-xs transition-all cursor-pointer"
                                            >
                                                <i class="fa-regular fa-clock mr-1 text-[10px]"></i>
                                                <span x-text="slot.start_time"></span>
                                                <template x-if="!slot.is_available">
                                                    <span class="block text-[9px] uppercase tracking-wider text-gray-400 mt-1">Ocupado</span>
                                                </template>
                                            </button>
                                        </template>
                                    </div>
                                </template>
                            </div>
                        </template>
                    </div>

                    <!-- 3. Booking Details Form -->
                    <template x-if="selectedSlotId !== null && selectedDay.has_availability">
                        <div class="pt-4 border-t border-sky/10 space-y-4" x-transition>
                            <div>
                                <h4 class="font-serif text-lg font-bold text-navy">3. Completa tus Datos de Contacto</h4>
                                <p class="text-xs text-gray-500 mt-1">Para confirmar la reunión y enviarte el enlace o dirección</p>
                            </div>

                            <form action="{{ route('reservations.store') }}" method="POST" class="space-y-4">
                                @csrf
                                <input type="hidden" name="counseling_slot_id" :value="selectedSlotId">
                                <input type="hidden" name="date" :value="selectedDay.date">

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-xs font-bold uppercase tracking-wider text-steel mb-2">Tu Nombre Completo:</label>
                                        <input type="text" name="name" required value="{{ old('name') }}" placeholder="Ingresa tu nombre" class="w-full px-4 py-3 rounded-xl border border-sky/15 focus:outline-none focus:border-gold text-sm bg-white">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold uppercase tracking-wider text-steel mb-2">Correo Electrónico:</label>
                                        <input type="email" name="email" required value="{{ old('email') }}" placeholder="ejemplo@correo.com" class="w-full px-4 py-3 rounded-xl border border-sky/15 focus:outline-none focus:border-gold text-sm bg-white">
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-xs font-bold uppercase tracking-wider text-steel mb-2">Teléfono de Contacto (Opcional):</label>
                                        <input type="text" name="phone" value="{{ old('phone') }}" placeholder="Ej: +52 414 123 4567" class="w-full px-4 py-3 rounded-xl border border-sky/15 focus:outline-none focus:border-gold text-sm bg-white">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold uppercase tracking-wider text-steel mb-2">Preferencia de Reunión:</label>
                                        <select name="notes" class="w-full px-4 py-3 rounded-xl border border-sky/15 focus:outline-none focus:border-gold text-sm bg-white">
                                            <option value="Deseo consejería presencial en las oficinas.">Presencial (Oficinas de la Iglesia)</option>
                                            <option value="Prefiero reunión virtual por Zoom.">Virtual (Videollamada vía Zoom)</option>
                                            <option value="Deseo una llamada telefónica convencional.">Llamada Telefónica</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="flex items-start gap-2.5 text-xs text-gray-500 bg-light p-4 rounded-xl border border-sky/5 shadow-inner">
                                    <i class="fa-solid fa-lock text-gold mt-0.5 shrink-0"></i>
                                    <span><strong>Absoluta Confidencialidad:</strong> Al igual que los mensajes directos, tu solicitud es completamente privada y confidencial. En breve un pastor confirmará los detalles de la sesión.</span>
                                </div>

                                <button type="submit" class="w-full bg-gold hover:bg-gold/90 text-white font-bold py-3.5 px-4 rounded-xl text-center flex items-center justify-center gap-2 shadow-lg hover:-translate-y-0.5 transition-all cursor-pointer">
                                    <i class="fa-regular fa-calendar-check"></i> Agendar Consejería Pastoral
                                </button>
                            </form>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </section>
@endsection
