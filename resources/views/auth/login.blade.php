<x-guest-layout>
    <div class="auth-heading">
        <span class="eyebrow">BEM-VINDA DE VOLTA</span>
        <h2>Que bom ter você aqui.</h2>
        <p>Acesse sua conta para continuar.</p>
    </div>

    <x-auth-session-status class="auth-status" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div class="auth-field">
            <x-input-label for="email" :value="__('E-mail')" />
            <x-text-input id="email" class="auth-input" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="voce@exemplo.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="auth-field">
            <x-input-label for="password" :value="__('Senha')" />

            <x-text-input id="password" class="auth-input"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="auth-options">
            <label for="remember_me" class="auth-checkbox">
                <input id="remember_me" type="checkbox" name="remember">
                <span>{{ __('Lembrar de mim') }}</span>
            </label>
        </div>

        <div class="auth-actions">
            @if (Route::has('password.request'))
                <a class="auth-text-link" href="{{ route('password.request') }}">
                    {{ __('Esqueceu a senha?') }}
                </a>
            @endif

            <x-primary-button class="auth-submit">
                {{ __('Entrar na minha conta') }}
            </x-primary-button>
        </div>
    </form>
    <p class="auth-switch">Ainda não tem uma conta? <a class="auth-text-link" href="{{ route('register') }}">Criar cadastro</a></p>
</x-guest-layout>
