<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name', 'Laravel'))</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

    <!-- Scripts -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        green: {
                            50: '#f0fdf4',
                            100: '#dcfce7',
                            200: '#bbf7d0',
                            300: '#86efac',
                            400: '#4ade80',
                            500: '#22c55e',
                            600: '#16a34a',
                            700: '#15803d',
                            800: '#166534',
                            900: '#14532d',
                        }
                    },
                    animation: {
                        'slide-up': 'slideUp 0.25s ease-out',
                        'slide-down': 'slideDown 0.25s ease-out',
                        'slide-left': 'slideLeft 0.3s ease-out',
                        'slide-right': 'slideRight 0.3s ease-out',
                        'fade-in': 'fadeIn 0.2s ease-in-out',
                        'scale-in': 'scaleIn 0.25s cubic-bezier(0.4, 0, 0.2, 1)',
                        'pulse-soft': 'pulse 4s ease-in-out infinite',
                        'glow': 'glow 4s ease-in-out infinite'
                    },
                    keyframes: {
                        slideUp: {
                            from: { opacity: '0', transform: 'translateY(20px)' },
                            to: { opacity: '1', transform: 'translateY(0)' }
                        },
                        slideDown: {
                            from: { opacity: '0', transform: 'translateY(-20px)' },
                            to: { opacity: '1', transform: 'translateY(0)' }
                        },
                        slideLeft: {
                            from: { opacity: '0', transform: 'translateX(20px)' },
                            to: { opacity: '1', transform: 'translateX(0)' }
                        },
                        slideRight: {
                            from: { opacity: '0', transform: 'translateX(-20px)' },
                            to: { opacity: '1', transform: 'translateX(0)' }
                        },
                        fadeIn: {
                            from: { opacity: '0' },
                            to: { opacity: '1' }
                        },
                        scaleIn: {
                            from: { opacity: '0', transform: 'scale(.95)' },
                            to: { opacity: '1', transform: 'scale(1)' }
                        },
                        pulse: {
                            '50%': { opacity: '.5' }
                        },
                        glow: {
                            '0%, 100%': { boxShadow: '0 0 10px #22c55e4d' },
                            '50%': { boxShadow: '0 0 20px #22c55e80' }
                        }
                    }
                }
            }
        }
    </script>

</head>
<body class="antialiased">
    @yield('content')

    <!-- Scripts -->
     <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
     
    @stack('scripts')
</body>
</html>

