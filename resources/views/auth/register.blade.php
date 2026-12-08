<x-guest-layout>
    <div class="auth-heading">
        <span class="eyebrow">É UM PRAZER RECEBER VOCÊ</span>
        <h2>Crie sua conta.</h2>
        <p>Preencha seus dados para começar.</p>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div class="auth-field">
            <x-input-label for="name" :value="__('Nome completo')" />
            <x-text-input id="name" class="auth-input" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" placeholder="Como podemos chamar você?" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="auth-field">
            <x-input-label for="email" :value="__('E-mail')" />
            <x-text-input id="email" class="auth-input" type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="voce@exemplo.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="auth-field">
            <x-input-label for="password" :value="__('Senha')" />

            <x-text-input id="password" class="auth-input"
                            type="password"
                            name="password"
                            required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="auth-field">
            <x-input-label for="password_confirmation" :value="__('Confirme sua senha')" />

            <x-text-input id="password_confirmation" class="auth-input"
                            type="password"
                            name="password_confirmation" required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="auth-actions auth-register-actions">
            <a class="auth-text-link" href="{{ route('login') }}">
                {{ __('Já tem uma conta? Entrar') }}
            </a>

            <x-primary-button class="auth-submit">
                {{ __('Criar minha conta') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
