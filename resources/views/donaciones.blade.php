@extends('layouts.app')

@section('title', 'Donaciones y Ofrendas')

@section('content')
    <!-- HERO SECTION -->
    <section class="relative bg-navy text-white py-16 sm:py-24 overflow-hidden">
        <div class="absolute inset-0 z-0">
            <img src="https://images.unsplash.com/photo-1543269865-cbf427effbad?q=80&w=1600&auto=format&fit=crop" alt="Donaciones" class="w-full h-full object-cover object-center opacity-30">
            <div class="absolute inset-0 bg-gradient-to-b from-navy/95 to-navy/70"></div>
            <div class="absolute inset-0 bg-black/20"></div>
        </div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center drop-shadow-xl">
            <span class="text-sm font-bold tracking-wider text-gold uppercase block mb-3 drop-shadow-md">Mayordomía y Generosidad</span>
            <h1 class="font-serif text-3xl sm:text-5xl font-bold mb-6">Donaciones y Ofrendas</h1>
            <p class="text-lg sm:text-xl text-sky-50 font-medium max-w-2xl mx-auto leading-relaxed drop-shadow-lg">
                "Cada uno dé como propuso en su corazón: no con tristeza, ni por necesidad, porque Dios ama al dador alegre." — 2 Corintios 9:7
            </p>
        </div>
    </section>

    <!-- TRANSPARENCY & BIBLICAL STATEMENT -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-20 items-center">
                <!-- Transparency text -->
                <div class="lg:col-span-7 space-y-6">
                    <span class="text-sm font-bold tracking-wider text-gold uppercase block mb-3">Honradez y Confianza</span>
                    <h2 class="font-serif text-3xl sm:text-4xl font-bold text-navy">Administración Fiel y Transparente</h2>
                    
                    <p class="text-gray-600 leading-relaxed text-base">
                        En la <strong>Iglesia Cristiana Peniel Tequis</strong>, creemos que diezmar y ofrendar es un acto de adoración voluntario e íntimo entre el creyente y Dios, que refleja un corazón agradecido y comprometido con la extensión de Su reino.
                    </p>
                    <p class="text-gray-600 leading-relaxed text-base">
                        Sostenemos un estándar riguroso de rendición de cuentas. Cada recurso financiero recibido se administra meticulosamente mediante un comité de finanzas de la iglesia local, destinándose directamente a los siguientes rubros:
                    </p>

                    <!-- Core sectors -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                        <div class="flex gap-3 items-start">
                            <div class="h-8 w-8 rounded-lg bg-gold/15 text-gold flex items-center justify-center shrink-0">
                                <i class="fa-solid fa-people-roof text-sm"></i>
                            </div>
                            <div>
                                <h4 class="font-serif font-bold text-navy text-sm">Mantenimiento del Templo</h4>
                                <p class="text-xs text-gray-500 mt-0.5">Renta, servicios, equipamiento multimedia y aulas de niños.</p>
                            </div>
                        </div>

                        <div class="flex gap-3 items-start">
                            <div class="h-8 w-8 rounded-lg bg-gold/15 text-gold flex items-center justify-center shrink-0">
                                <i class="fa-solid fa-hand-holding-heart text-sm"></i>
                            </div>
                            <div>
                                <h4 class="font-serif font-bold text-navy text-sm">Ayuda Social y Comunitaria</h4>
                                <p class="text-xs text-gray-500 mt-0.5">Soporte directo a viudas, familias vulnerables y despensas.</p>
                            </div>
                        </div>

                        <div class="flex gap-3 items-start">
                            <div class="h-8 w-8 rounded-lg bg-gold/15 text-gold flex items-center justify-center shrink-0">
                                <i class="fa-solid fa-earth-americas text-sm"></i>
                            </div>
                            <div>
                                <h4 class="font-serif font-bold text-navy text-sm">Misiones Locales</h4>
                                <p class="text-xs text-gray-500 mt-0.5">Apoyo continuo a misioneros en campo y viajes de servicio.</p>
                            </div>
                        </div>

                        <div class="flex gap-3 items-start">
                            <div class="h-8 w-8 rounded-lg bg-gold/15 text-gold flex items-center justify-center shrink-0">
                                <i class="fa-solid fa-user-tie text-sm"></i>
                            </div>
                            <div>
                                <h4 class="font-serif font-bold text-navy text-sm">Sustento Ministerial</h4>
                                <p class="text-xs text-gray-500 mt-0.5">Soporte financiero para el equipo pastoral de tiempo completo.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Transparency Callout Card -->
                <div class="lg:col-span-5 bg-light border border-sky/10 p-8 rounded-3xl shadow-xl space-y-6 text-center lg:text-left">
                    <div class="h-14 w-14 rounded-2xl bg-navy text-white flex items-center justify-center text-2xl mx-auto lg:mx-0 border border-white/10 shadow-md">
                        <i class="fa-solid fa-scale-balanced text-gold"></i>
                    </div>
                    <h3 class="font-serif text-2xl font-bold text-navy">Compromiso Financiero</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">
                        Nuestras cuentas son públicas y auditables para los miembros activos de la iglesia. Presentamos reportes semestrales detallados de ingresos y egresos, velando por la absoluta integridad que honra el nombre de Jesús.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- GIVING GATEWAYS (METHODS) -->
    <section class="py-20 bg-light border-t border-sky/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <span class="text-sm font-bold tracking-wider text-gold uppercase block mb-3">Métodos de Aportación</span>
                <h2 class="font-serif text-3xl sm:text-4xl font-bold text-navy mb-4">Formas de Ofrendar de Manera Segura</h2>
                <p class="text-gray-600">
                    Facilitamos el ejercicio de tu mayordomía de manera digital, rápida y confiable. Elige el canal que mejor se adapte a tus necesidades.
                </p>
            </div>

            <!-- Alerts -->
            @if(session('error'))
                <div class="max-w-4xl mx-auto mb-8 bg-red-50 border border-red-200 text-red-800 rounded-2xl p-4 flex gap-3 items-center">
                    <i class="fa-solid fa-circle-exclamation text-red-500 text-lg"></i>
                    <p class="text-sm font-medium">{{ session('error') }}</p>
                </div>
            @endif

            @if(session('warning'))
                <div class="max-w-4xl mx-auto mb-8 bg-amber-50 border border-amber-200 text-amber-800 rounded-2xl p-4 flex gap-3 items-center">
                    <i class="fa-solid fa-triangle-exclamation text-amber-500 text-lg"></i>
                    <p class="text-sm font-medium">{{ session('warning') }}</p>
                </div>
            @endif

            <!-- Gateways Layout -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                <!-- Left: Bank Transfer Card -->
                <div class="lg:col-span-6 bg-white border border-sky/10 p-8 rounded-3xl shadow-md space-y-6">
                    <div class="flex items-center gap-3">
                        <div class="h-10 w-10 rounded-xl bg-gold/15 text-gold flex items-center justify-center text-lg shrink-0">
                            <i class="fa-solid fa-building-columns"></i>
                        </div>
                        <div>
                            <h3 class="font-serif font-bold text-xl text-navy">Transferencia Bancaria Directa</h3>
                            <p class="text-xs text-gray-500">Sin comisiones, idónea para transacciones locales</p>
                        </div>
                    </div>

                    <div class="space-y-4 pt-2">
                        <!-- Account Details Block -->
                        <div class="bg-light p-5 rounded-2xl border border-sky/5 space-y-3 text-sm">
                            <div class="flex justify-between items-center border-b border-sky/10 pb-2">
                                <span class="text-gray-500">Banco:</span>
                                <strong class="text-navy">BBVA Bancomer</strong>
                            </div>
                            <div class="flex justify-between items-center border-b border-sky/10 pb-2">
                                <span class="text-gray-500">Beneficiario:</span>
                                <strong class="text-navy">Iglesia Cristiana Peniel Tequis A.C.</strong>
                            </div>
                            <div class="flex justify-between items-center border-b border-sky/10 pb-2">
                                <span class="text-gray-500">Cuenta CLABE:</span>
                                <div class="flex items-center gap-2">
                                    <strong class="text-navy font-mono" id="clabe-number">0123 4567 8901 2345 67</strong>
                                    <button onclick="copyClabe()" class="text-gold hover:text-navy transition-colors cursor-pointer" title="Copiar CLABE" aria-label="Copiar CLABE">
                                        <i class="fa-regular fa-copy text-sm" id="copy-icon"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="flex justify-between items-center pb-1">
                                <span class="text-gray-500">Concepto de pago:</span>
                                <span class="text-gray-700 italic">Diezmo / Ofrenda</span>
                            </div>
                        </div>

                        <!-- Notification -->
                        <div class="flex gap-2.5 text-xs text-gray-500 leading-relaxed">
                            <i class="fa-solid fa-circle-info text-gold mt-0.5 shrink-0"></i>
                            <span>Una vez realizada tu transferencia, si deseas un comprobante fiscal o un recibo de control, puedes enviar tu captura de pantalla de SPEI directamente a nuestro WhatsApp oficial o por correo.</span>
                        </div>
                    </div>
                </div>

                <!-- Right: Stripe Credit Card -->
                <div class="lg:col-span-6 bg-white border border-sky/10 p-8 rounded-3xl shadow-md space-y-6">
                    <div class="flex items-center gap-3">
                        <div class="h-10 w-10 rounded-xl bg-gold/15 text-gold flex items-center justify-center text-lg shrink-0">
                            <i class="fa-regular fa-credit-card"></i>
                        </div>
                        <div>
                            <h3 class="font-serif font-bold text-xl text-navy">Pago en Línea con Tarjeta</h3>
                            <p class="text-xs text-gray-500">Ofrenda segura vía Stripe / PayPal en segundos</p>
                        </div>
                    </div>

                    <!-- Stripe Payment Checkout Form -->
                    <form action="{{ route('donations.checkout') }}" method="POST" class="space-y-4 pt-2">
                        @csrf
                        <!-- Amount -->
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-steel mb-2">Monto de la Ofrenda (MXN):</label>
                            
                            <div class="grid grid-cols-4 gap-2 mb-3">
                                <button type="button" onclick="setAmount(100)" class="bg-light border border-sky/15 hover:border-gold hover:bg-gold/5 text-navy font-semibold py-2 rounded-lg text-sm transition-all focus:ring-1 focus:ring-gold focus:outline-none cursor-pointer">
                                    $100
                                </button>
                                <button type="button" onclick="setAmount(200)" class="bg-light border border-sky/15 hover:border-gold hover:bg-gold/5 text-navy font-semibold py-2 rounded-lg text-sm transition-all focus:ring-1 focus:ring-gold focus:outline-none cursor-pointer">
                                    $200
                                </button>
                                <button type="button" onclick="setAmount(500)" class="bg-light border border-sky/15 hover:border-gold hover:bg-gold/5 text-navy font-semibold py-2 rounded-lg text-sm transition-all focus:ring-1 focus:ring-gold focus:outline-none cursor-pointer">
                                    $500
                                </button>
                                <button type="button" onclick="setAmount(1000)" class="bg-light border border-sky/15 hover:border-gold hover:bg-gold/5 text-navy font-semibold py-2 rounded-lg text-sm transition-all focus:ring-1 focus:ring-gold focus:outline-none cursor-pointer">
                                    $1000
                                </button>
                            </div>

                            <div class="relative">
                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 font-semibold">$</span>
                                <input type="number" id="amount" name="amount" placeholder="Otro monto (Mín. $10)" min="10" required value="{{ old('amount') }}" class="w-full pl-8 pr-4 py-3 rounded-xl border border-sky/15 focus:outline-none focus:border-gold text-sm font-semibold text-navy">
                            </div>
                            @error('amount') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <!-- Name -->
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-steel mb-2">Tu Nombre (Opcional):</label>
                            <input type="text" name="donor_name" placeholder="Nombre completo" value="{{ old('donor_name', auth()->user() ? auth()->user()->name : '') }}" class="w-full px-4 py-3 rounded-xl border border-sky/15 focus:outline-none focus:border-gold text-sm text-navy">
                            @error('donor_name') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <!-- Email -->
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-steel mb-2">Tu Correo Electrónico:</label>
                            <input type="email" name="donor_email" placeholder="correo@ejemplo.com" required value="{{ old('donor_email', auth()->user() ? auth()->user()->email : '') }}" class="w-full px-4 py-3 rounded-xl border border-sky/15 focus:outline-none focus:border-gold text-sm text-navy">
                            @error('donor_email') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <!-- Comment -->
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-steel mb-2">Comentario o Propósito (Opcional):</label>
                            <textarea name="comment" rows="2" placeholder="Ej. Para misiones, agradecimiento, etc." class="w-full px-4 py-3 rounded-xl border border-sky/15 focus:outline-none focus:border-gold text-sm text-navy resize-none">{{ old('comment') }}</textarea>
                            @error('comment') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <button type="submit" class="w-full bg-gold hover:bg-gold/90 text-white font-bold py-3.5 px-4 rounded-xl text-center flex items-center justify-center gap-2 shadow-lg hover:shadow-gold/20 transition-all cursor-pointer">
                            <i class="fa-solid fa-lock text-sm"></i> Realizar Ofrenda Segura
                        </button>

                        <p class="text-[10px] text-gray-400 text-center flex items-center justify-center gap-1.5 pt-1">
                            <i class="fa-solid fa-shield text-emerald-500"></i> Conexión encriptada. Serás redirigido de forma segura a Stripe.
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- INTERACTIVE SCRIPTS -->
    <script>
        function setAmount(val) {
            document.getElementById('amount').value = val;
        }

        function copyClabe() {
            const clabe = document.getElementById('clabe-number').innerText;
            navigator.clipboard.writeText(clabe.replace(/\s/g, '')); // Copy clean number without spaces
            
            // Toggle Icon to checkmark
            const icon = document.getElementById('copy-icon');
            icon.classList.remove('fa-regular', 'fa-copy');
            icon.classList.add('fa-solid', 'fa-check', 'text-emerald-500');
            
            // Revert icon after 2 seconds
            setTimeout(() => {
                icon.classList.remove('fa-solid', 'fa-check', 'text-emerald-500');
                icon.classList.add('fa-regular', 'fa-copy');
            }, 2000);
        }
    </script>
@endsection
