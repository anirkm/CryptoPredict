<!DOCTYPE html>
<html lang="en" class="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CryptoPredict · Privacy Policy</title>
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
                <h1 class="text-3xl md:text-4xl font-bold tracking-tight gradient-text">Privacy Policy</h1>
            </header>

            <!-- Content Card -->
            <div class="card p-6 animate-fade-in">
                <!-- Privacy Policy Content -->
                <section class="mb-8">
                    <h2 class="text-2xl font-semibold mb-4"><strong>1. Introduction</strong></h2>
                    <p class="text-app-text-secondary">
                        CryptoPredict (hereinafter referred to as "we," "us," or "our") is committed to protecting the
                        privacy
                        of your personal information. This Privacy Policy describes how we collect, use, and disclose
                        your
                        personal information when you use our website and services (hereinafter referred to as "the
                        Service").
                        <br><br>
                        <b>Please note:</b> CryptoPredict is developed as a school project for educational purposes by
                        Anir Karami, Romain Lambert, and Sirin Berat.
                    </p>
                </section>

                <section class="mb-8">
                    <h2 class="text-2xl font-semibold mb-4"><strong>2. Information We Collect</strong></h2>
                    <p class="text-app-text-secondary">
                        We may collect the following types of information:
                    </p>
                    <ul class="list-disc pl-5 text-app-text-secondary mt-2">
                        <li><strong>Personal Identification Information:</strong> Name, email address, password, and
                            other information
                            you provide when registering or creating an account.</li>
                        <li><strong>Usage Data:</strong> Information about how you use the Service, including the pages
                            you visit,
                            trades you track, cryptocurrency information you search for, and predictions you view.</li>
                        <li><strong>Technical Information:</strong> IP address, browser type, operating system, device
                            information,
                            and other technical information automatically collected when you access the Service.</li>
                        <li><strong>Cookies:</strong> We use cookies for authentication purposes only to manage user
                            sessions and ensure secure access to your account. <b>We do not use cookies for tracking,
                                advertising, or any other non-essential purposes.</b></li>
                        <li><strong>Analytics (Limited for School Project):</strong> As this is a school project, we may
                            collect very basic, anonymized analytics data to understand general usage patterns for
                            project evaluation. This data is not used for commercial purposes and is limited in scope.
                        </li>
                    </ul>
                </section>

                <section class="mb-8">
                    <h2 class="text-2xl font-semibold mb-4"><strong>3. How We Use Your Information</strong></h2>
                    <p class="text-app-text-secondary">
                        We may use your personal information for the following purposes:
                    </p>
                    <ul class="list-disc pl-5 text-app-text-secondary mt-2">
                        <li>To provide, operate, and maintain the Service.</li>
                        <li>To improve, personalize, and develop the Service (within the scope of a school project).
                        </li>
                        <li>To communicate with you, including responding to your inquiries, providing support, and
                            sending you
                            updates and Service-related information (primarily for project-related communication).</li>
                        <li>To monitor and analyze Service usage and trends (for school project evaluation, limited and
                            anonymized).</li>
                        <li>To detect, prevent, and address technical and security issues.</li>
                        <li>To comply with applicable legal obligations (within the context of a school project and
                            responsible data handling).</li>
                    </ul>
                </section>

                <section class="mb-8">
                    <h2 class="text-2xl font-semibold mb-4"><strong>4. Sharing Your Information</strong></h2>
                    <p class="text-app-text-secondary">
                        Given the nature of this being a school project, we aim to minimize data sharing. We may share
                        your personal information with third parties in very limited circumstances:
                    </p>
                    <ul class="list-disc pl-5 text-app-text-secondary mt-2">
                        <li><strong>Service Providers (Limited):</strong> We may use limited third-party services (e.g.,
                            hosting providers) necessary for the operation of the project. These providers are chosen
                            with consideration for data privacy and are contractually obligated to protect your
                            information.</li>
                        <li><strong>Legal Obligations:</strong> We may disclose personal information if required by law,
                            although given the school project context, this is highly unlikely.</li>
                        <li><strong>For Project Evaluation:</strong> Anonymized and aggregated usage data may be shared
                            with instructors or evaluators for the purpose of grading and project assessment. No
                            personally identifiable information will be shared in this context.</li>
                        <li><strong>With Your Consent:</strong> We will not share your personal information with any
                            other third parties without your explicit consent, and such requests are unlikely in the
                            scope of this school project.</li>
                    </ul>
                </section>

                <section class="mb-8">
                    <h2 class="text-2xl font-semibold mb-4"><strong>5. Security of Your Information</strong></h2>
                    <p class="text-app-text-secondary">
                        We take reasonable security measures to protect your personal information from unauthorized
                        access, use, or
                        disclosure, appropriate for a school project. However, please understand that absolute security
                        cannot be guaranteed, especially within the constraints of a student project environment.
                    </p>
                </section>

                <section class="mb-8">
                    <h2 class="text-2xl font-semibold mb-4"><strong>6. Your Rights</strong></h2>
                    <p class="text-app-text-secondary">
                        You have the following rights regarding your personal information, although the scope of these
                        rights may be limited by the educational context of this project:
                    </p>
                    <ul class="list-disc pl-5 text-app-text-secondary mt-2">
                        <li><strong>Access:</strong> You have the right to request access to the personal information we
                            hold about
                            you.</li>
                        <li><strong>Rectification:</strong> You have the right to request the correction of any
                            inaccurate or
                            incomplete personal information we hold about you.</li>
                        <li><strong>Erasure:</strong> You have the right to request the deletion of your personal
                            information in
                            certain circumstances.</li>
                        <li><strong>Objection:</strong> You have the right to object to the processing of your personal
                            information in
                            certain circumstances.</li>
                        <li><strong>Restriction of Processing:</strong> You have the right to request the restriction of
                            the processing
                            of your personal information in certain circumstances.</li>
                        <li><strong>Data Portability:</strong> You have the right to receive your personal information
                            in a structured,
                            commonly used, and machine-readable format and to transmit it to another controller.</li>
                    </ul>
                    <p class="text-app-text-secondary mt-2">
                        To exercise these rights, or if you have any questions, please contact us, the project team, at
                        [contact email address - if applicable for the project, otherwise remove this line or provide a
                        general project contact].
                    </p>
                </section>

                <section class="mb-8">
                    <h2 class="text-2xl font-semibold mb-4"><strong>7. Changes to This Privacy Policy</strong></h2>
                    <p class="text-app-text-secondary">
                        We may update this Privacy Policy from time to time, especially as the school project evolves.
                        We will notify you of any material changes by posting
                        the new Privacy Policy on this page. We encourage you to review this Privacy Policy periodically
                        for any
                        updates.
                    </p>
                </section>

                <section>
                    <h2 class="text-2xl font-semibold mb-4"><strong>8. Contact Us</strong></h2>
                    <p class="text-app-text-secondary">
                        If you have any questions or concerns about this Privacy Policy, please contact the
                        CryptoPredict project team led by Anir Karami, Romain Lambert, and Sirin Berat.
                    </p>
                </section>
            </div>
        </div>
    </div>

    <?php require_once __DIR__ . '/footer.php'; ?>
</body>

</html>