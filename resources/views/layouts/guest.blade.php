<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'CLT-Toolbox Test') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-slate-900 antialiased auth-page">
        <div class="auth-shell">
            <div class="auth-shell__frame">
                <section class="auth-shell__hero">
                    <div class="auth-shell__hero-gradient"></div>

                    <div class="auth-shell__hero-content">
                        <a href="{{ url('/') }}" class="auth-brand auth-brand--light">
                            <span class="auth-brand__mark">
                                <span class="auth-brand__diamond"></span>
                            </span>
                            <span class="auth-brand__text">
                                <span class="auth-brand__title">CLT-Toolbox Test</span>
                                <span class="auth-brand__subtitle">DICKY ZULKARNAEN - web dev</span>
                            </span>
                        </a>

                        <div class="auth-shell__hero-copy">
                            <p class="auth-shell__eyebrow">Secure Access</p>
                            <h1 class="auth-shell__headline">
                                Manage suppliers, layups, and layers in one consistent CLT workspace.
                            </h1>
                            <p class="auth-shell__description">
                                Sign in to access the same structured dashboard used for supplier management, import/export, and conflict resolution.
                            </p>
                        </div>
                    </div>

                    <div class="auth-shell__hero-footer">
                        <div class="auth-shell__feature-card">
                            <p class="auth-shell__feature-label">Included Workspace</p>
                            <ul class="auth-shell__feature-list">
                                <li>Supplier, layup, and layer hierarchy management</li>
                                <li>JSON import with conflict resolution strategies</li>
                                <li>JSON and CSV export from each supplier</li>
                            </ul>
                        </div>
                    </div>
                </section>

                <section class="auth-shell__content">
                    <div class="auth-shell__content-inner">
                        <div class="auth-shell__mobile-brand">
                            <a href="{{ url('/') }}" class="auth-brand">
                                <span class="auth-brand__mark">
                                    <span class="auth-brand__diamond"></span>
                                </span>
                                <span class="auth-brand__text">
                                    <span class="auth-brand__title">CLT-Toolbox Test</span>
                                    <span class="auth-brand__subtitle">DICKY ZULKARNAEN - web dev</span>
                                </span>
                            </a>
                        </div>

                        <div class="auth-shell__card">
                            {{ $slot }}
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </body>
</html>
