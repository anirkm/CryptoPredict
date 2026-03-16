<!DOCTYPE html>
<html lang="fr" class="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CryptoPredict · Import Data</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                fontFamily: {
                    'sans': ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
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
        :root {
            --header-height: 70px;
        }

        body {
            background: #000000;
            color: rgba(255, 255, 255, 0.95);
            font-feature-settings: "ss01", "ss02", "ss03";
        }

        .card {
            background: #0A0A0A;
            border: 1px solid rgba(255, 255, 255, 0.04);
            border-radius: 20px;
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

        /* Barre de défilement custom */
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

        /* Animation d'apparition */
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
            opacity: 0;
        }

        .delay-100 {
            animation-delay: 0.1s;
        }

        .delay-200 {
            animation-delay: 0.2s;
        }

        .delay-300 {
            animation-delay: 0.3s;
        }

        /* Animations pour la zone de dépôt */
        @keyframes pulse {

            0%,
            100% {
                opacity: 1;
                transform: scale(1);
            }

            50% {
                opacity: 0.85;
                transform: scale(1.01);
            }
        }

        .drop-zone.active {
            animation: pulse 1.5s infinite;
            border-color: rgba(255, 255, 255, 0.15);
            background-color: rgba(255, 255, 255, 0.03);
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.2);
        }

        /* Animation d'aperçu du fichier */
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .file-item {
            animation: slideIn 0.3s ease forwards;
        }

        /* Pastilles */
        .pill {
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 500;
        }

        .pill-users {
            background-color: rgba(59, 130, 246, 0.1);
            color: #3B82F6;
        }

        .pill-trades {
            background-color: rgba(16, 185, 129, 0.1);
            color: #10B981;
        }

        .pill-cryptos {
            background-color: rgba(245, 158, 11, 0.1);
            color: #F59E0B;
        }

        /* Animation de la barre de progression */
        @keyframes progressAnimation {
            0% {
                width: 0%;
            }

            100% {
                width: 100%;
            }
        }

        .progress-animation {
            animation: progressAnimation 2s ease forwards;
        }

        .btn {
            transition: all 0.2s;
            position: relative;
            overflow: hidden;
        }

        .btn::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 5px;
            height: 5px;
            background: rgba(255, 255, 255, 0.3);
            opacity: 0;
            border-radius: 100%;
            transform: scale(1, 1) translate(-50%);
            transform-origin: 50% 50%;
        }

        .btn:focus:not(:active)::after {
            animation: ripple 1s ease-out;
        }

        @keyframes ripple {
            0% {
            transform: scale(0, 0);
            opacity: 0.5;
            }

            20% {
            transform: scale(25, 25);
            opacity: 0.3;
            }

            100% {
            opacity: 0;
            transform: scale(40, 40);
            }
        }

        .tab-indicator {
            transition: left 0.3s ease, width 0.3s ease;
        }

        /* Animations du tableau de bord */
        .animate-slide-in {
            animation: slideIn 0.6s ease-out;
        }

        /* Effet de survol */
        .hover-lift {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .hover-lift:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.7);
        }

        /* Bordure néon du tableau de bord */
        .neon-border {
            box-shadow: 0 0 15px rgba(59, 130, 246, 0.4), 0 0 25px rgba(59, 130, 246, 0.2);
        }

        /* Améliorations de la carte de fichier */
        .backdrop-blur-xl {
            backdrop-filter: blur(20px);
        }

        /* Styles d'onglets améliorés */
        .tab-button {
            transition: all 0.2s ease;
        }

        .tab-button.active span {
            color: white;
        }

        .tab-indicator {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* Améliorations des lignes de tableau */
        #users-table tr,
        #trades-table tr {
            transition: background-color 0.2s ease;
        }

        #users-table tr:hover,
        #trades-table tr:hover {
            background-color: rgba(255, 255, 255, 0.03);
        }

        /* Style des éléments de validation */
        #validation-issues-list li {
            background: linear-gradient(to right, rgba(239, 68, 68, 0.08), rgba(239, 68, 68, 0.03));
            border: 1px solid rgba(239, 68, 68, 0.15);
            border-radius: 12px;
            padding: 12px 16px;
            transition: all 0.2s ease;
        }

        #validation-issues-list li:hover {
            background: linear-gradient(to right, rgba(239, 68, 68, 0.1), rgba(239, 68, 68, 0.05));
            transform: translateY(-1px);
        }

        /* Améliorations des boutons d'action */
        #start-import {
            position: relative;
            overflow: hidden;
        }

        #start-import:after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(to right, transparent, rgba(255, 255, 255, 0.1), transparent);
            transform: translateX(-100%);
            transition: transform 0.6s ease;
        }

        #start-import:hover:after {
            transform: translateX(100%);
        }
    </style>
</head>

