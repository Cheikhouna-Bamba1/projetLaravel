<x-app-layout>
    <!-- Hero Section -->
    <section class="relative min-h-screen flex flex-col justify-center pt-48 pb-40 overflow-hidden bg-premium">
        <!-- Image de Fond -->
        <div class="absolute inset-0 z-0">
            <img src="{{ asset('background header accueil.png') }}" alt="Background" class="w-full h-full object-contain object-right opacity-80">
            <div class="absolute inset-0 bg-premium/20"></div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 w-full text-left">
            <div class="max-w-5xl">
                <p class="font-outfit text-sm font-bold uppercase tracking-[0.5em] text-charcoal/40 mb-12 flex items-center gap-8">
                    <span class="w-20 h-[1px] bg-charcoal/20"></span>
                    BIENVENUE DANS NOTRE STUDIO
                </p>
                <h1 class="font-playfair text-8xl md:text-[160px] leading-[0.75] text-charcoal mb-16 font-black tracking-tighter">
                    NOUS SOMMES <br>
                    <span class="text-indigo-600 italic font-normal">K&B.</span>
                </h1>
                <h2 class="font-outfit text-2xl md:text-3xl text-charcoal/60 mb-24 max-w-4xl leading-relaxed font-medium">
                    Khadimou Rassoul NDOYE & Ahmadou Bamba DIOP. <br>
                    Développeurs Full-stack façonnant l'excellence numérique avec passion et précision.
                </h2>
                
                <div class="flex items-center gap-12">
                    <a href="{{ route('projets.index') }}" class="group flex items-center gap-4 font-outfit font-black text-charcoal uppercase tracking-widest text-xs border-b-2 border-charcoal pb-2 transition-all hover:gap-8">
                        VOIR NOS PROJETS
                        <svg class="w-5 h-5 transition-transform group-hover:translate-x-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Section Compétences (Bloc Flottant) -->
    <section class="py-24 bg-premium">
        <div class="max-w-[1440px] mx-auto bg-white rounded-[64px] shadow-[0_50px_120px_-30px_rgba(0,0,0,0.1)] py-32 px-8 sm:px-16 lg:px-24 mb-32 group/section">
            <div class="mb-32 flex flex-col md:flex-row justify-between items-end gap-12">
                <div class="max-w-2xl">
                    <p class="font-outfit text-xs font-bold uppercase tracking-[0.4em] text-indigo-600 mb-8">NOS DOMAINES</p>
                    <h2 class="font-playfair text-6xl md:text-8xl text-charcoal font-black italic tracking-tight">Nos Compétences</h2>
                </div>
                <div class="h-[1px] flex-grow bg-charcoal/10 mb-8 hidden md:block"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-12">
                @php
                    $skills = [
                        ['title' => 'Design Web', 'desc' => 'Conception d\'interfaces modernes, esthétiques et centrées sur l\'utilisateur pour une navigation fluide.', 'icon' => 'M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z', 'num' => '01'],
                        ['title' => 'Dév. Mobile', 'desc' => 'Développement d\'applications performantes, intuitives et adaptées aux besoins spécifiques de chaque plateforme.', 'icon' => 'M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z', 'num' => '02'],
                        ['title' => 'UI/UX Design', 'desc' => 'Optimisation de l\'expérience utilisateur à travers une analyse approfondie des besoins et des comportements.', 'icon' => 'M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01', 'num' => '03'],
                        ['title' => 'Backend', 'desc' => 'Mise en place d\'architectures serveur robustes, sécurisées et capables d\'accompagner votre croissance.', 'icon' => 'M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4', 'num' => '04']
                    ];
                @endphp

                @foreach($skills as $index => $skill)
                    <div class="group p-10 border border-charcoal/5 hover:border-charcoal/10 transition-all duration-500 rounded-[40px] bg-premium/20 hover:bg-white shadow-md hover:shadow-2xl relative overflow-hidden {{ $index % 2 != 0 ? 'md:translate-y-8' : '' }}">
                        <span class="absolute -right-2 -bottom-2 font-playfair text-8xl font-black text-charcoal/[0.03] group-hover:text-indigo-600/[0.05] transition-colors duration-500">{{ $skill['num'] }}</span>
                        
                        <div class="relative z-10">
                            <div class="mb-10 w-16 h-16 bg-white rounded-2xl flex items-center justify-center text-charcoal group-hover:bg-charcoal group-hover:text-white transition-all duration-500">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="{{ $skill['icon'] }}"/></svg>
                            </div>

                            <h3 class="font-playfair text-3xl font-black text-charcoal mb-4 group-hover:text-indigo-600 transition-colors duration-500">{{ $skill['title'] }}</h3>
                            <p class="font-outfit text-charcoal/50 leading-relaxed text-base">{{ $skill['desc'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Section Expertise (Bloc Flottant) -->
        <div class="max-w-[1440px] mx-auto bg-white rounded-[64px] shadow-[0_50px_120px_-30px_rgba(0,0,0,0.1)] py-32 px-8 sm:px-16 lg:px-24 mb-32">
            <div class="flex flex-col md:flex-row justify-between items-center mb-32 gap-12">
                <div class="max-w-2xl text-center md:text-left">
                    <p class="font-outfit text-xs font-bold uppercase tracking-[0.5em] text-indigo-600 mb-8">POURQUOI NOUS CHOISIR</p>
                    <h2 class="font-playfair text-6xl md:text-8xl text-charcoal font-black italic tracking-tighter leading-tight">Expertise & Vision.</h2>
                </div>
                <div class="hidden md:block h-[1px] w-32 bg-charcoal/10"></div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-12 lg:gap-16">
                @foreach([
                    ['name' => 'Backend & APIs', 'val' => 95, 'desc' => 'Laravel, PHP, Python.'],
                    ['name' => 'Frontend & UI', 'val' => 88, 'desc' => 'React, Angular, Vite.'],
                    ['name' => 'DevOps & Cloud', 'val' => 82, 'desc' => 'Docker, MySQL, AWS.']
                ] as $skill)
                    <div class="p-12 rounded-[50px] border border-charcoal/5 hover:border-charcoal/10 transition-all duration-700 hover:-translate-y-4 group bg-premium/10 hover:bg-white shadow-lg hover:shadow-2xl">
                        <div class="flex justify-between items-start mb-10">
                            <div>
                                <span class="font-outfit font-black uppercase tracking-[0.3em] text-[10px] text-indigo-600 block mb-3">{{ $skill['name'] }}</span>
                                <p class="font-outfit text-sm text-charcoal/40 leading-tight">{{ $skill['desc'] }}</p>
                            </div>
                            <span class="font-playfair italic font-black text-6xl text-charcoal leading-none group-hover:text-indigo-600 transition-colors duration-500">{{ $skill['val'] }}<span class="text-3xl ml-1">%</span></span>
                        </div>
                        <div class="h-[6px] bg-charcoal/5 w-full rounded-full overflow-hidden relative mt-8">
                            <div class="absolute top-0 left-0 h-full bg-gradient-to-r from-charcoal to-indigo-600 transition-all duration-1000 ease-out group-hover:scale-x-[1.02] origin-left" style="width: {{ $skill['val'] }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Section Équipe (Bloc Flottant) -->
        <div class="max-w-[1440px] mx-auto bg-white rounded-[64px] shadow-[0_50px_120px_-30px_rgba(0,0,0,0.1)] py-32 px-8 sm:px-16 lg:px-24 mb-32">
            <div class="flex flex-col md:flex-row justify-between items-end mb-32 border-b border-charcoal/5 pb-16">
                <div class="max-w-2xl">
                    <p class="font-outfit text-xs font-bold uppercase tracking-[0.4em] text-indigo-600 mb-6">NOTRE SYNERGIE</p>
                    <h2 class="font-playfair text-6xl md:text-8xl text-charcoal font-black italic tracking-tight">Le Binôme K&B.</h2>
                </div>
                <a href="{{ route('apropos') }}" class="font-outfit text-xs font-black uppercase tracking-widest text-charcoal border-b-2 border-charcoal pb-2 hover:opacity-60 transition-opacity mt-12 md:mt-0">
                    DÉCOUVRIR NOS BIOGRAPHIES
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 lg:gap-16">
                <!-- Profil Khadim -->
                <div class="group p-12 bg-premium rounded-[48px] transition-all shadow-xl hover:shadow-2xl hover:-translate-y-2 border border-charcoal/5">
                    <div class="flex items-center gap-8 mb-10">
                        <div class="w-20 h-20 bg-charcoal rounded-3xl flex items-center justify-center text-premium font-playfair text-3xl font-black italic">KN</div>
                        <div>
                            <h3 class="font-playfair text-3xl font-black text-charcoal">Khadimou NDOYE</h3>
                            <p class="font-outfit text-[10px] font-bold uppercase tracking-widest text-indigo-600 mt-2">Backend Expert</p>
                        </div>
                    </div>
                    <p class="font-outfit text-charcoal/60 leading-relaxed text-base mb-10">
                        Spécialisé dans les architectures robustes et le traitement de données complexes.
                    </p>
                    <div class="pt-8 border-t border-charcoal/10">
                        <p class="font-playfair text-charcoal italic text-lg opacity-60">"Le code est une forme d'art invisible."</p>
                    </div>
                </div>

                <!-- Profil Bamba -->
                <div class="group p-12 bg-charcoal rounded-[48px] transition-all shadow-xl hover:shadow-2xl hover:-translate-y-2 border border-white/5 text-premium">
                    <div class="flex items-center gap-8 mb-10">
                        <div class="w-20 h-20 bg-premium rounded-3xl flex items-center justify-center text-charcoal font-playfair text-3xl font-black italic">BD</div>
                        <div>
                            <h3 class="font-playfair text-3xl font-black text-premium">Ahmadou DIOP</h3>
                            <p class="font-outfit text-[10px] font-bold uppercase tracking-widest text-indigo-400 mt-2">Frontend Expert</p>
                        </div>
                    </div>
                    <p class="font-outfit text-premium/60 leading-relaxed text-base mb-10">
                        Passionné par l'UX et la création d'interfaces mémorables et intuitives.
                    </p>
                    <div class="pt-8 border-t border-white/10">
                        <p class="font-playfair text-premium italic text-lg opacity-60">"Le design doit être fluide et signifiant."</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-app-layout>
