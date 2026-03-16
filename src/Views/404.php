<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Page Not Found | CryptoPredict</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap">
    <script>
        tailwind.config = {
            theme: {
                fontFamily: {
                    sans: ['Inter', 'system-ui', '-apple-system', 'BlinkMacSystemFont', 'sans-serif'],
                },
                extend: {
                    colors: {
                        accent: '#0070f3',
                    },
                    animation: {
                        'fade-in': 'fadeIn 0.8s ease-out',
                        'button-glow': 'buttonGlow 1.5s ease-in-out infinite alternate'
                    },
                    keyframes: {
                        fadeIn: {
                            '0%': { opacity: '0', transform: 'translateY(10px)' },
                            '100%': { opacity: '1', transform: 'translateY(0)' }
                        },
                        buttonGlow: {
                            '0%': { boxShadow: '0 0 5px rgba(0, 112, 243, 0.5), 0 0 10px rgba(0, 112, 243, 0.2)' },
                            '100%': { boxShadow: '0 0 8px rgba(0, 112, 243, 0.8), 0 0 20px rgba(0, 112, 243, 0.4)' }
                        }
                    }
                }
            }
        }
    </script>
    <style>
        .modern-button {
            position: relative;
            background: linear-gradient(to right, #0070f3, #0052ad);
            background-size: 200% auto;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .modern-button:hover {
            background-position: right center;
        }

        .modern-button:active {
            transform: translateY(1px) scale(0.98);
        }

        .button-shine {
            position: absolute;
            top: 0;
            left: -100%;
            width: 50%;
            height: 100%;
            background: linear-gradient(to right,
                    rgba(255, 255, 255, 0) 0%,
                    rgba(255, 255, 255, 0.3) 50%,
                    rgba(255, 255, 255, 0) 100%);
            transform: skewX(-20deg);
            transition: all 0.8s;
        }

        .modern-button:hover .button-shine {
            left: 100%;
        }
    </style>
</head>

<body class="font-sans text-white bg-black min-h-screen flex flex-col items-center justify-center p-6">
    <main class="max-w-md w-full animate-fade-in">
        <!-- Erreur 404 -->
        <h1
            class="text-[112px] font-bold leading-none text-transparent bg-clip-text bg-gradient-to-r from-accent to-violet-500 text-center">
            404
        </h1>

        <!-- Message -->
        <div class="mt-4 mb-10 space-y-2 text-center">
            <h2 class="text-2xl font-medium text-white/90">Page Not Found</h2>
            <p class="text-gray-400 text-base">This page does not exist or has been moved.</p>
        </div>

        <!-- Bouton de retour moderne -->
        <div class="flex justify-center">
            <a href="/"
                class="modern-button inline-flex items-center justify-center h-12 px-10 rounded-full text-white font-medium animate-button-glow shadow-lg">
                <span class="relative z-10 flex items-center">
                    Return Home
                    <svg class="ml-2 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    </svg>
                </span>
            </a>
        </div>
    </main>
</body>