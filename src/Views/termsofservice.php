<!DOCTYPE html>
<html lang="en" class="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CryptoPredict · Terms and Conditions</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                fontFamily: {
                    'sans': ['"Inter"', 'system-ui', 'sans-serif'],
                },
                extend: {
                    colors: {
                        'app-bg': '#000000',
                        'app-card': '#0A0A0A',
                        'app-card-hover': '#12121A',
                        'app-border': 'rgba(255,255,255,0.04)',
                        'app-text': 'rgba(255,255,255,0.90)',
                        'app-text-secondary': 'rgba(255,255,255,0.50)',
                        'app-accent': '#6D28D9',
                        'app-accent-hover': '#5B21B6',
                        'app-accent-secondary': '#8B5CF6',
                        'app-green': '#10B981',
                        'app-red': '#EF4444',
                        'app-yellow': '#F59E0B',
                        'app-blue': '#3B82F6',
                    },
                    boxShadow: {
                        'glow': '0 0 25px rgba(109, 40, 217, 0.15)',
                        'card': '0 4px 20px rgba(0, 0, 0, 0.25)',
                    }
                }
            }
        }
    </script>
    <style>
        body {
            background: #000000;
            color: rgba(255, 255, 255, 0.95);
            font-feature-settings: "ss01", "ss02", "ss03";
            line-height: 1.6;
        }

        .card {
            background: #0A0A0A;
            border: 1px solid rgba(255, 255, 255, 0.04);
            border-radius: 16px;
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.25);
        }

        .card:hover {
            background: #12121A;
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.35);
            border-color: rgba(255, 255, 255, 0.08);
        }

        .gradient-text {
            background: linear-gradient(to right, rgba(255, 255, 255, 0.95), rgba(255, 255, 255, 0.7));
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* Barre de défilement personnalisée */
        ::-webkit-scrollbar {
            width: 5px;
            height: 5px;
        }

        ::-webkit-scrollbar-track {
            background: rgba(5, 5, 7, 0.5);
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb {
            background: rgba(109, 40, 217, 0.3);
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: rgba(109, 40, 217, 0.5);
        }

        /* Animation d'apparition progressive */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade-in {
            animation: fadeIn 0.5s ease forwards;
        }

        .animate-delay-100 {
            animation-delay: 100ms;
        }

        .animate-delay-200 {
            animation-delay: 200ms;
        }

        .animate-delay-300 {
            animation-delay: 300ms;
        }

        /* Effet de scintillement */
        .shimmer {
            background: linear-gradient(90deg,
                    rgba(255, 255, 255, 0.03) 0%,
                    rgba(255, 255, 255, 0.08) 50%,
                    rgba(255, 255, 255, 0.03) 100%);
            background-size: 200% 100%;
            animation: shimmer 1.5s infinite;
        }

        @keyframes shimmer {
            0% {
                background-position: -200% 0;
            }

            100% {
                background-position: 200% 0;
            }
        }
    </style>
</head>

<body class="font-sans antialiased tracking-tight min-h-screen bg-app-bg text-app-text">
    <?php require_once __DIR__ . '/header.php'; ?>

    <div class="p-6 md:p-8 pt-14 md:pt-14">
        <div class="max-w-5xl mx-auto">
            <!-- Header -->
            <header class="mb-8">
                <h1 class="text-3xl md:text-4xl font-bold tracking-tight gradient-text">Terms and Conditions of Use</h1>
            </header>

            <!-- Content Card -->
            <div class="card p-6 animate-fade-in">
                <!-- Terms and Conditions Content -->
                <section class="mb-8">
                    <h2 class="text-2xl font-semibold mb-4"><strong>1. Acceptance of Terms</strong></h2>
                    <p class="text-app-text-secondary">
                        By accessing and using CryptoPredict (hereinafter referred to as "the Site"), you agree to be
                        bound by
                        these Terms and Conditions of Use (hereinafter referred to as "the Terms") and all applicable
                        laws and
                        regulations. If you do not agree with any of these Terms, you are prohibited from using or
                        accessing this
                        site.
                        <br><br>
                        <b>Please note:</b> CryptoPredict is developed as a school project for educational purposes.
                    </p>
                </section>

                <section class="mb-8">
                    <h2 class="text-2xl font-semibold mb-4"><strong>2. Service Description</strong></h2>
                    <p class="text-app-text-secondary">
                        CryptoPredict is a platform designed to help traders manage their cryptocurrency portfolios. The
                        Site allows
                        you to track your trades, research cryptocurrency information, and get predictions about future
                        cryptocurrency prices. As a school project, its functionalities and data accuracy may be limited
                        and should not be relied upon for real-world financial decisions.
                    </p>
                </section>

                <section class="mb-8">
                    <h2 class="text-2xl font-semibold mb-4"><strong>3. Use of the Site</strong></h2>
                    <p class="text-app-text-secondary">
                        You agree to use the Site only for lawful purposes and in a manner that does not infringe the
                        rights of,
                        restrict or inhibit anyone else's use and enjoyment of the Site.
                    </p>
                    <ul class="list-disc pl-5 text-app-text-secondary mt-2">
                        <li>You must not use the Site in any way that could damage, disable, overburden, or impair the
                            Site or
                            interfere with any other party's use and enjoyment of the Site.</li>
                        <li>You must not attempt to gain unauthorized access to the Site, other users' accounts, or
                            computer
                            systems or networks connected to the Site.</li>
                        <li>You are responsible for maintaining the confidentiality of your account information and
                            password.</li>
                    </ul>
                </section>

                <section class="mb-8">
                    <h2 class="text-2xl font-semibold mb-4"><strong>4. Predictions and Financial Information</strong>
                    </h2>
                    <p class="text-app-text-secondary">
                        The predictions and financial information provided on CryptoPredict are for informational and
                        educational
                        purposes only as part of a school project. They do not constitute financial advice and should
                        not be interpreted as such. Trading
                        cryptocurrencies involves significant risks, and you may lose your capital. Before making any
                        investment
                        decisions, consult with a professional financial advisor. <b>Do not use CryptoPredict for real
                            financial decisions.</b>
                    </p>
                </section>

                <section class="mb-8">
                    <h2 class="text-2xl font-semibold mb-4"><strong>5. Limitation of Liability</strong></h2>
                    <p class="text-app-text-secondary">
                        To the fullest extent permitted by applicable law, CryptoPredict, its employees, partners, or
                        suppliers
                        shall not be liable for any direct, indirect, incidental, special, consequential or punitive
                        damages,
                        including without limitation, loss of profits, data, use, goodwill, or other intangible losses,
                        resulting
                        from (i) your access to or use of or inability to access or use the Site; (ii) any unauthorized
                        access to
                        or use of our servers and/or any personal information stored therein; (iii) any interruption or
                        cessation
                        of transmission to or from the Site; (iv) any bugs, viruses, trojan horses, or the like that may
                        be
                        transmitted to or through our Site by any third party; (v) any errors or omissions in any
                        content or for
                        any loss or damage of any kind incurred as a result of the use of any content posted, emailed,
                        transmitted,
                        or otherwise made available via the Site. <b>This limitation of liability is especially
                            important given the educational nature of this project.</b>
                    </p>
                </section>

                <section class="mb-8">
                    <h2 class="text-2xl font-semibold mb-4"><strong>6. Modifications to the Terms</strong></h2>
                    <p class="text-app-text-secondary">
                        CryptoPredict reserves the right to modify or replace these Terms at any time. It is your
                        responsibility
                        to check these Terms periodically for changes. Your continued use of the Site after the posting
                        of any
                        changes to the Terms constitutes acceptance of those changes.
                    </p>
                </section>

                <section>
                    <h2 class="text-2xl font-semibold mb-4"><strong>7. Governing Law</strong></h2>
                    <p class="text-app-text-secondary">
                        These Terms shall be governed by and construed in accordance with the laws of France,
                        without
                        regard to its conflict of law provisions.
                    </p>
                </section>
            </div>
        </div>
    </div>

    <?php require_once __DIR__ . '/footer.php'; ?>
</body>

</html>