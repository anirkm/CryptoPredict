<!DOCTYPE html>
<html lang="en"></html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration - CryptoPredict</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=SF+Pro+Display:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                fontFamily: {
                    'sans': ['"SF Pro Display"', 'system-ui', 'sans-serif']
                },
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
                        'strength-weak': '#F65164',
                        'strength-medium': '#FFA500',
                        'strength-strong': '#00FA9A',
                        'app-valid': '#34D399',
                        'app-invalid': '#F87171',
                    },
                },
            },
        };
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

        .fade-in-delay-4 {
            animation-delay: 0.8s;
        }

        .input-focus {
            transition: all 0.3s ease;
        }

        .input-focus:focus {
            border-color: #0071E3;
            box-shadow: 0 0 0 2px rgba(0, 113, 227, 0.2);
            outline: none;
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

        .error-message {
            color: #F65164;
            font-size: 0.875rem;
            margin-top: 0.25rem;
            opacity: 0;
            transition: opacity 0.3s ease-in-out;
        }

        .error-message.active {
            opacity: 1;
        }

        input[type='email'],
        input[type='password'],
        input[type='text'] {
            border: 1px solid rgba(255, 255, 255, 0.1);
            background-color: rgba(255, 255, 255, 0.05);
            color: rgba(255, 255, 255, 0.9);
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }

        input[type='email']:focus,
        input[type='password']:focus,
        input[type='text']:focus {
            border-color: #0071E3;
            box-shadow: 0 0 0 2px rgba(0, 113, 227, 0.2);
            outline: none;
        }

        input[type='email'].valid,
        input[type='password'].valid,
        input[type='text'].valid {
            border-color: theme('colors.app-valid');
        }

        input[type='email'].invalid,
        input[type='password'].invalid,
        input[type='text'].invalid {
            border-color: theme('colors.app-invalid');
        }

        .relative i {
            opacity: 0.5;
            transition: opacity 0.3s ease;
        }

        .relative:hover i,
        input[type='email']:focus+i,
        input[type='password']:focus+i,
        input[type='text']:focus+i {
            opacity: 0.8;
        }

        /* Indicateur de force du mot de passe */
        .password-strength-container {
            margin-top: 0.5rem;
            display: flex;
            gap: 0.25rem;
            /* espace entre les indicateurs */
        }

        .password-strength-indicator {
            width: 20%;
            height: 4px;
            background-color: rgba(255, 255, 255, 0.1);
            border-radius: 2px;
            transition: background-color 0.3s ease;
        }

        .password-strength-indicator.weak {
            background-color: #F65164; /* Rouge pour faible */
        }

        .password-strength-indicator.medium {
            background-color: #FFA500; /* Orange pour moyen */
        }

        .password-strength-indicator.strong {
            background-color: #00FA9A; /* Vert pour fort */
        }
    </style>
</head>

<body class="font-sans antialiased tracking-tight min-h-screen bg-app-black">
    <div class="flex justify-center items-center min-h-screen px-4 sm:px-6">
        <div class="neo-glass rounded-xl p-4 sm:p-8 w-full max-w-md fade-in fade-in-delay-0 relative">
            <div class="absolute top-4 left-4 fade-in fade-in-delay-0">
                <a href="/" class="flex items-center text-app-text text-sm hover:text-app-accent transition-colors">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Back to home
                </a>
            </div>
            <div class="text-center mb-6 mt-10">
                <img src="https://cryptologos.cc/logos/bitcoin-btc-logo.png" alt="CryptoPredict" class="h-12 mx-auto">
            </div>
            <h2 class="text-3xl font-bold text-center text-white mb-6 fade-in fade-in-delay-1">Registration</h2>
            <?php if (isset($error)): ?>
                <div
                    class="bg-app-red/10 border border-app-red text-app-red px-4 py-2 rounded mb-4 fade-in fade-in-delay-2">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>
            <form method="POST" action="/do-register" id="registerForm">
                <div class="mb-4 fade-in fade-in-delay-2 relative">
                    <label for="username" class="block text-app-text text-sm font-medium mb-2">Username</label>
                    <div class="relative">
                        <i class="fas fa-user absolute left-3 top-1/2 transform -translate-y-1/2 text-app-text"></i>
                        <input type="text" id="username" name="username"
                            class="w-full p-3 pl-10 rounded-lg bg-app-dark text-white border border-app-border input-focus focus:outline-none"
                            required aria-required="true" aria-invalid="false">
                        <p id="username-error" class="error-message"></p>
                    </div>
                </div>
                <div class="mb-4 fade-in fade-in-delay-2 relative">
                    <label for="email" class="block text-app-text text-sm font-medium mb-2">Email</label>
                    <div class="relative">
                        <i class="fas fa-envelope absolute left-3 top-1/2 transform -translate-y-1/2 text-app-text"></i>
                        <input type="email" id="email" name="email"
                            class="w-full p-3 pl-10 rounded-lg bg-app-dark text-white border border-app-border input-focus focus:outline-none"
                            required aria-required="true" aria-invalid="false">
                        <p id="email-error" class="error-message"></p>
                    </div>
                </div>
                <div class="mb-4 fade-in fade-in-delay-3 relative">
                    <label for="password" class="block text-app-text text-sm font-medium mb-2">Password</label>
                    <div class="relative">
                        <i class="fas fa-lock absolute left-3 top-1/2 transform -translate-y-1/2 text-app-text"></i>
                        <input type="password" id="password" name="password"
                            class="w-full p-3 pl-10 rounded-lg bg-app-dark text-white border border-app-border input-focus focus:outline-none"
                            required aria-required="true" aria-invalid="false">
                        <div class="password-strength-container">
                            <div class="password-strength-indicator"></div>
                            <div class="password-strength-indicator"></div>
                            <div class="password-strength-indicator"></div>
                            <div class="password-strength-indicator"></div>
                            <div class="password-strength-indicator"></div>
                        </div>
                        <p id="password-error" class="error-message"></p>
                    </div>
                </div>
                <div class="mb-4 fade-in fade-in-delay-4 relative">
                    <label for="confirm_password" class="block text-app-text text-sm font-medium mb-2">Confirm password</label>
                    <div class="relative">
                        <i class="fas fa-lock absolute left-3 top-1/2 transform -translate-y-1/2 text-app-text"></i>
                        <input type="password" id="confirm_password" name="confirm_password"
                            class="w-full p-3 pl-10 rounded-lg bg-app-dark text-white border border-app-border input-focus focus:outline-none"
                            required aria-required="true" aria-invalid="false">
                        <p id="confirm_password-error" class="error-message"></p>
                    </div>
                </div>
                <button type="submit"
                    class="w-full px-6 py-3 rounded-full font-semibold text-sm uppercase tracking-wide btn-primary transition-colors duration-300 fade-in fade-in-delay-3">
                    Register
                </button>
            </form>
            <div class="mt-6 text-center fade-in fade-in-delay-4">
                <p class="text-app-text text-sm">Already have an account? <a href="/login"
                        class="text-app-accent hover:underline font-medium">Log in</a></p>
            </div>
        </div>
    </div>
    <script>
        const registerForm = document.getElementById('registerForm');
        const usernameInput = document.getElementById('username');
        const emailInput = document.getElementById('email');
        const passwordInput = document.getElementById('password');
        const confirmPasswordInput = document.getElementById('confirm_password');
        const usernameError = document.getElementById('username-error');
        const emailError = document.getElementById('email-error');
        const passwordError = document.getElementById('password-error');
        const confirmPasswordError = document.getElementById('confirm_password-error');
        const strengthIndicators = Array.from(document.querySelectorAll('.password-strength-indicator'));

        function updatePasswordStrength(password) {
            let strength = 0;
            if (password.length >= 8) strength++; // Longueur minimale
            if (password.match(/[a-z]+/)) strength++; // Minuscule
            if (password.match(/[A-Z]+/)) strength++; // Majuscule
            if (password.match(/[0-9]+/)) strength++; // Chiffres
            if (password.match(/[^a-zA-Z0-9]+/)) strength++; // Caractères spéciaux

            strengthIndicators.forEach((indicator, index) => {
                indicator.className = 'password-strength-indicator'; // Réinitialiser la classe
                if (index < strength) {
                    if (strength <= 2) {
                        indicator.classList.add('weak');
                    } else if (strength <= 4) {
                        indicator.classList.add('medium');
                    } else {
                        indicator.classList.add('strong');
                    }
                }
            });
        }

        function validateInput(inputElement, errorElement, validationFunction, errorMessage) {
            const isValid = validationFunction(inputElement.value);
            inputElement.classList.toggle('invalid', !isValid);
            inputElement.classList.toggle('valid', isValid);
            errorElement.textContent = isValid ? '' : errorMessage;
            errorElement.classList.toggle('active', !isValid);
            inputElement.setAttribute('aria-invalid', String(!isValid));
            return isValid;
        }

        usernameInput.addEventListener('input', function () {
            validateInput(usernameInput, usernameError, (value) => value.length >= 3, "Username must contain at least 3 characters.");
        });

        emailInput.addEventListener('input', function () {
            validateInput(emailInput, emailError, (value) => emailInput.validity.valid, "Please enter a valid email address.");
        });

        passwordInput.addEventListener('input', function () {
            updatePasswordStrength(passwordInput.value);
            validateInput(passwordInput, passwordError, (value) => value.length >= 8, "Password must contain at least 8 characters.");
        });

        confirmPasswordInput.addEventListener('input', function () {
            validateInput(confirmPasswordInput, confirmPasswordError, (value) => value === passwordInput.value, "Passwords do not match.");
        });

        registerForm.addEventListener('submit', function (event) {
            const isUsernameValid = validateInput(usernameInput, usernameError, (value) => value.length >= 3, "Username must contain at least 3 characters.");
            const isEmailValid = validateInput(emailInput, emailError, (value) => emailInput.validity.valid, "Please enter a valid email address.");
            const isPasswordValid = validateInput(passwordInput, passwordError, (value) => value.length >= 8, "Password must contain at least 8 characters.");
            const isConfirmPasswordValid = validateInput(confirmPasswordInput, confirmPasswordError, (value) => value === passwordInput.value, "Passwords do not match.");

            if (!isUsernameValid || !isEmailValid || !isPasswordValid || !isConfirmPasswordValid) {
                event.preventDefault(); // Empêcher la soumission du formulaire si une validation échoue
            }
        });
        document.addEventListener("DOMContentLoaded", function() {
            const passwordInput = document.getElementById("password");
            if (passwordInput) {
                passwordInput.addEventListener("input", function() {
                    updatePasswordStrength(passwordInput.value);
                });
            }
        });
    </script>
</body>

</html>
