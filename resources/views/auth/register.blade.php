<x-guest-layout>
    <div class="mb-10 text-center">
        <h2 class="font-playfair text-4xl font-black italic text-charcoal mb-2">Rejoignez-nous.</h2>
        <p class="font-outfit text-xs text-charcoal/40 font-bold uppercase tracking-widest">Créez votre compte en quelques secondes</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-6">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" value="Nom complet" class="font-bold uppercase tracking-widest text-[9px] text-charcoal/60 mb-2 ml-4" />
            <x-text-input id="name" class="block w-full px-6 py-4" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" placeholder="John Doe" />
            <x-input-error :messages="$errors->get('name')" class="mt-2 ml-4" />
        </div>

        <!-- Email Address -->
        <div>
            <x-input-label for="email" value="Email" class="font-bold uppercase tracking-widest text-[9px] text-charcoal/60 mb-2 ml-4" />
            <x-text-input id="email" class="block w-full px-6 py-4" type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="votre@email.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2 ml-4" />
        </div>

        <!-- Password -->
        <div>
            <x-input-label for="password" value="Mot de passe" class="font-bold uppercase tracking-widest text-[9px] text-charcoal/60 mb-2 ml-4" />
            <x-text-input id="password" class="block w-full px-6 py-4"
                            type="password"
                            name="password"
                            required autocomplete="new-password" 
                            placeholder="Min. 8 caractères" />
            <x-input-error :messages="$errors->get('password')" class="mt-2 ml-4" />
        </div>

        <!-- Confirm Password -->
        <div>
            <x-input-label for="password_confirmation" value="Confirmer le mot de passe" class="font-bold uppercase tracking-widest text-[9px] text-charcoal/60 mb-2 ml-4" />
            <x-text-input id="password_confirmation" class="block w-full px-6 py-4"
                            type="password"
                            name="password_confirmation" required autocomplete="new-password" 
                            placeholder="Répétez le mot de passe" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 ml-4" />
        </div>

        <div class="flex flex-col gap-6 pt-4">
            <x-primary-button class="w-full justify-center py-5">
                S'inscrire
            </x-primary-button>

            <p class="text-center text-[10px] font-bold uppercase tracking-widest text-charcoal/30">
                Déjà inscrit ? 
                <a href="{{ route('login') }}" class="text-charcoal hover:text-indigo-600 transition-colors ml-1">Connectez-vous</a>
            </p>
        </div>
    </form>
</x-guest-layout>
