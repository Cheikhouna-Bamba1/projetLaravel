<x-app-layout>
    <div class="pt-24 pb-32 bg-premium">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- En-tête Narratif -->
            <div class="flex flex-col md:flex-row gap-16 items-start mb-32">
                <div class="md:w-1/2">
                    <p class="font-outfit text-xs uppercase tracking-[0.5em] text-gray-400 mb-8 italic">Notre Duo</p>
                    <h1 class="font-playfair text-5xl md:text-7xl text-charcoal leading-tight">
                        Une synergie <br>
                        au service de l'<span class="italic font-bold text-gray-800">Innovation</span>.
                    </h1>
                </div>
                <div class="md:w-1/2 pt-4">
                    <p class="font-outfit text-xl text-gray-600 leading-relaxed mb-8">
                        Khadim & Bamba ne sont pas juste des développeurs. Nous sommes une équipe complémentaire qui croit que la puissance du backend doit s'allier à la fluidité du frontend pour créer des produits d'exception.
                    </p>
                </div>
            </div>

            <!-- Profils Individuels -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                
                <!-- Khadimou Rassoul NDOYE -->
                <div class="bg-white p-12 md:p-16 rounded-[48px] border border-charcoal/5 shadow-sm hover:shadow-xl transition-shadow duration-500">
                    <div class="mb-8">
                        <span class="inline-block px-4 py-1 bg-charcoal text-premium text-[10px] uppercase font-bold tracking-widest rounded-full mb-4">Backend / Fullstack</span>
                        <h2 class="font-playfair text-4xl text-charcoal mb-2">Khadimou Rassoul NDOYE</h2>
                    </div>
                    <div class="space-y-6">
                        <div>
                            <h4 class="font-outfit text-xs uppercase tracking-widest text-gray-400 mb-2">Bio</h4>
                            <p class="font-outfit text-gray-600 leading-relaxed">
                                Étudiant passionné par le développement web, j'aime explorer les profondeurs du code server-side et relever des défis techniques complexes. Ma rigueur me permet de concevoir des architectures robustes et évolutives.
                            </p>
                        </div>
                        <div>
                            <h4 class="font-outfit text-xs uppercase tracking-widest text-gray-400 mb-2">Objectifs</h4>
                            <p class="font-outfit text-gray-600 leading-relaxed italic border-l-2 border-charcoal pl-4">
                                Devenir un expert reconnu en architecture logicielle et contribuer au développement de solutions à fort impact social.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Ahmadou Bamba DIOP -->
                <div class="bg-white p-12 md:p-16 rounded-[48px] border border-charcoal/5 shadow-sm hover:shadow-xl transition-shadow duration-500">
                    <div class="mb-8">
                        <span class="inline-block px-4 py-1 bg-gray-200 text-charcoal text-[10px] uppercase font-bold tracking-widest rounded-full mb-4">Frontend / Fullstack</span>
                        <h2 class="font-playfair text-4xl text-charcoal mb-2">Ahmadou Bamba DIOP</h2>
                    </div>
                    <div class="space-y-6">
                        <div>
                            <h4 class="font-outfit text-xs uppercase tracking-widest text-gray-400 mb-2">Bio</h4>
                            <p class="font-outfit text-gray-600 leading-relaxed">
                                Développeur créatif, je suis fasciné par la création d'interfaces intuitives et réactives. Mon approche se concentre sur l'expérience utilisateur, en alliant esthétique moderne et performance technique irréprochable.
                            </p>
                        </div>
                        <div>
                            <h4 class="font-outfit text-xs uppercase tracking-widest text-gray-400 mb-2">Objectifs</h4>
                            <p class="font-outfit text-gray-600 leading-relaxed italic border-l-2 border-charcoal pl-4">
                                Maîtriser parfaitement les frameworks frontend modernes pour offrir des expériences digitales uniques et mémorables.
                            </p>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Vision Collective -->
            <div class="mt-32 grid grid-cols-1 md:grid-cols-2 gap-px bg-gray-200 overflow-hidden rounded-[48px] border border-gray-200">
                <div class="bg-charcoal p-12 md:p-20 text-premium">
                    <h3 class="font-playfair text-3xl mb-6">Comment nous travaillons</h3>
                    <p class="font-outfit opacity-70 leading-relaxed">
                        Notre processus est basé sur l'agilité et la communication constante. Nous utilisons Git et GitHub pour synchroniser nos efforts et Figma pour valider chaque détail visuel avant l'implémentation.
                    </p>
                </div>
                <div class="bg-premium p-12 md:p-20">
                    <h3 class="font-playfair text-3xl text-charcoal mb-6">Expertise Partagée</h3>
                    <p class="font-outfit text-gray-600 leading-relaxed">
                        Bien que nous ayons nos spécialités, nous sommes tous deux capables d'intervenir sur n'importe quelle partie de la stack (Laravel, Angular, etc.), ce qui nous permet de nous entraider et d'assurer une continuité parfaite.
                    </p>
                </div>
            </div>

            <!-- CTA Final -->
            <div class="mt-32 flex flex-col items-center text-center">
                <h2 class="font-playfair text-5xl text-charcoal mb-8">Travaillons <span class="italic">ensemble</span> sur votre prochain projet.</h2>
                <a href="mailto:contact@notreportfolio.com" class="group relative inline-flex items-center gap-4 bg-charcoal text-premium font-outfit font-bold px-12 py-5 rounded-full overflow-hidden transition-all hover:pr-16">
                    <span class="relative z-10">NOUS CONTACTER</span>
                    <svg class="w-5 h-5 transition-all group-hover:translate-x-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
            </div>
        </div>
    </div>
</x-app-layout>

