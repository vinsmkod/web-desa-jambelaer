<!DOCTYPE html>
<html lang="id" class="min-h-full">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Autentikasi – Desa Jambelaer')</title>

    <!-- Blokir indexing halaman auth oleh mesin pencari -->
    <meta name="robots" content="noindex, nofollow, noarchive">
    <meta name="googlebot" content="noindex, nofollow">

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('uploads/img/DESA_JAMBELAER.png') }}">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Tailwind CSS v4 CDN -->
    <script src="https://unpkg.com/@tailwindcss/browser@4"></script>
    <style type="text/tailwindcss">
        @theme {
            /* Typography */
            --font-sans:    'Inter', ui-sans-serif, system-ui, sans-serif;
            --font-display: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif;

            /* Forest Green Scale */
            --color-forest-950: #071a10;
            --color-forest-900: #0d2b1d;
            --color-forest-800: #1a4731;
            --color-forest-700: #245e3f;
            --color-forest-600: #2d7a52;
            --color-forest-500: #3d9b69;
            --color-forest-400: #5db886;
            --color-forest-200: #aeddc4;
            --color-forest-100: #d6efdf;
            --color-forest-50:  #f0f9f3;

            /* Warm Sand / Stone Scale */
            --color-sand-900:  #4a3520;
            --color-sand-700:  #7a5c30;
            --color-sand-500:  #b88a48;
            --color-sand-400:  #c9a06a;
            --color-sand-300:  #d9ba92;
            --color-sand-200:  #e8d5b0;
            --color-sand-100:  #f2e8d0;
            --color-sand-50:   #faf4e8;

            /* Page Background */
            --color-page:      #fdfaf5;
            --color-surface:   #ffffff;
        }

        body {
            background-color: #fdfaf5;
        }

        .auth-card {
            background: #ffffff;
            border: 1px solid rgba(231, 229, 228, 0.9);
            box-shadow: 0 20px 35px -10px rgba(120, 113, 108, 0.12), 0 1px 3px rgba(0, 0, 0, 0.04);
        }

        .auth-input {
            width: 100%;
            padding-left: 2.5rem;
            padding-right: 1rem;
            padding-top: 0.625rem;
            padding-bottom: 0.625rem;
            background-color: rgba(250, 250, 249, 0.7);
            border: 1px solid #e7e5e4;
            border-radius: 0.75rem;
            font-size: 0.75rem;
            font-weight: 500;
            color: #1c1917;
            transition: all 0.2s;
        }

        .auth-input::placeholder {
            color: #a8a29e;
        }

        .auth-input:focus {
            outline: none;
            background-color: #ffffff;
            border-color: #245e3f;
            box-shadow: 0 0 0 4px rgba(36, 94, 63, 0.1);
        }

        .btn-auth-primary {
            width: 100%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding-top: 0.75rem;
            padding-bottom: 0.75rem;
            padding-left: 1rem;
            padding-right: 1rem;
            background-color: #1a4731;
            color: #ffffff;
            font-family: var(--font-display);
            font-weight: 700;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            border-radius: 0.75rem;
            box-shadow: 0 4px 12px rgba(26, 71, 49, 0.2);
            transition: all 0.2s;
            cursor: pointer;
        }

        .btn-auth-primary:hover {
            background-color: #0d2b1d;
            box-shadow: 0 6px 18px rgba(26, 71, 49, 0.28);
        }

        .btn-auth-primary:active {
            transform: scale(0.99);
        }

        .btn-auth-secondary {
            width: 100%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding-top: 0.625rem;
            padding-bottom: 0.625rem;
            padding-left: 1rem;
            padding-right: 1rem;
            background-color: #fafaf9;
            color: #44403c;
            border: 1px solid #e7e5e4;
            border-radius: 0.75rem;
            font-family: var(--font-display);
            font-weight: 600;
            font-size: 0.75rem;
            transition: all 0.2s;
            text-decoration: none;
        }

        .btn-auth-secondary:hover {
            background-color: #f5f5f4;
            color: #1c1917;
            border-color: #d6d3d1;
        }
    </style>

    <!-- Lucide Icons -->
    <script src="{{ asset('js/lucide.min.js') }}"></script>
    <script>
        if (typeof lucide === 'undefined') {
            document.write('<script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"><\/script>');
        }
    </script>
</head>

<body class="min-h-screen bg-[#fdfaf5] font-sans antialiased flex flex-col items-center justify-center py-8 sm:py-12 px-4 relative selection:bg-forest-800 selection:text-white">

    <!-- Ambient Ivory / Warm Decorative Accents -->
    <div class="fixed inset-0 pointer-events-none overflow-hidden" aria-hidden="true">
        <div class="absolute -top-32 left-1/2 -translate-x-1/2 w-[600px] h-[300px] bg-gradient-to-b from-forest-100/40 via-sand-100/20 to-transparent blur-3xl rounded-full"></div>
        <div class="absolute -bottom-32 -left-32 w-80 h-80 bg-forest-100/30 rounded-full blur-3xl"></div>
        <div class="absolute -top-32 -right-32 w-80 h-80 bg-sand-100/40 rounded-full blur-3xl"></div>
    </div>

    <!-- Main Auth Center Container -->
    <main role="main" class="relative w-full max-w-[420px] z-10 my-auto">
        @yield('content')
    </main>

    <!-- Scripts -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }
        });
    </script>
    @stack('scripts')
</body>

</html>