<body class="font-sans antialiased tracking-tight min-h-screen bg-app-bg text-app-text flex flex-col">
    <div class="flex-1">
        <?php require_once __DIR__ . '/../header.php'; ?>

        <!-- Section d'Importation -->
        <div class="relative overflow-hidden mb-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8">
                <div class="text-center sm:text-left animate-fade-in">
                    <h1 class="text-5xl md:text-6xl font-bold tracking-tight gradient-text mb-2">Import Data</h1>
                    <p class="text-app-text-secondary text-lg font-light max-w-2xl">
                        Add users and trades to the platform by importing JSON data files
                    </p>
                </div>
            </div>
            <div class="absolute -top-24 -right-24 w-96 h-96 bg-app-accent/5 rounded-full filter blur-3xl"></div>
            <div class="absolute -bottom-32 -left-32 w-96 h-96 bg-app-accent/5 rounded-full filter blur-3xl"></div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 pb-16">
            <!-- Messages -->
            <?php if (isset($_SESSION['message'])): ?>
                <div
                    class="bg-green-950/90 text-green-200 p-6 mb-10 rounded-2xl shadow-xl animate-slide-in neon-border glow-hover">
                    <?php echo $_SESSION['message'];
                    unset($_SESSION['message']); ?>
                </div>
            <?php endif; ?>
            <?php if (isset($_SESSION['error'])): ?>
                <div
                    class="bg-red-950/90 text-red-200 p-6 mb-10 rounded-2xl shadow-xl animate-slide-in neon-border glow-hover">
                    <?php echo $_SESSION['error'];
                    unset($_SESSION['error']); ?>
                </div>
            <?php endif; ?>

            <!-- Formulaire caché pour la soumission -->
            <form id="import-form" action="/admin/import/process" method="post" enctype="multipart/form-data"
                class="hidden">
                <input type="file" name="data_file" id="server-file-input">
            </form>

            <!-- Contenu Principal -->
            <div class="flex flex-col space-y-8">
                <!-- Section de Téléversement  -->
                <div class="card p-1 animate-fade-in delay-100 max-w-3xl mx-auto w-full">
                    <div id="drop-zone"
                        class="drop-zone bg-app-card/60 border border-app-border/50 rounded-2xl p-16 text-center cursor-pointer transition-all flex flex-col items-center justify-center space-y-6">
                        <div
                            class="w-24 h-24 rounded-full bg-app-card-hover/80 flex items-center justify-center shadow-md">
                            <i class="fas fa-file-import text-white/80 text-3xl"></i>
                        </div>
                        <div class="space-y-2">
                            <p class="text-white text-xl font-medium">Drop your JSON file here</p>
                            <p class="text-app-text-secondary">or click to browse files</p>
                        </div>
                        <div class="flex flex-wrap gap-3 justify-center mt-4 max-w-md">
                            <span class="pill pill-users">Users</span>
                            <span class="pill pill-trades">Trades</span>
                            <span class="pill pill-cryptos">Combined Data</span>
                        </div>
                        <input type="file" id="file-input" accept="application/json" class="hidden">
                    </div>
                </div>

                <!-- Section des Modèles -->
                <div class="grid md:grid-cols-2 gap-6 animate-fade-in delay-200 max-w-5xl mx-auto w-full">
                    <div class="card p-6">
                        <div class="flex items-center justify-between mb-5">
                            <div class="flex items-center">
                                <div
                                    class="w-10 h-10 rounded-full bg-app-blue/10 flex items-center justify-center mr-3">
                                    <i class="fas fa-user text-app-blue"></i>
                                </div>
                                <h3 class="text-lg font-medium">Users Template</h3>
                            </div>
                            <button id="copy-users-template"
                                class="text-app-text-secondary hover:text-app-blue transition-colors p-2 rounded-full hover:bg-app-blue/10">
                                <i class="far fa-copy"></i>
                            </button>
                        </div>
                        <div class="relative">
                            <div
                                class="absolute top-2 right-2 text-xs text-app-text-secondary bg-app-bg px-2 py-1 rounded">
                                JSON</div>
                            <pre
                                class="text-xs text-app-text-secondary p-4 rounded-xl bg-black/20 whitespace-pre-wrap overflow-x-auto">{
  "users": [
    {
      "id": 1,
      "email": "user@example.com",
      "username": "trader1",
      "password": "password123"
    }
  ]
}</pre>
                        </div>
                    </div>

                    <div class="card p-6">
                        <div class="flex items-center justify-between mb-5">
                            <div class="flex items-center">
                                <div
                                    class="w-10 h-10 rounded-full bg-app-green/10 flex items-center justify-center mr-3">
                                    <i class="fas fa-exchange-alt text-app-green"></i>
                                </div>
                                <h3 class="text-lg font-medium">Trades Template</h3>
                            </div>
                            <button id="copy-trades-template"
                                class="text-app-text-secondary hover:text-app-green transition-colors p-2 rounded-full hover:bg-app-green/10">
                                <i class="far fa-copy"></i>
                            </button>
                        </div>
                        <div class="relative">
                            <div
                                class="absolute top-2 right-2 text-xs text-app-text-secondary bg-app-bg px-2 py-1 rounded">
                                JSON</div>
                            <pre
                                class="text-xs text-app-text-secondary p-4 rounded-xl bg-black/20 whitespace-pre-wrap overflow-x-auto">{
  "trades": [
    {
      "user_id": 1,
      "crypto_id": 1,
      "type": "buy",
      "amount": 0.5,
      "price": 30000
    }
  ]
}</pre>
                        </div>
                    </div>
                </div>

                <!-- Modèle Combiné -->
                <div class="card p-6 animate-fade-in delay-200 max-w-5xl mx-auto w-full">
                    <div class="flex items-center justify-between mb-5">
                        <div class="flex items-center">
                            <div class="w-10 h-10 rounded-full bg-app-yellow/10 flex items-center justify-center mr-3">
                                <i class="fas fa-file-code text-app-yellow"></i>
                            </div>
                            <h3 class="text-lg font-medium">Combined Template</h3>
                        </div>
                        <button id="copy-combined-template"
                            class="text-app-text-secondary hover:text-app-yellow transition-colors p-2 rounded-full hover:bg-app-yellow/10">
                            <i class="far fa-copy"></i>
                        </button>
                    </div>
                    <div class="relative">
                        <div class="absolute top-2 right-2 text-xs text-app-text-secondary bg-app-bg px-2 py-1 rounded">
                            JSON</div>
                        <pre
                            class="text-xs text-app-text-secondary p-4 rounded-xl bg-black/20 whitespace-pre-wrap overflow-x-auto">{
  "users": [
    {
      "id": 1,
      "email": "user@example.com",
      "username": "trader1",
      "password": "password123"
    }
  ],
  "trades": [
    {
      "user_id": 1,
      "crypto_id": 1,
      "type": "buy",
      "amount": 0.5,
      "price": 30000
    },
    {
      "user_id": 1,
      "crypto_id": 2,
      "type": "sell",
      "amount": 10,
      "price": 1.05
    }
  ]
}</pre>
                    </div>
                </div>

                <!-- Section Responsive - États d'Aperçu -->
                <div class="max-w-5xl mx-auto w-full">
                    <!-- État Vide -->
                    <div id="empty-state" class="animate-fade-in delay-300 text-center py-10">
                        <div class="inline-flex items-center justify-center h-16 w-16 rounded-full bg-app-border mb-4">
                            <i class="fas fa-arrow-up text-app-text-secondary"></i>
                        </div>
                        <p class="text-app-text-secondary max-w-md mx-auto">
                            Select or drop a file above to preview and validate it before importing
                        </p>
                    </div>

                    <!-- Carte d'Infos sur le Fichier -->
                    <div id="file-info-card" class="animate-fade-in delay-100 hidden">
                        <div
                            class="backdrop-blur-xl bg-gradient-to-b from-app-card/90 to-app-card rounded-3xl overflow-hidden shadow-2xl border border-white/5 mb-8">
                            <!-- En-tête avec les informations du fichier -->
                            <div class="flex justify-between items-center p-6 border-b border-app-border/40">
                                <div class="flex items-center gap-4">
                                    <div
                                        class="w-12 h-12 rounded-2xl bg-gradient-to-br from-app-accent/20 to-app-accent/10 flex items-center justify-center backdrop-blur-sm shadow-inner">
                                        <i class="fas fa-file-code text-app-accent/90"></i>
                                    </div>
                                    <div>
                                        <p id="filename" class="text-white font-medium text-lg">file.json</p>
                                        <p id="file-size" class="text-app-text-secondary/80 text-sm">0 KB</p>
                                    </div>
                                </div>
                                <button id="clear-file"
                                    class="group p-2.5 rounded-xl hover:bg-app-red/10 transition-colors duration-200">
                                    <i
                                        class="fas fa-times text-app-text-secondary group-hover:text-app-red transition-colors"></i>
                                </button>
                            </div>

                            <!-- Section de résumé des statistiques -->
                            <div class="grid grid-cols-2 md:grid-cols-4 gap-1 p-6 bg-app-card-hover/20">
                                <div
                                    class="flex flex-col items-center p-4 rounded-xl bg-gradient-to-b from-app-blue/5 to-transparent">
                                    <span class="text-3xl font-bold text-white mb-1" id="users-count">0</span>
                                    <span class="text-xs tracking-wide text-app-text-secondary uppercase">Users</span>
                                </div>
                                <div
                                    class="flex flex-col items-center p-4 rounded-xl bg-gradient-to-b from-app-green/5 to-transparent">
                                    <span class="text-3xl font-bold text-white mb-1" id="trades-count">0</span>
                                    <span class="text-xs tracking-wide text-app-text-secondary uppercase">Trades</span>
                                </div>
                            </div>

                            <!-- Navigation par onglets avec style raffiné -->
                            <div class="pt-4 px-6 border-b border-app-border/40 relative">
                                <div class="flex items-center relative space-x-8">
                                    <button id="tab-users" class="group tab-button active relative pb-4">
                                        <span
                                            class="text-white font-medium group-hover:text-white transition-colors">Users</span>
                                    </button>
                                    <button id="tab-trades" class="group tab-button relative pb-4">
                                        <span
                                            class="text-app-text-secondary font-medium group-hover:text-white transition-colors">Trades</span>
                                    </button>
                                    <button id="tab-validation" class="group tab-button relative pb-4">
                                        <span
                                            class="text-app-text-secondary font-medium group-hover:text-white transition-colors">Validation</span>
                                    </button>
                                    <div
                                        class="tab-indicator absolute bottom-0 h-0.5 bg-app-accent rounded-full transform">
                                    </div>
                                </div>
                            </div>

                            <!-- Contenu des onglets avec style raffiné -->
                            <div class="tab-content max-h-96 overflow-y-auto">
                                <!-- Onglet Utilisateurs -->
                                <div id="content-users" class="tab-pane">
                                    <div class="overflow-x-auto">
                                        <table class="w-full">
                                            <thead>
                                                <tr class="border-b border-app-border/40">
                                                    <th
                                                        class="px-6 py-4 text-xs font-medium text-app-text-secondary/80 uppercase tracking-wider text-left">
                                                        ID</th>
                                                    <th
                                                        class="px-6 py-4 text-xs font-medium text-app-text-secondary/80 uppercase tracking-wider text-left">
                                                        Username</th>
                                                    <th
                                                        class="px-6 py-4 text-xs font-medium text-app-text-secondary/80 uppercase tracking-wider text-left">
                                                        Email</th>
                                                </tr>
                                            </thead>
                                            <tbody id="users-table" class="divide-y divide-app-border/20">
                                                <!-- Les utilisateurs seront affichés ici -->
                                            </tbody>
                                        </table>
                                    </div>
                                    <div id="no-users-message"
                                        class="flex flex-col items-center justify-center py-16 text-center text-app-text-secondary/70">
                                        <div
                                            class="w-16 h-16 rounded-full bg-app-card-hover/50 flex items-center justify-center mb-4">
                                            <i class="fas fa-user text-app-text-secondary/30 text-xl"></i>
                                        </div>
                                        <p class="text-sm">No users found in the imported file</p>
                                    </div>
                                </div>

                                <!-- Onglet Transactions -->
                                <div id="content-trades" class="tab-pane hidden">
                                    <div class="overflow-x-auto">
                                        <table class="w-full">
                                            <thead>
                                                <tr class="border-b border-app-border/40">
                                                    <th
                                                        class="px-6 py-4 text-xs font-medium text-app-text-secondary/80 uppercase tracking-wider text-left">
                                                        User ID</th>
                                                    <th
                                                        class="px-6 py-4 text-xs font-medium text-app-text-secondary/80 uppercase tracking-wider text-left">
                                                        Crypto ID</th>
                                                    <th
                                                        class="px-6 py-4 text-xs font-medium text-app-text-secondary/80 uppercase tracking-wider text-left">
                                                        Type</th>
                                                    <th
                                                        class="px-6 py-4 text-xs font-medium text-app-text-secondary/80 uppercase tracking-wider text-left">
                                                        Amount</th>
                                                    <th
                                                        class="px-6 py-4 text-xs font-medium text-app-text-secondary/80 uppercase tracking-wider text-left">
                                                        Price</th>
                                                </tr>
                                            </thead>
                                            <tbody id="trades-table" class="divide-y divide-app-border/20">
                                                <!-- Les transactions seront insérées ici -->
                                            </tbody>
                                        </table>
                                    </div>
                                    <div id="no-trades-message"
                                        class="flex flex-col items-center justify-center py-16 text-center text-app-text-secondary/70">
                                        <div
                                            class="w-16 h-16 rounded-full bg-app-card-hover/50 flex items-center justify-center mb-4">
                                            <i class="fas fa-exchange-alt text-app-text-secondary/30 text-xl"></i>
                                        </div>
                                        <p class="text-sm">No trades found in the imported file</p>
                                    </div>
                                </div>

                                <!-- Onglet Validation -->
                                <div id="content-validation" class="tab-pane hidden p-6">
                                    <div id="validation-success"
                                        class="p-6 rounded-2xl bg-gradient-to-r from-app-green/10 to-app-green/5 border border-app-green/20 mb-4 hidden">
                                        <div class="flex items-center">
                                            <div
                                                class="w-12 h-12 rounded-xl bg-app-green/10 flex items-center justify-center mr-4">
                                                <i class="fas fa-check-circle text-app-green text-xl"></i>
                                            </div>
                                            <div>
                                                <h3 class="text-app-green font-medium">Validation Passed</h3>
                                                <p class="text-sm text-app-text-secondary/80 mt-1">The file structure is
                                                    valid and ready to be imported</p>
                                            </div>
                                        </div>
                                    </div>

                                    <div id="validation-issues" class="hidden space-y-6">
                                        <div
                                            class="p-6 rounded-2xl bg-gradient-to-r from-app-red/10 to-app-red/5 border border-app-red/20">
                                            <div class="flex items-center">
                                                <div
                                                    class="w-12 h-12 rounded-xl bg-app-red/10 flex items-center justify-center mr-4">
                                                    <i class="fas fa-exclamation-circle text-app-red text-xl"></i>
                                                </div>
                                                <div>
                                                    <h3 class="text-app-red font-medium">Validation Issues</h3>
                                                    <p class="text-sm text-app-text-secondary/80 mt-1">Please fix the
                                                        following issues before importing:</p>
                                                </div>
                                            </div>
                                        </div>

                                        <ul id="validation-issues-list" class="space-y-3">
                                            <!-- Les problèmes de validation seront affichés ici -->
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <!-- Boutons d'action avec un style raffiné -->
                            <div class="p-6 border-t border-app-border/40 bg-app-card-hover/10 backdrop-blur-sm">
                                <div class="flex justify-end gap-4">
                                    <button id="cancel-import"
                                        class="px-6 py-3 border border-app-border/40 rounded-xl text-app-text-secondary hover:text-white bg-black/20 hover:bg-black/40 transition-all duration-200 backdrop-blur-sm">
                                        Cancel
                                    </button>
                                    <button id="start-import"
                                        class="px-6 py-3 bg-gradient-to-r from-app-accent to-app-accent-secondary hover:from-app-accent-hover hover:to-app-accent text-white rounded-xl transition-all duration-200 shadow-lg shadow-app-accent/20 flex items-center gap-2">
                                        <i class="fas fa-file-import"></i>
                                        Import Data
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Progression d'importation -->
                    <div id="import-progress" class="card p-8 animate-fade-in delay-100 hidden">
                        <h2 class="text-xl font-medium text-white mb-8 flex items-center">
                            <i class="fas fa-sync-alt fa-spin mr-3 text-app-accent"></i>
                            Importing Data
                        </h2>

                        <div class="space-y-8 max-w-2xl mx-auto">
                            <!-- Progression de l'import des utilisateurs -->
                            <div class="space-y-3">
                                <div class="flex justify-between text-sm">
                                    <span>Users</span>
                                    <span id="users-progress-text" class="font-medium text-app-accent">0/0</span>
                                </div>
                                <div class="h-2 bg-app-bg rounded-full overflow-hidden">
                                    <div id="users-progress-bar"
                                        class="h-full bg-app-accent rounded-full w-0 transition-all duration-300 ease-out">
                                    </div>
                                </div>
                            </div>

                            <!-- Progression de l'import des transactions -->
                            <div class="space-y-3">
                                <div class="flex justify-between text-sm">
                                    <span>Trades</span>
                                    <span id="trades-progress-text" class="font-medium text-app-accent">0/0</span>
                                </div>
                                <div class="h-2 bg-app-bg rounded-full overflow-hidden">
                                    <div id="trades-progress-bar"
                                        class="h-full bg-app-accent rounded-full w-0 transition-all duration-300 ease-out">
                                    </div>
                                </div>
                            </div>

                            <!-- État de la progression -->
                            <div class="p-6 rounded-xl bg-app-card-hover border border-app-border text-center">
                                <h3 id="progress-status" class="font-medium text-white text-lg mb-1">Processing...
                                </h3>
                                <p id="progress-message" class="text-sm text-app-text-secondary">Preparing data for
                                    import</p>
                            </div>
                        </div>
                    </div>

                    <!-- Message de succès -->
                    <div id="import-success" class="card animate-fade-in delay-100 hidden">
                        <div class="text-center p-10">
                            <div
                                class="inline-flex items-center justify-center h-24 w-24 rounded-full bg-app-green/10 mb-6">
                                <i class="fas fa-check-circle text-app-green text-5xl"></i>
                            </div>
                            <h2 class="text-3xl font-medium text-white mb-3">Import Successful</h2>
                            <p class="text-app-text-secondary mb-10 max-w-lg mx-auto">
                                All data has been successfully processed and added to the database.
                            </p>

                            <div class="inline-grid grid-cols-2 gap-8 mb-10">
                                <div class="bg-app-card p-6 rounded-xl text-center border border-app-border">
                                    <div class="text-app-blue text-3xl font-bold mb-2" id="success-users-count">0
                                    </div>
                                    <div class="text-sm text-app-text-secondary">Users Imported</div>
                                </div>

                                <div class="bg-app-card p-6 rounded-xl text-center border border-app-border">
                                    <div class="text-app-green text-3xl font-bold mb-2" id="success-trades-count">0
                                    </div>
                                    <div class="text-sm text-app-text-secondary">Trades Imported</div>
                                </div>
                            </div>

                            <div class="flex justify-center space-x-4">
                                <a href="/admin/users"
                                    class="btn px-6 py-3 border border-app-border rounded-xl text-app-text-secondary hover:text-white transition-colors">
                                    View Users
                                </a>
                                <a href="/admin/trades"
                                    class="btn px-6 py-3 bg-app-accent hover:bg-app-accent-hover text-white rounded-xl transition-colors shadow-glow flex items-center">
                                    <i class="fas fa-chart-line mr-2"></i>
                                    View Trades
                                </a>
                            </div>
                        </div>
                    </div>

                    <script>
                        document.addEventListener('DOMContentLoaded', function () {
                            // Eléments
                            const dropZone = document.getElementById('drop-zone');
                            const fileInput = document.getElementById('file-input');
                            const serverFileInput = document.getElementById('server-file-input');
                            const importForm = document.getElementById('import-form');
                            const fileInfoCard = document.getElementById('file-info-card');
                            const emptyState = document.getElementById('empty-state');
                            const importProgress = document.getElementById('import-progress');
                            const importSuccess = document.getElementById('import-success');
                            const filename = document.getElementById('filename');
                            const fileSize = document.getElementById('file-size');
                            const usersCount = document.getElementById('users-count');
                            const tradesCount = document.getElementById('trades-count');
                            const usersTable = document.getElementById('users-table');
                            const tradesTable = document.getElementById('trades-table');
                            const noUsersMessage = document.getElementById('no-users-message');
                            const noTradesMessage = document.getElementById('no-trades-message');
                            const validationSuccess = document.getElementById('validation-success');
                            const validationIssues = document.getElementById('validation-issues');
                            const validationIssuesList = document.getElementById('validation-issues-list');
                            const clearFileButton = document.getElementById('clear-file');
                            const startImportButton = document.getElementById('start-import');
                            const cancelImportButton = document.getElementById('cancel-import');
                            const copyUsersTemplateButton = document.getElementById('copy-users-template');
                            const copyTradesTemplateButton = document.getElementById('copy-trades-template');
                            const copyCombinedTemplateButton = document.getElementById('copy-combined-template');

                            // Boutons d'onglet
                            const tabButtons = document.querySelectorAll('.tab-button');
                            const tabPanes = document.querySelectorAll('.tab-pane');
                            const tabIndicator = document.querySelector('.tab-indicator');

                            // Stockage des données
                            let selectedFile = null;
                            let parsedData = null;

                            // Gérer le changement d'onglet
                            function switchTab(index) {
                                // Obtenir la position de l'indicateur
                                const activeTab = tabButtons[index];
                                const tabWidth = activeTab.querySelector('span').offsetWidth;
                                const tabLeft = activeTab.offsetLeft + (activeTab.offsetWidth - tabWidth) / 2;

                                // Mettre à jour la position de l'indicateur - centré sous le texte
                                tabIndicator.style.width = `${tabWidth}px`;
                                tabIndicator.style.left = `${tabLeft}px`;
                                tabIndicator.style.transform = 'none'; // On utilise left au lieu de transform

                                // Mettre à jour les styles des onglets
                                tabButtons.forEach((btn, idx) => {
                                    if (idx === index) {
                                        btn.classList.remove('text-app-text-secondary');
                                        btn.classList.add('text-white');
                                        btn.classList.add('active');
                                    } else {
                                        btn.classList.add('text-app-text-secondary');
                                        btn.classList.remove('text-white');
                                        btn.classList.remove('active');
                                    }
                                });

                                // Cacher tous les panneaux d'onglets
                                tabPanes.forEach(pane => {
                                    pane.classList.add('hidden');
                                });

                                // Afficher le panneau d’onglet sélectionné
                                tabPanes[index].classList.remove('hidden');
                            }

                            // Initialiser les onglets
                            tabButtons.forEach((button, index) => {
                                button.addEventListener('click', () => switchTab(index));
                            });

                            // Définir la position initiale de l'indicateur d'onglet
                            setTimeout(() => {
                                const activeTab = document.querySelector('.tab-button.active');
                                if (activeTab) {
                                    const tabWidth = activeTab.querySelector('span').offsetWidth;
                                    const tabLeft = activeTab.offsetLeft + (activeTab.offsetWidth - tabWidth) / 2;

                                    tabIndicator.style.width = `${tabWidth}px`;
                                    tabIndicator.style.left = `${tabLeft}px`;
                                }
                            }, 100);

                            // Gérer le glisser-déposer
                            ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
                                dropZone.addEventListener(eventName, preventDefaults, false);
                                document.body.addEventListener(eventName, preventDefaults, false);
                            });

                            // Mettre en surbrillance la zone de dépôt lorsqu'un fichier est survolé
                            ['dragenter', 'dragover'].forEach(eventName => {
                                dropZone.addEventListener(eventName, highlight, false);
                            });

                            ['dragleave', 'drop'].forEach(eventName => {
                                dropZone.addEventListener(eventName, unhighlight, false);
                            });

                            // Gérer le dépôt de fichier
                            dropZone.addEventListener('drop', handleDrop, false);

                            // Gérer la sélection de fichier par clic
                            dropZone.addEventListener('click', () => {
                                fileInput.click();
                            });

                            fileInput.addEventListener('change', handleFileSelect, false);

                            // Bouton pour effacer le fichier
                            clearFileButton.addEventListener('click', clearFile);

                            // Bouton d'importation
                            startImportButton.addEventListener('click', startImport);

                            // Bouton d'annulation de l'import
                            cancelImportButton.addEventListener('click', clearFile);

                            // Boutons de copie des modèles
                            copyUsersTemplateButton.addEventListener('click', () => {
                                copyToClipboard(`{
  "users": [
    {
      "id": 1,
      "email": "user@example.com",
      "username": "trader1",
      "password": "password123"
    }
  ]
}`);
                            });

                            copyTradesTemplateButton.addEventListener('click', () => {
                                copyToClipboard(`{
  "trades": [
    {
      "id": 1,
      "user_id": 1,
      "crypto_id": 1,
      "type": "buy",
      "amount": 0.5,
      "price": 30000
    }
  ]
}`);
                            });

                            copyCombinedTemplateButton.addEventListener('click', () => {
                                copyToClipboard(`{
  "users": [
    {
      "id": 1,
      "email": "user@example.com",
      "username": "trader1",
      "password": "password123"
    }
  ],
  "trades": [
    {
      "id": 1,
      "user_id": 1,
      "crypto_id": 1,
      "type": "buy",
      "amount": 0.5,
      "price": 30000
    },
    {
      "id": 2,
      "user_id": 1,
      "crypto_id": 2,
      "type": "sell",
      "amount": 10,
      "price": 1.05
    }
  ]
}`);
                            });

                            // Empêcher les comportements par défaut
                            function preventDefaults(e) {
                                e.preventDefault();
                                e.stopPropagation();
                            }

                            // Mettre en surbrillance la zone de dépôt
                            function highlight() {
                                dropZone.classList.add('active');
                            }

                            // Retirer la surbrillance
                            function unhighlight() {
                                dropZone.classList.remove('active');
                            }

                            // Gérer le dépôt de fichier
                            function handleDrop(e) {
                                const dt = e.dataTransfer;
                                const files = dt.files;

                                if (files.length > 0) {
                                    handleFile(files[0]);
                                }
                            }

                            // Gérer la sélection de fichier
                            function handleFileSelect() {
                                if (fileInput.files.length > 0) {
                                    handleFile(fileInput.files[0]);
                                }
                            }

                            // Traiter le fichier
                            function handleFile(file) {
                                // Vérifier si le fichier est au format JSON
                                if (file.type !== 'application/json' && !file.name.endsWith('.json')) {
                                    showToast('Veuillez sélectionner un fichier JSON valide', 'error');
                                    return;
                                }

                                // Vérifier la taille du fichier (max 10Mo)
                                if (file.size > 10 * 1024 * 1024) {
                                    showToast('La taille du fichier dépasse la limite de 10Mo', 'error');
                                    return;
                                }

                                // Stocker le fichier sélectionné pour la soumission ultérieure
                                selectedFile = file;

                                // Lire le fichier
                                const reader = new FileReader();

                                reader.onload = function (e) {
                                    try {
                                        // Analyser le JSON
                                        parsedData = JSON.parse(e.target.result);

                                        // Afficher les informations du fichier
                                        showFileInfo(file, parsedData);

                                        // Valider les données
                                        validateData(parsedData);

                                    } catch (error) {
                                        console.error('Erreur lors de l\'analyse du JSON:', error);
                                        showToast('Erreur lors de l\'analyse du JSON: ' + error.message, 'error');
                                    }
                                };

                                reader.readAsText(file);
                            }

                            function showFileInfo(file, data) {
                                if (!filename || !fileSize) {
                                    console.error("Les éléments d'affichage du fichier ne sont pas trouvés dans le DOM.");
                                    return;
                                }

                                // Mettre à jour le nom et la taille du fichier
                                filename.textContent = file.name;
                                fileSize.textContent = formatFileSize(file.size);

                                // Le reste du traitement...
                                const users = data.users || [];
                                const trades = data.trades || [];

                                usersCount.textContent = users.length;
                                tradesCount.textContent = trades.length;

                                if (users.length > 0) {
                                    noUsersMessage.classList.add('hidden');
                                    populateUsersTable(users);
                                } else {
                                    noUsersMessage.classList.remove('hidden');
                                    usersTable.innerHTML = '';
                                }

                                if (trades.length > 0) {
                                    noTradesMessage.classList.add('hidden');
                                    populateTradesTable(trades);
                                } else {
                                    noTradesMessage.classList.remove('hidden');
                                    tradesTable.innerHTML = '';
                                }

                                fileInfoCard.classList.remove('hidden');
                                emptyState.classList.add('hidden');
                            }

                            // Remplir le tableau des utilisateurs
                            function populateUsersTable(users) {
                                usersTable.innerHTML = '';

                                users.forEach((user, index) => {
                                    const row = document.createElement('tr');
                                    row.className = 'transition-colors hover:bg-app-card-hover file-item';
                                    row.style.animationDelay = `${index * 50}ms`;

                                    row.innerHTML = `
                    <td class="py-4 px-6">${user.id || 'N/A'}</td>
                    <td class="py-4 px-6">${user.username || 'N/A'}</td>
                    <td class="py-4 px-6">${user.email || 'N/A'}</td>
                `;

                                    usersTable.appendChild(row);
                                });
                            }

                            // Remplir le tableau des transactions
                            function populateTradesTable(trades) {
                                tradesTable.innerHTML = '';

                                trades.forEach((trade, index) => {
                                    const row = document.createElement('tr');
                                    row.className = 'transition-colors hover:bg-app-card-hover file-item';
                                    row.style.animationDelay = `${index * 50}ms`;

                                    // Créer une étiquette pour le type de trade
                                    const typeTag = `<span class="px-2 py-1 text-xs rounded-full ${trade.type === 'buy' ? 'bg-app-green/10 text-app-green' : 'bg-app-red/10 text-app-red'}">${trade.type || 'N/A'}</span>`;

                                    row.innerHTML = `
                    <td class="py-4 px-6">${trade.user_id || 'N/A'}</td>
                    <td class="py-4 px-6">${trade.crypto_id || 'N/A'}</td>
                    <td class="py-4 px-6">${typeTag}</td>
                    <td class="py-4 px-6">${trade.amount ? Number(trade.amount).toFixed(8) : 'N/A'}</td>
                    <td class="py-4 px-6">${trade.price ? '$' + Number(trade.price).toFixed(2) : 'N/A'}</td>
                `;

                                    tradesTable.appendChild(row);
                                });
                            }
                            // Valider les données
                            function validateData(data) {
                                let isValid = true;
                                const issues = [];

                                // Vérifier si les données contiennent des utilisateurs ou des transactions
                                if (!data.users && !data.trades) {
                                    isValid = false;
                                    issues.push({
                                        type: 'error',
                                        message: 'File must contain either "users" or "trades" array'
                                    });
                                }

                                // Valider les utilisateurs s'ils sont présents
                                if (data.users) {
                                    if (!Array.isArray(data.users)) {
                                        isValid = false;
                                        issues.push({
                                            type: 'error',
                                            message: '"users" must be an array'
                                        });
                                    } else {
                                        // Valider chaque utilisateur
                                        data.users.forEach((user, index) => {
                                            if (!user.email) {
                                                isValid = false;
                                                issues.push({
                                                    message: `User #${index + 1} is missing email`
                                                });
                                            }

                                            if (!user.username) {
                                                isValid = false;
                                                issues.push({
                                                    message: `User #${index + 1} is missing username`
                                                });
                                            }

                                            if (!user.password) {
                                                isValid = false;
                                                issues.push({
                                                    message: `User #${index + 1} is missing password`
                                                });
                                            }
                                        });
                                    }
                                }

                                // Valider les transactions si possible
                                if (data.trades) {
                                    if (!Array.isArray(data.trades)) {
                                        isValid = false;
                                        issues.push({
                                            type: 'error',
                                            message: '"trades" must be an array'
                                        });
                                    } else {
                                        // Valider chaque transaction
                                        data.trades.forEach((trade, index) => {
                                            if (!trade.user_id) {
                                                isValid = false;
                                                issues.push({
                                                    message: `Trade #${index + 1} is missing user_id`
                                                });
                                            }

                                            if (!trade.crypto_id) {
                                                isValid = false;
                                                issues.push({
                                                    message: `Trade #${index + 1} is missing crypto_id`
                                                });
                                            }

                                            if (!trade.type) {
                                                isValid = false;
                                                issues.push({
                                                    message: `Trade #${index + 1} is missing type`
                                                });
                                            } else if (trade.type !== 'buy' && trade.type !== 'sell') {
                                                isValid = false;
                                                issues.push({
                                                    message: `Trade #${index + 1} has invalid type (must be "buy" or "sell")`
                                                });
                                            }

                                            if (trade.amount === undefined || trade.amount === null) {
                                                isValid = false;
                                                issues.push({
                                                    message: `Trade #${index + 1} is missing amount`
                                                });
                                            } else if (isNaN(Number(trade.amount)) || Number(trade.amount) <= 0) {
                                                isValid = false;
                                                issues.push({
                                                    message: `Trade #${index + 1} has invalid amount (must be a positive number)`
                                                });
                                            }

                                            if (trade.price === undefined || trade.price === null) {
                                                isValid = false;
                                                issues.push({
                                                    message: `Trade #${index + 1} is missing price`
                                                });
                                            } else if (isNaN(Number(trade.price)) || Number(trade.price) <= 0) {
                                                isValid = false;
                                                issues.push({
                                                    message: `Trade #${index + 1} has invalid price (must be a positive number)`
                                                });
                                            }
                                        });
                                    }
                                }

                                // Afficher les résultats de validation
                                if (isValid) {
                                    validationSuccess.classList.remove('hidden');
                                    validationIssues.classList.add('hidden');
                                    startImportButton.disabled = false;
                                } else {
                                    validationSuccess.classList.add('hidden');
                                    validationIssues.classList.remove('hidden');
                                    startImportButton.disabled = true;

                                    // Remplir la liste des problèmes de validation
                                    validationIssuesList.innerHTML = '';
                                    issues.forEach(issue => {
                                        const li = document.createElement('li');
                                        li.className = 'flex items-start p-3 border border-app-red/10 bg-app-red/5 rounded-lg';
                                        li.innerHTML = `
                        <i class="fas fa-exclamation-circle text-app-red mt-0.5 mr-3"></i>
                        <span>${issue.message}</span>
                    `;
                                        validationIssuesList.appendChild(li);
                                    });
                                }
                                switchTab(2);
                            }

                            // Effacer le fichier
                            function clearFile() {
                                fileInput.value = '';
                                serverFileInput.value = '';
                                selectedFile = null;
                                parsedData = null;

                                fileInfoCard.classList.add('hidden');
                                emptyState.classList.remove('hidden');
                                importProgress.classList.add('hidden');
                                importSuccess.classList.add('hidden');
                            }

                            // Démarrer l'importation
                            function startImport() {
                                if (!selectedFile) {
                                    showToast('No file selected for import', 'error');
                                    return;
                                }

                                fileInfoCard.classList.add('hidden');
                                importProgress.classList.remove('hidden');

                                // Variables de progression
                                const totalUsers = parsedData.users ? parsedData.users.length : 0;
                                const totalTrades = parsedData.trades ? parsedData.trades.length : 0;

                                const usersProgressBar = document.getElementById('users-progress-bar');
                                const tradesProgressBar = document.getElementById('trades-progress-bar');
                                const usersProgressText = document.getElementById('users-progress-text');
                                const tradesProgressText = document.getElementById('trades-progress-text');
                                const progressStatus = document.getElementById('progress-status');
                                const progressMessage = document.getElementById('progress-message');

                                // Valeurs initiales
                                usersProgressText.textContent = `0/${totalUsers}`;
                                tradesProgressText.textContent = `0/${trades_total}`;

                                // Mettre à jour le statut de la progression
                                progressStatus.textContent = 'Preparing Import';
                                progressMessage.textContent = 'Analyzing and validating data...';

                                // Créer un objet DataTransfer et ajouter le fichier sélectionné
                                const dataTransfer = new DataTransfer();
                                dataTransfer.items.add(selectedFile);
                                serverFileInput.files = dataTransfer.files;

                                setTimeout(() => {
                                    // Simuler la progression de l'importation des utilisateurs
                                    if (totalUsers > 0) {
                                        progressMessage.textContent = 'Importing user data...';
                                        simulateProgress(usersProgressBar, totalUsers, (current) => {
                                            usersProgressText.textContent = `${current}/${totalUsers}`;
                                        }, 1500);
                                    } else {
                                        usersProgressBar.style.width = '100%';
                                    }

                                    setTimeout(() => {
                                        progressMessage.textContent = 'Importing trades data...';

                                        // Simuler la progression de l'importation des transactions
                                        if (totalTrades > 0) {
                                            simulateProgress(tradesProgressBar, totalTrades, (current) => {
                                                tradesProgressText.textContent = `${current}/${totalTrades}`;
                                            }, 2000);
                                        } else {
                                            tradesProgressBar.style.width = '100%';
                                        }

                                        // Finaliser l'importation après un délai supplémentaire
                                        setTimeout(() => {
                                            progressStatus.textContent = 'Finalizing Import';
                                            progressMessage.textContent = 'Syncing data and completing the process...';

                                            // Soumettre le formulaire après le délai final
                                            setTimeout(() => {
                                                importForm.submit();
                                            }, 1000);
                                        }, 2000);
                                    }, 1500);
                                }, 800);
                            }

                            function formatFileSize(bytes) {
                                if (bytes < 1024) {
                                    return bytes + ' bytes';
                                } else if (bytes < 1024 * 1024) {
                                    return (bytes / 1024).toFixed(2) + ' KB';
                                } else {
                                    return (bytes / (1024 * 1024)).toFixed(2) + ' MB';
                                }
                            }

                            function simulateProgress(progressBar, total, updateCallback, duration) {
                                const stepTime = duration / total;
                                let current = 0;

                                const interval = setInterval(() => {
                                    current++;
                                    const percentage = (current / total) * 100;
                                    progressBar.style.width = `${percentage}%`;
                                    updateCallback(current);

                                    if (current >= total) {
                                        clearInterval(interval);
                                    }
                                }, stepTime);
                            }

                            function copyToClipboard(text) {
                                // Essayer d'utiliser l'API Clipboard
                                if (navigator.clipboard && window.isSecureContext) {
                                    navigator.clipboard.writeText(text)
                                        .then(() => showToast('Copied to clipboard', 'success'))
                                        .catch(err => {
                                            console.error('Échec de la copie: ', err);
                                            fallbackCopyToClipboard(text);
                                        });
                                } else {
                                    // Autre solution si la page est en http
                                    fallbackCopyToClipboard(text);
                                }
                            }

                            function fallbackCopyToClipboard(text) {
                                try {
                                    // Créer un élément textarea temporaire
                                    const textarea = document.createElement('textarea');
                                    textarea.value = text;

                                    // Le rendre invisible
                                    textarea.style.position = 'absolute';
                                    textarea.style.left = '-9999px';
                                    textarea.style.top = '-9999px';
                                    document.body.appendChild(textarea);

                                    // Sélectionner et copier le texte
                                    textarea.focus();
                                    textarea.select();
                                    const successful = document.execCommand('copy');

                                    document.body.removeChild(textarea);

                                    if (successful) {
                                        showToast('Copied to clipboard', 'success');
                                    } else {
                                        showToast('Failed to copy text', 'error');
                                    }
                                } catch (err) {
                                    console.error('Fallback copy error:', err);
                                    showToast('Failed to copy text', 'error');
                                }
                            }

                            function showToast(message, type) {
                                const existingToasts = document.querySelectorAll('.toast-notification');
                                existingToasts.forEach(toast => {
                                    toast.remove();
                                });

                                const toast = document.createElement('div');
                                toast.className = `toast-notification fixed bottom-4 right-4 py-3 px-5 rounded-xl shadow-lg animate-fade-in z-50 flex items-center ${type === 'error' ? 'bg-app-red/90 text-white' : 'bg-app-accent/90 text-white'
                                    }`;

                                const icon = type === 'error' ? 'exclamation-circle' : 'check-circle';
                                toast.innerHTML = `<i class="fas fa-${icon} mr-3"></i> ${message}`;

                                document.body.appendChild(toast);


                                setTimeout(() => {
                                    toast.style.opacity = '0';
                                    toast.style.transform = 'translateY(10px)';
                                    toast.style.transition = 'all 0.3s ease';

                                    setTimeout(() => {
                                        if (document.body.contains(toast)) {
                                            document.body.removeChild(toast);
                                        }
                                    }, 300);
                                }, 3000);
                            }
                        });
                    </script>
</body>

</html>