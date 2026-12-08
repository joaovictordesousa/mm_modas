<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <meta name="theme-color" content="#f8f5f2">
        <title>{{ config('app.name', 'M Modas') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <main class="auth-shell">
            <aside class="auth-aside">
                <a class="brand-lockup" href="{{ url('/') }}" aria-label="{{ config('app.name', 'M Modas') }} — início">
                    <span class="brand-mark">M</span>
                    <span class="brand-name">{{ config('app.name', 'M Modas') }}</span>
                </a>

                <div class="auth-aside-copy">
                    <span class="eyebrow eyebrow-light">ESTILO EM CADA DETALHE</span>
                    <h1>Vista sua melhor versão.</h1>
                    <p>Um espaço feito para você acompanhar sua conta com praticidade e confiança.</p>
                </div>

                <div class="auth-aside-footer">
                    <span class="auth-sparkle" aria-hidden="true">✳</span>
                    <span>Elegância que acompanha você.</span>
                </div>
            </aside>

            <section class="auth-content">
                <div class="auth-content-inner">
                    <a class="mobile-brand" href="{{ url('/') }}" aria-label="{{ config('app.name', 'M Modas') }} — início">
                        <span class="brand-mark">M</span>
                        <span class="brand-name">{{ config('app.name', 'M Modas') }}</span>
                    </a>
                    {{ $slot }}
                    <p class="auth-footnote">&copy; {{ date('Y') }} {{ config('app.name', 'M Modas') }}. Todos os direitos reservados.</p>
                </div>
            </section>
        </main>
    </body>
</html>
