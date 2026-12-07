<x-guest-layout>
    <h1 style="font-size:1.8rem;font-weight:800;margin-bottom:1.2rem">Connexion</h1>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div>
            <x-input-label for="email" value="Adresse e-mail" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password" value="Mot de passe" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="block mt-4">
            <label for="remember_me" style="display:inline-flex;gap:.5rem;align-items:center;font-weight:500">
                <input id="remember_me" type="checkbox" name="remember" style="width:auto;min-height:0">
                Rester connecté
            </label>
        </div>

        <div class="flex items-center justify-end mt-4">
            <a href="{{ route('register') }}">Créer un compte</a>
            <x-primary-button>Se connecter</x-primary-button>
        </div>
    </form>

    @if (config('voxdoc.payment.whatsapp'))
        <p class="order-meta" style="margin-top:1.2rem">Mot de passe oublié ? <a href="https://wa.me/{{ config('voxdoc.payment.whatsapp') }}">Écrivez-nous sur WhatsApp</a>.</p>
    @endif
</x-guest-layout>
