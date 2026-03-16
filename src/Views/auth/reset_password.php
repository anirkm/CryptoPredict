<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réinitialiser le mot de passe - CryptoPredict</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=SF+Pro+Display:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        tailwind.config = {
            theme: {
                fontFamily: { 'sans': ['"SF Pro Display"', 'system-ui', 'sans-serif'] },
                extend: {
                    colors: {
                        'app-black': '#000000',
                        'app-dark': '#0A0A0A',
                        'app-gray': '#1A1A1A',
                        'app-light': '#2A2A2A',
                        'app-border': 'rgba(255,255,255,0.05)',
                        'app-text': 'rgba(255,255,255,0.80)',
                        'app-accent': '#0071E3',
                        'app-red': '#F65164',
                    },
                }
            }
        }
    </script>
    <style>
        body {
            background: #000;
            color: rgba(255, 255, 255, 0.95);
        }

        .neo-glass {
            background: rgba(10, 10, 10, 0.5);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.05);
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .fade-in {
            opacity: 0;
            animation: fadeIn 0.8s ease-in-out forwards;
        }

        @keyframes fadeIn {
            0% {
                opacity: 0;
                transform: translateY(15px);
            }

            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .fade-in-delay-0 {
            animation-delay: 0s;
        }

        .fade-in-delay-1 {
            animation-delay: 0.2s;
        }

        .fade-in-delay-2 {
            animation-delay: 0.4s;
        }

        .fade-in-delay-3 {
            animation-delay: 0.6s;
        }

        .input-focus {
            transition: all 0.3s ease;
        }

        .input-focus:focus {
            border-color: #0071E3;
            box-shadow: 0 0 0 3px rgba(0, 113, 227, 0.2), 0 0 8px 2px rgba(0, 113, 227, 0.3);
        }

        .btn-primary {
            background: linear-gradient(to right, #0071E3, #005BB5);
            color: white;
            border: none;
        }

        .btn-primary:hover {
            background: linear-gradient(to right, #005BB5, #004494);
            transform: translateY(-2px);
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>

<body class="font-sans antialiased tracking-tight min-h-screen bg-app-black">
    <div class="flex justify-center items-center min-h-screen px-4 sm:px-6">
        <div class="neo-glass rounded-xl p-4 sm:p-8 w-full max-w-md fade-in fade-in-delay-0">
            <div class="text-center mb-6">
                <img src="https://cryptologos.cc/logos/bitcoin-btc-logo.png" alt="CryptoPredict" class="h-12 mx-auto">
            </div>
            <h2 class="text-3xl font-bold text-center text-white mb-6 fade-in fade-in-delay-1">Réinitialiser le mot de passe</h2>
            <?php if (isset($error)): ?>
                <div
                    class="bg-app-red/10 border border-app-red text-app-red px-4 py-2 rounded mb-4 fade-in fade-in-delay-2">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>
            <form method="POST" action="/do-reset-password/<?php echo $token; ?>">
                <div class="mb-6 fade-in fade-in-delay-2 relative">
                    <label for="password" class="block text-app-text text-sm font-medium mb-2">Nouveau mot de
                        passe</label>
                    <div class="relative">
                        <i class="fas fa-lock absolute left-3 top-1/2 transform -translate-y-1/2 text-app-text"></i>
                        <input type="password" id="password" name="password"
                            class="w-full p-3 pl-10 rounded-lg bg-app-dark text-white border border-app-border input-focus focus:outline-none"
                            required aria-required="true">
                    </div>
                </div>
                <div class="mb-6 fade-in fade-in-delay-3 relative">
                    <label for="confirm_password" class="block text-app-text text-sm font-medium mb-2">Confirmer</label>
                    <div class="relative">
                        <i class="fas fa-lock absolute left-3 top-1/2 transform -translate-y-1/2 text-app-text"></i>
                        <input type="password" id="confirm_password" name="confirm_password"
                            class="w-full p-3 pl-10 rounded-lg bg-app-dark text-white border border-app-border input-focus focus:outline-none"
                            required aria-required="true">
                    </div>
                </div>
                <button type="submit"
                    class="w-full px-6 py-3 rounded-full font-semibold text-sm uppercase tracking-wide btn-primary transition-colors duration-300 fade-in fade-in-delay-3">
                    Réinitialiser
                </button>
            </form>
        </div>
    </div>
</body>

</html>