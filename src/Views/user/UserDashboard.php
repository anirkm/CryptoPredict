<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CryptoPredict · Dashboard</title>
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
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

        .gradient-border {
            position: relative;
        }

        .gradient-border::after {
            content: '';
            position: absolute;
            inset: 0;
            border-radius: inherit;
            padding: 1px;
            background: linear-gradient(to right, rgb(39, 15, 78), rgb(11, 6, 20));
            mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
            -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
            -webkit-mask-composite: xor;
            mask-composite: exclude;
            pointer-events: none;
        }

        .glass-effect {
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
        }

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

        @keyframes pulse {
            0% {
                box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7);
            }

            70% {
                box-shadow: 0 0 0 6px rgba(16, 185, 129, 0);
            }

            100% {
                box-shadow: 0 0 0 0 rgba(16, 185, 129, 0);
            }
        }

        .animate-pulse-green {
            animation: pulse 2s infinite;
        }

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

        @keyframes shimmer {
            0% {
                background-position: -200% 0;
            }

            100% {
                background-position: 200% 0;
            }
        }

        .shimmer {
            background: linear-gradient(90deg,
                    rgba(255, 255, 255, 0.03) 25%,
                    rgba(255, 255, 255, 0.08) 50%,
                    rgba(255, 255, 255, 0.03) 75%);
            background-size: 200% 100%;
            animation: shimmer 2s infinite;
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

        .delay-400 {
            animation-delay: 0.4s;
        }

        .delay-500 {
            animation-delay: 0.5s;
        }

        /* Glow effect */
        .glow-accent {
            box-shadow: 0 0 15px rgba(109, 40, 217, 0.3);
        }

        .glow-green {
            box-shadow: 0 0 15px rgba(16, 185, 129, 0.3);
        }

        .glow-red {
            box-shadow: 0 0 15px rgba(239, 68, 68, 0.3);
        }

        /* Responsive */
        @media (max-width: 640px) {
            .card {
                padding: 1rem !important;
            }

            .text-sm {
                font-size: 0.75rem !important;
            }

            .text-xs {
                font-size: 0.65rem !important;
            }
        }
    </style>
</head>

<body class="font-sans antialiased tracking-tight min-h-screen bg-app-bg text-app-text">
    <?php include __DIR__ . '/../header.php'; ?>

    <div class="min-h-screen pt-[var(--header-height)]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-2 md:py-2 md:pb-16 space-y-8 md:space-y-10">

            <!-- En-tête du tableau de bord -->
            <div class="flex flex-col md:flex-row md:items-end md:justify-between mb-8 md:mb-10 animate-fade-in">
                <div class="space-y-2 mb-6 md:mb-0">
                    <h1 class="text-4xl md:text-5xl font-bold tracking-tight gradient-text">Dashboard</h1>
                    <p class="text-app-text-secondary text-base font-light">Welcome back. Here's your performance
                        overview.</p>
                </div>
                <div class="card p-5 hover:shadow-glow">
                    <div class="text-xs text-app-text-secondary uppercase tracking-widest mb-1.5 font-medium">Portfolio
                        Value</div>
                    <div class="text-2xl md:text-3xl font-semibold gradient-text">
                        €<?= number_format($userData['portfolio_value'], 2) ?></div>
                </div>
            </div>

            <!-- Statistiques rapides -->
            <div class="grid grid-cols-2 md:grid-cols-3 gap-4 md:gap-6">
                <div class="card p-5 animate-fade-in delay-200">
                    <div class="flex items-center justify-between mb-3">
                        <div
                            class="text-xs text-app-text-secondary uppercase tracking-wider font-medium relative group">
                            Win Rate
                            <span
                                class="inline-flex ml-1 text-app-text-secondary hover:text-white cursor-help transition-colors">
                                <i class="fas fa-circle-question text-xs"></i>
                                <div
                                    class="absolute bottom-full left-0 mb-2 w-52 p-3 bg-app-card border border-app-border rounded-lg shadow-xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 text-app-text text-xs font-normal normal-case z-10">
                                    Percentage of your trades that resulted in profit. A higher win rate indicates more
                                    consistent success in trading decisions.
                                </div>
                            </span>
                        </div>
                        <div class="w-8 h-8 rounded-full bg-app-accent-secondary/10 flex items-center justify-center">
                            <i class="fas fa-trophy text-app-accent-secondary text-sm"></i>
                        </div>
                    </div>
                    <div class="text-xl md:text-2xl font-semibold"><?= $userData['win_rate'] ?>%</div>
                    <div class="text-xs text-app-green mt-2 flex items-center">
                        <i class="fas fa-caret-up mr-1"></i> +5%
                    </div>
                </div>

                <div class="card p-5 animate-fade-in delay-300">
                    <div class="flex items-center justify-between mb-3">
                        <div
                            class="text-xs text-app-text-secondary uppercase tracking-wider font-medium relative group">
                            Profit Factor
                            <span
                                class="inline-flex ml-1 text-app-text-secondary hover:text-white cursor-help transition-colors">
                                <i class="fas fa-circle-question text-xs"></i>
                                <div
                                    class="absolute bottom-full left-0 mb-2 w-52 p-3 bg-app-card border border-app-border rounded-lg shadow-xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 text-app-text text-xs font-normal normal-case z-10">
                                    Ratio of gross profits to gross losses. A value above 1.0 means you're profitable
                                    overall, with higher values indicating more efficient trading.
                                </div>
                            </span>
                        </div>
                        <div class="w-8 h-8 rounded-full bg-app-yellow/10 flex items-center justify-center">
                            <i class="fas fa-chart-column text-app-yellow text-sm"></i>
                        </div>
                    </div>
                    <div class="text-xl md:text-2xl font-semibold"><?= number_format($userData['profit_factor'], 1) ?>
                    </div>
                    <div class="text-xs text-app-green mt-2 flex items-center">
                        <i class="fas fa-caret-up mr-1"></i> +0.3
                    </div>
                </div>

                <div class="card p-5 animate-fade-in delay-400">
                    <div class="flex items-center justify-between mb-3">
                        <div class="text-xs text-app-text-secondary uppercase tracking-wider font-medium">Total Trades
                        </div>
                        <div class="w-8 h-8 rounded-full bg-app-green/10 flex items-center justify-center">
                            <i class="fas fa-exchange-alt text-app-green text-sm"></i>
                        </div>
                    </div>
                    <div class="text-xl md:text-2xl font-semibold">
                        <?= $userData['profitable_trades'] + $userData['loss_trades'] ?>
                    </div>
                    <div class="text-xs text-app-text-secondary mt-2">Last 30 days</div>
                </div>
            </div>

            <!-- Statistiques principales et graphique -->
            <div class="grid grid-cols-12 gap-4 md:gap-6">
                <!-- Carte graphique de l'évolution du solde -->
                <div class="col-span-12 lg:col-span-8 card p-6 animate-fade-in delay-100">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-6 gap-4">
                        <div>
                            <h2 class="text-lg font-medium text-white">Portfolio History</h2>
                        </div>
                    </div>
                    <div class="h-72 sm:h-80">
                        <div id="balanceChart"></div>
                    </div>
                </div>

                <!-- Cartes de statistiques -->
                <div class="col-span-12 lg:col-span-4 flex flex-col space-y-4 md:space-y-6">
                    <!-- Carte du facteur de profit -->
                    <div class="card p-6 flex-1 animate-fade-in delay-200">
                        <div class="flex items-center justify-between mb-4">
                            <h2 class="text-base font-medium text-white">Profit Factor</h2>
                            <div class="w-8 h-8 rounded-full bg-app-accent/10 flex items-center justify-center">
                                <i class="fas fa-chart-line text-app-accent text-sm"></i>
                            </div>
                        </div>
                        <div class="flex items-center justify-between">
                            <div class="relative h-28 w-28">
                                <div id="profitFactorChart"></div>
                                <div class="absolute inset-0 flex items-center justify-center flex-col">
                                    <span class="text-2xl font-semibold text-white"><?= $userData['win_rate'] ?>%</span>
                                </div>
                            </div>
                            <div class="flex flex-col space-y-4 pr-2">
                                <div>
                                    <div class="text-xs text-app-text-secondary mb-1">Profitable trades</div>
                                    <div class="text-lg font-medium text-app-green">
                                        <?= $userData['profitable_trades'] ?>
                                        <span class="text-xs font-light text-app-text-secondary">trades</span>
                                    </div>
                                </div>
                                <div>
                                    <div class="text-xs text-app-text-secondary mb-1">Loss trades</div>
                                    <div class="text-lg font-medium text-app-red"><?= $userData['loss_trades'] ?> <span
                                            class="text-xs font-light text-app-text-secondary">trades</span></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Carte du taux de réussite -->
                    <div class="card p-6 flex-1 animate-fade-in delay-300">
                        <div class="flex items-center justify-between mb-4">
                            <h2 class="text-base font-medium text-white">Win Rate</h2>
                            <div
                                class="w-8 h-8 rounded-full bg-app-accent-secondary/10 flex items-center justify-center">
                                <i class="fas fa-trophy text-app-accent-secondary text-sm"></i>
                            </div>
                        </div>
                        <div class="flex items-center justify-between">
                            <div class="relative h-28 w-28">
                                <div id="winRateChart"></div>
                                <div class="absolute inset-0 flex items-center justify-center flex-col">
                                    <span class="text-2xl font-semibold text-white"><?= $userData['win_rate'] ?>%</span>
                                    <span class="text-xs text-app-text-secondary mt-1">last 30d</span>
                                </div>
                            </div>
                            <div class="pr-2">
                                <div class="flex items-end space-x-4">
                                    <div class="flex flex-col items-center">
                                        <div class="h-24 w-3 bg-app-bg rounded-full overflow-hidden">
                                            <div
                                                class="h-[<?= $userData['win_rate'] ?>%] w-full bg-gradient-to-t from-app-accent to-app-accent-secondary rounded-full">
                                            </div>
                                        </div>
                                        <span class="text-xs text-app-text-secondary mt-2">You</span>
                                    </div>
                                    <div class="flex flex-col items-center">
                                        <div class="h-24 w-3 bg-app-bg rounded-full overflow-hidden">
                                            <div class="h-[60%] w-full bg-app-text-secondary/30 rounded-full"></div>
                                        </div>
                                        <span class="text-xs text-app-text-secondary mt-2">Avg</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Section des transactions récentes -->
            <div class="relative animate-fade-in delay-100">
                <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h2 class="text-xl font-medium text-white">Recent Trades</h2>
                        <p class="text-app-text-secondary text-sm font-light mt-0.5">Your latest trading activities</p>
                    </div>
                    <a href="/users/trades"
                        class="mt-3 sm:mt-0 text-app-accent text-sm font-medium hover:text-app-accent-secondary flex items-center group transition-all duration-300">
                        View all trades
                        <svg class="w-4 h-4 ml-1 transform transition-transform duration-300 group-hover:translate-x-1"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                        </svg>
                    </a>
                </div>

                <div class="card overflow-hidden shadow-card">
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="border-b border-app-border">
                                    <th
                                        class="text-xs text-app-text-secondary uppercase tracking-wider py-4 px-6 text-left font-medium">
                                        Pair</th>
                                    <th
                                        class="text-xs text-app-text-secondary uppercase tracking-wider py-4 px-6 text-left font-medium">
                                        Direction</th>
                                    <th
                                        class="text-xs text-app-text-secondary uppercase tracking-wider py-4 px-6 text-left font-medium">
                                        Date</th>
                                    <th
                                        class="text-xs text-app-text-secondary uppercase tracking-wider py-4 px-6 text-right font-medium">
                                        Result</th>

                                </tr>
                            </thead>
                            <tbody class="divide-y divide-app-border">
                                <?php if (isset($trades) && count($trades) > 0): ?>
                                    <?php foreach ($trades as $index => $trade): ?>
                                        <tr class="hover:bg-app-card-hover transition-colors">
                                            <td class="flex flex-row py-5 px-6">
                                                <div class="h-10 w-10 rounded-full overflow-hidden mr-3">
                                                    <img src="<?= $trade['icon'] ?>" alt="<?= $trade['name'] ?> icon"
                                                        class="w-full h-full object-cover">
                                                </div>
                                                <div class="flex flex-col">
                                                    <span class="font-medium"><?= $trade['name'] ?></span>
                                                    <span class="text-xs text-app-text-secondary"><?= $trade['pair'] ?></span>
                                                </div>
                                            </td>
                                            <td class="py-5 px-6">
                                                <?php if ($trade['direction'] === 'long'): ?>
                                                    <span
                                                        class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-app-green/10 text-app-green border border-app-green/20">
                                                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor"
                                                            viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                                d="M5 10l7-7m0 0l7 7m-7-7v18"></path>
                                                        </svg>
                                                        Buy
                                                    </span>
                                                <?php else: ?>
                                                    <span
                                                        class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-app-red/10 text-app-red border border-app-red/20">
                                                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor"
                                                            viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                                d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
                                                        </svg>
                                                        Sell
                                                    </span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="py-5 px-6"><?= $trade['date'] ?></td>
                                            <td class="py-5 px-6 text-right">
                                                <span
                                                    class="<?= $trade['result'] > 0 ? 'text-app-green' : 'text-app-red' ?> font-medium">€<?= number_format($trade['result'], 2) ?></span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" class="py-12 text-center text-app-text-secondary">
                                            <div
                                                class="inline-flex items-center justify-center h-16 w-16 rounded-full bg-app-card-hover mb-4">
                                                <i class="fas fa-chart-line text-app-text-secondary/30 text-2xl"></i>
                                            </div>
                                            <h3 class="text-lg font-medium text-white">No trades yet</h3>
                                            <p class="text-app-text-secondary mt-2 max-w-sm mx-auto">Start trading to see
                                                your activity history displayed here.</p>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Grille des indicateurs de performance -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Carte des meilleurs traders -->
                <div class="card overflow-hidden animate-fade-in delay-200 shadow-card">
                    <div class="px-6 pt-6 pb-4 border-b border-app-border">
                        <h2 class="text-lg font-medium text-white flex items-center">
                            <div class="w-8 h-8 rounded-full bg-app-accent/10 flex items-center justify-center mr-3">
                                <i class="fas fa-users text-app-accent text-sm"></i>
                            </div>
                            Top Traders
                        </h2>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="border-b border-app-border">
                                    <th
                                        class="py-4 px-6 text-left text-xs font-medium text-app-text-secondary uppercase tracking-wider">
                                        Trader</th>
                                    <th
                                        class="py-4 px-6 text-left text-xs font-medium text-app-text-secondary uppercase tracking-wider">
                                        Trades</th>
                                    <th
                                        class="py-4 px-6 text-left text-xs font-medium text-app-text-secondary uppercase tracking-wider">
                                        Last Trade</th>
                                    <th
                                        class="py-4 px-6 text-right text-xs font-medium text-app-text-secondary uppercase tracking-wider">
                                        ROI</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (isset($traders) && count($traders) > 0): ?>
                                    <?php foreach ($traders as $trader): ?>
                                        <tr class="transition-all hover:bg-app-card-hover">
                                            <td class="py-5 px-6">
                                                <div class="flex items-center space-x-3">
                                                    <div class="relative">
                                                        <div
                                                            class="w-10 h-10 rounded-full flex items-center justify-center ring-1 ring-app-bg">
                                                            <img src="<?= $trader['avatar'] ?>" alt="">
                                                        </div>
                                                        <?php if ($trader['online']): ?>
                                                            <div
                                                                class="absolute -bottom-1 -right-1 w-3.5 h-3.5 rounded-full bg-app-green border-2 border-app-bg animate-pulse-green">
                                                            </div>
                                                        <?php endif; ?>
                                                    </div>
                                                    <div>
                                                        <div class="font-medium"><?= $trader['username'] ?></div>
                                                        <div class="text-xs text-app-text-secondary">Joined
                                                            <?= $trader['joined'] ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="py-5 px-6 text-app-text"><?= $trader['trades'] ?></td>
                                            <td class="py-5 px-6 text-app-text-secondary"><?= $trader['last_trade'] ?></td>
                                            <td class="py-5 px-6 text-right">
                                                <div
                                                    class="inline-flex items-center space-x-1 font-medium <?= $trader['roi'] >= 0 ? 'text-app-green' : 'text-red-500' ?>">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                            d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                                                    </svg>
                                                    <span><?= $trader['roi'] ?>%</span>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="4" class="py-10 text-center text-app-text-secondary">
                                            <i class="fas fa-users text-2xl mb-2 block text-app-text-secondary/30"></i>
                                            No trader data available
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Carte des actifs les plus performants -->
                <div class="card overflow-hidden animate-fade-in delay-300 shadow-card">
                    <div class="px-6 pt-6 pb-4 border-b border-app-border">
                        <h2 class="text-lg font-medium text-white flex items-center">
                            <div
                                class="w-8 h-8 rounded-full bg-app-accent-secondary/10 flex items-center justify-center mr-3">
                                <i class="fas fa-coins text-app-accent-secondary text-sm"></i>
                            </div>
                            Top Performing Assets
                        </h2>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="border-b border-app-border">
                                    <th
                                        class="py-4 px-6 text-left text-xs font-medium text-app-text-secondary uppercase tracking-wider">
                                        Asset</th>
                                    <th
                                        class="py-4 px-6 text-left text-xs font-medium text-app-text-secondary uppercase tracking-wider">
                                        Position</th>
                                    <th
                                        class="py-4 px-6 text-left text-xs font-medium text-app-text-secondary uppercase tracking-wider">
                                        Price</th>
                                    <th
                                        class="py-4 px-6 text-right text-xs font-medium text-app-text-secondary uppercase tracking-wider">
                                        ROI</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (isset($assets) && count($assets) > 0): ?>
                                    <?php foreach ($assets as $asset): ?>
                                        <tr class="transition-all hover:bg-app-card-hover">
                                            <td class="py-5 px-6">
                                                <div class="flex items-center space-x-3">
                                                    <div class="w-10 h-10 rounded-full flex items-center justify-center">
                                                        <img src="<?= $asset['icon'] ?>" alt="">
                                                    </div>
                                                    <div>
                                                        <div class="font-medium"><?= $asset['name'] ?></div>
                                                        <div class="text-xs text-app-text-secondary"><?= $asset['symbol'] ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="py-5 px-6">
                                                <span
                                                    class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-<?= $asset['position'] === 'long' ? 'app-green' : 'app-red' ?>-900/20 text-<?= $asset['position'] === 'long' ? 'app-green' : 'app-red' ?> border border-<?= $asset['position'] === 'long' ? 'app-green' : 'app-red' ?>-500/10">
                                                    <?= ucfirst($asset['position']) ?>
                                                </span>
                                            </td>
                                            <td class="py-5 px-6 text-app-text">€<?= number_format($asset['price']) ?></td>
                                            <td class="py-5 px-6 text-right">
                                                <div class="inline-flex items-center space-x-1 text-app-green font-medium">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                            d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                                                    </svg>
                                                    <span><?= $asset['roi'] ?>%</span>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="4" class="py-10 text-center text-app-text-secondary">
                                            <i class="fas fa-coins text-2xl mb-2 block text-app-text-secondary/30"></i>
                                            No asset data available
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include __DIR__ . '/../footer.php'; ?>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Graphique du solde avec ApexCharts
            if (document.getElementById('balanceChart')) {
                const balanceChartOptions = {
                    series: [{
                        name: 'Portfolio',
                        data: [
                            <?php
                            // Utiliser les données réelles de l'historique du portefeuille si disponibles
                            if (isset($portfolioHistory) && count($portfolioHistory) > 0) {
                                $values = array_map(function ($item) {
                                    return $item['value'];
                                }, $portfolioHistory);
                                echo implode(', ', $values);
                            } else {
                                // Données de repli si aucun historique n'est disponible
                                echo "1000, 1200, 900, 1500, 1300, 1700, 1600";
                            }
                            ?>
                        ]
                    }],
                    chart: {
                        height: 350,
                        type: 'area',
                        fontFamily: '"Plus Jakarta Sans", sans-serif',
                        toolbar: {
                            show: false
                        },
                        zoom: {
                            enabled: false
                        },
                        animations: {
                            enabled: true,
                            easing: 'easeinout',
                            speed: 800,
                            animateGradually: {
                                enabled: true,
                                delay: 150
                            },
                            dynamicAnimation: {
                                enabled: true,
                                speed: 350
                            }
                        },
                        background: 'transparent',
                        dropShadow: {
                            enabled: true,
                            top: 3,
                            left: 0,
                            blur: 4,
                            opacity: 0.1
                        }
                    },
                    colors: ['#6D28D9', '#64748B'],
                    fill: {
                        type: 'gradient',
                        gradient: {
                            shadeIntensity: 1,
                            opacityFrom: 0.4,
                            opacityTo: 0.1,
                            stops: [0, 90, 100]
                        }
                    },
                    dataLabels: {
                        enabled: false
                    },
                    stroke: {
                        curve: 'smooth',
                        width: 2
                    },
                    grid: {
                        borderColor: 'rgba(255, 255, 255, 0.04)',
                        strokeDashArray: 4,
                        xaxis: {
                            lines: {
                                show: true
                            }
                        },
                        yaxis: {
                            lines: {
                                show: true
                            }
                        }
                    },
                    xaxis: {
                        categories: [
                            <?php
                            // Utiliser les dates réelles de l'historique du portefeuille si disponibles
                            if (isset($portfolioHistory) && count($portfolioHistory) > 0) {
                                $dates = array_map(function ($item) {
                                    return "'" . date('d M', strtotime($item['date'])) . "'";
                                }, $portfolioHistory);
                                echo implode(', ', $dates);
                            } else {
                                // Dates de repli si aucun historique n'est disponible
                                echo "'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'";
                            }
                            ?>
                        ],
                        labels: {
                            style: {
                                colors: 'rgba(255, 255, 255, 0.50)',
                                fontFamily: '"Plus Jakarta Sans", sans-serif',
                                fontWeight: 400
                            }
                        },
                        axisBorder: {
                            show: false
                        },
                        axisTicks: {
                            show: false
                        }
                    },
                    yaxis: {
                        labels: {
                            style: {
                                colors: 'rgba(255, 255, 255, 0.50)',
                                fontFamily: '"Plus Jakarta Sans", sans-serif',
                                fontWeight: 400
                            },
                            formatter: function (value) {
                                return '€' + value;
                            }
                        }
                    },
                    tooltip: {
                        theme: 'dark',
                        x: {
                            show: false
                        },
                        y: {
                            formatter: function (value) {
                                return '€' + value;
                            }
                        },
                        marker: {
                            show: false
                        },
                        style: {
                            fontSize: '12px',
                            fontFamily: '"Plus Jakarta Sans", sans-serif'
                        }
                    },
                    legend: {
                        position: 'top',
                        horizontalAlign: 'right',
                        labels: {
                            colors: 'rgba(255, 255, 255, 0.85)'
                        },
                        fontFamily: '"Plus Jakarta Sans", sans-serif',
                        fontSize: '13px'
                    },
                    responsive: [{
                        breakpoint: 640,
                        options: {
                            chart: {
                                height: 300
                            },
                            legend: {
                                position: 'bottom',
                                horizontalAlign: 'center'
                            }
                        }
                    }]
                };

                const balanceChart = new ApexCharts(document.getElementById('balanceChart'), balanceChartOptions);
                balanceChart.render();
            }

            // Graphique du facteur de profit
            if (document.getElementById('profitFactorChart')) {
                const profitFactorOptions = {
                    series: [<?= $userData['profitable_trades'] ?>, <?= $userData['loss_trades'] ?>],
                    chart: {
                        type: 'donut',
                        height: 140,
                        fontFamily: '"Plus Jakarta Sans", sans-serif',
                        animations: {
                            enabled: true,
                            easing: 'easeinout',
                            speed: 800,
                            animateGradually: {
                                enabled: true,
                                delay: 150
                            },
                            dynamicAnimation: {
                                enabled: true,
                                speed: 350
                            }
                        },
                        dropShadow: {
                            enabled: true,
                            top: 0,
                            left: 0,
                            blur: 3,
                            opacity: 0.2
                        }
                    },
                    colors: ['#6D28D9', '#EF4444'],
                    labels: ['Profitable', 'Loss'],
                    dataLabels: {
                        enabled: false
                    },
                    legend: {
                        show: false
                    },
                    stroke: {
                        width: 0
                    },
                    plotOptions: {
                        pie: {
                            donut: {
                                size: '80%',
                                labels: {
                                    show: false
                                }
                            }
                        }
                    },
                    tooltip: {
                        theme: 'dark',
                        y: {
                            formatter: function (value) {
                                return value + ' trades';
                            }
                        },
                        style: {
                            fontSize: '12px',
                            fontFamily: '"Plus Jakarta Sans", sans-serif'
                        }
                    },
                    responsive: [{
                        breakpoint: 480,
                        options: {
                            chart: {
                                height: 120
                            }
                        }
                    }]
                };

                const profitFactorChart = new ApexCharts(document.getElementById('profitFactorChart'), profitFactorOptions);
                profitFactorChart.render();
            }

            // Graphique du taux de réussite
            if (document.getElementById('winRateChart')) {
                const winRateOptions = {
                    series: [<?= $userData['win_rate'] ?>, 100 - <?= $userData['win_rate'] ?>],
                    chart: {
                        type: 'donut',
                        height: 140,
                        fontFamily: '"Plus Jakarta Sans", sans-serif',
                        animations: {
                            enabled: true,
                            easing: 'easeinout',
                            speed: 800,
                            animateGradually: {
                                enabled: true,
                                delay: 150
                            },
                            dynamicAnimation: {
                                enabled: true,
                                speed: 350
                            }
                        },
                        dropShadow: {
                            enabled: true,
                            top: 0,
                            left: 0,
                            blur: 3,
                            opacity: 0.2
                        }
                    },
                    colors: ['#8B5CF6', '#EF4444'],
                    labels: ['Wins', 'Losses'],
                    dataLabels: {
                        enabled: false
                    },
                    legend: {
                        show: false
                    },
                    stroke: {
                        width: 0
                    },
                    plotOptions: {
                        pie: {
                            donut: {
                                size: '80%',
                                labels: {
                                    show: false
                                }
                            }
                        }
                    },
                    tooltip: {
                        theme: 'dark',
                        y: {
                            formatter: function (value) {
                                return value + '%';
                            }
                        },
                        style: {
                            fontSize: '12px',
                            fontFamily: '"Plus Jakarta Sans", sans-serif'
                        }
                    },
                    responsive: [{
                        breakpoint: 480,
                        options: {
                            chart: {
                                height: 120
                            }
                        }
                    }]
                };

                const winRateChart = new ApexCharts(document.getElementById('winRateChart'), winRateOptions);
                winRateChart.render();
            }

            // Ajouter une animation aux éléments lorsqu'ils apparaissent dans la vue
            const animateOnScroll = () => {
                const elements = document.querySelectorAll('.animate-fade-in');
                elements.forEach(element => {
                    const elementTop = element.getBoundingClientRect().top;
                    const elementVisible = 150;
                    if (elementTop < window.innerHeight - elementVisible) {
                        element.style.opacity = '1';
                    }
                });
            };

            window.addEventListener('scroll', animateOnScroll);
            animateOnScroll();
        });
    </script>
</body>

</html>