<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CryptoPredict · My Trades</title>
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

        .glow-accent {
            box-shadow: 0 0 15px rgba(109, 40, 217, 0.3);
        }

        .glow-green {
            box-shadow: 0 0 15px rgba(16, 185, 129, 0.3);
        }

        .glow-red {
            box-shadow: 0 0 15px rgba(239, 68, 68, 0.3);
        }

        /* Modal styles */
        .modal-backdrop {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.7);
            backdrop-filter: blur(4px);
            z-index: 50;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.3s ease, visibility 0.3s ease;
        }

        .modal-backdrop.active {
            opacity: 1;
            visibility: visible;
        }

        .modal-content {
            transform: translateY(20px);
            transition: transform 0.3s ease;
        }

        .modal-backdrop.active .modal-content {
            transform: translateY(0);
        }

        .custom-select-wrapper {
            position: relative;
        }

        .custom-select {
            position: relative;
            display: flex;
            align-items: center;
            width: 100%;
            padding: 0.625rem 1rem;
            background-color: #0A0A0A;
            border: 1px solid rgba(255, 255, 255, 0.04);
            border-radius: 0.5rem;
            cursor: pointer;
            transition: all 0.2s;
        }

        .custom-select:hover {
            background-color: #12121A;
            border-color: rgba(255, 255, 255, 0.08);
        }

        .custom-select-options {
            position: absolute;
            top: calc(100% + 0.5rem);
            left: 0;
            width: 100%;
            max-height: 15rem;
            overflow-y: auto;
            background-color: #0A0A0A;
            border: 1px solid rgba(255, 255, 255, 0.04);
            border-radius: 0.5rem;
            z-index: 10;
            display: none;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.35);
        }

        .custom-select-options.active {
            display: block;
        }

        .custom-select-option {
            display: flex;
            align-items: center;
            padding: 0.75rem 1rem;
            cursor: pointer;
            transition: background-color 0.2s;
        }

        .custom-select-option:hover {
            background-color: #12121A;
        }

        .custom-select-option.selected {
            background-color: rgba(109, 40, 217, 0.1);
        }

        .crypto-icon {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            margin-right: 0.75rem;
            object-fit: cover;
        }

        .crypto-icon-placeholder {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            margin-right: 0.75rem;
            background: linear-gradient(to right, #6D28D9, #8B5CF6);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.625rem;
            font-weight: bold;
            color: white;
        }

        .tooltip {
            position: relative;
        }
        .tooltip .tooltip-text {
            visibility: hidden;
            width: 200px;
            background-color: #12121A;
            color: #fff;
            text-align: center;
            border-radius: 6px;
            padding: 8px;
            position: absolute;
            z-index: 1;
            bottom: 125%;
            left: 50%;
            margin-left: -100px;
            opacity: 0;
            transition: opacity 0.3s;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.35);
            border: 1px solid rgba(255,255,255,0.08);
            font-size: 0.75rem;
        }
        .tooltip .tooltip-text::after {
            content: "";
            position: absolute;
            top: 100%;
            left: 50%;
            margin-left: -5px;
            border-width: 5px;
            border-style: solid;
            border-color: #12121A transparent transparent transparent;
        }
        .tooltip:hover .tooltip-text {
            visibility: visible;
            opacity: 1;
        }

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

            <!-- Trades Header -->
            <div class="flex flex-col md:flex-row md:items-end md:justify-between mb-8 md:mb-10 animate-fade-in">
                <div class="space-y-2 mb-6 md:mb-0">
                    <h1 class="text-4xl md:text-5xl font-bold tracking-tight gradient-text">My Trades</h1>
                    <p class="text-app-text-secondary text-base font-light">Manage and track all your trading activities</p>
                </div>
                <div class="flex space-x-4">
                    <button id="refreshPricesBtn" class="bg-app-card hover:bg-app-card-hover text-white px-5 py-2.5 rounded-lg font-medium flex items-center transition-all duration-300 border border-app-border">
                        <i class="fas fa-sync-alt mr-2"></i>
                        Refresh Prices
                    </button>
                    <button id="addTradeBtn" class="bg-app-accent hover:bg-app-accent-hover text-white px-5 py-2.5 rounded-lg font-medium flex items-center transition-all duration-300 shadow-glow">
                        <i class="fas fa-plus mr-2"></i>
                        Add Trade
                    </button>
                </div>
            </div>

            <!-- Trades Stats -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6">
                <div class="card p-5 animate-fade-in delay-100">
                    <div class="flex items-center justify-between mb-3">
                        <div class="text-xs text-app-text-secondary uppercase tracking-wider font-medium">Total Trades</div>
                        <div class="w-8 h-8 rounded-full bg-app-accent/10 flex items-center justify-center">
                            <i class="fas fa-exchange-alt text-app-accent text-sm"></i>
                        </div>
                    </div>
                    <div class="text-xl md:text-2xl font-semibold"><?= count($trades) ?></div>
                    <div class="text-xs text-app-text-secondary mt-2">All time</div>
                </div>

                <div class="card p-5 animate-fade-in delay-200">
                    <div class="flex items-center justify-between mb-3">
                        <div class="text-xs text-app-text-secondary uppercase tracking-wider font-medium">Buy Trades</div>
                        <div class="w-8 h-8 rounded-full bg-app-green/10 flex items-center justify-center">
                            <i class="fas fa-arrow-up text-app-green text-sm"></i>
                        </div>
                    </div>
                    <div class="text-xl md:text-2xl font-semibold">
                        <?php
                        $buyTrades = array_filter($trades, function ($trade) {
                            return $trade['type'] === 'buy';
                        });
                        echo count($buyTrades);
                        ?>
                    </div>
                    <div class="text-xs text-app-green mt-2 flex items-center">
                        <i class="fas fa-caret-up mr-1"></i> 
                        <?= count($trades) > 0 ? round(count($buyTrades) / count($trades) * 100) : 0 ?>%
                    </div>
                </div>

                <div class="card p-5 animate-fade-in delay-300">
                    <div class="flex items-center justify-between mb-3">
                        <div class="text-xs text-app-text-secondary uppercase tracking-wider font-medium">Sell Trades</div>
                        <div class="w-8 h-8 rounded-full bg-app-red/10 flex items-center justify-center">
                            <i class="fas fa-arrow-down text-app-red text-sm"></i>
                        </div>
                    </div>
                    <div class="text-xl md:text-2xl font-semibold">
                        <?php
                        $sellTrades = array_filter($trades, function ($trade) {
                            return $trade['type'] === 'sell';
                        });
                        echo count($sellTrades);
                        ?>
                    </div>
                    <div class="text-xs text-app-red mt-2 flex items-center">
                        <i class="fas fa-caret-down mr-1"></i> 
                        <?= count($trades) > 0 ? round(count($sellTrades) / count($trades) * 100) : 0 ?>%
                    </div>
                </div>

                <div class="card p-5 animate-fade-in delay-400">
                    <div class="flex items-center justify-between mb-3">
                        <div class="text-xs text-app-text-secondary uppercase tracking-wider font-medium">Total Value</div>
                        <div class="w-8 h-8 rounded-full bg-app-blue/10 flex items-center justify-center">
                            <i class="fas fa-dollar-sign text-app-blue text-sm"></i>
                        </div>
                    </div>
                    <div class="text-xl md:text-2xl font-semibold">
                        <?php
                        $totalValue = array_reduce($trades, function ($carry, $trade) {
                            return $carry + ($trade['amount'] * $trade['price']);
                        }, 0);
                        echo '$' . number_format($totalValue, 2);
                        ?>
                    </div>
                    <div class="text-xs text-app-text-secondary mt-2">All trades</div>
                </div>
            </div>

            <!-- Trades Table -->
            <div class="relative animate-fade-in delay-100">
                <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h2 class="text-xl font-medium text-white">Trade History</h2>
                        <p class="text-app-text-secondary text-sm font-light mt-0.5">All your trading activities</p>
                    </div>
                    <div class="mt-4 sm:mt-0 flex items-center space-x-2">
                        <div class="relative">
                            <input type="text" id="searchTrades" placeholder="Search trades..." class="bg-app-card border border-app-border rounded-lg px-4 py-2 text-sm text-app-text w-full sm:w-64 focus:outline-none focus:ring-2 focus:ring-app-accent/50">
                            <i class="fas fa-search absolute right-3 top-1/2 transform -translate-y-1/2 text-app-text-secondary"></i>
                        </div>
                        <select id="filterTrades" class="bg-app-card border border-app-border rounded-lg px-4 py-2 text-sm text-app-text focus:outline-none focus:ring-2 focus:ring-app-accent/50">
                            <option value="all">All Types</option>
                            <option value="buy">Buy Only</option>
                            <option value="sell">Sell Only</option>
                        </select>
                    </div>
                </div>

                <div class="card overflow-hidden shadow-card">
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="border-b border-app-border">
                                    <th class="text-xs text-app-text-secondary uppercase tracking-wider py-4 px-6 text-left font-medium">Crypto</th>
                                    <th class="text-xs text-app-text-secondary uppercase tracking-wider py-4 px-6 text-left font-medium">Type</th>
                                    <th class="text-xs text-app-text-secondary uppercase tracking-wider py-4 px-6 text-left font-medium">Amount</th>
                                    <th class="text-xs text-app-text-secondary uppercase tracking-wider py-4 px-6 text-left font-medium">Price</th>
                                    <th class="text-xs text-app-text-secondary uppercase tracking-wider py-4 px-6 text-left font-medium">Total</th>
                                    <th class="text-xs text-app-text-secondary uppercase tracking-wider py-4 px-6 text-left font-medium">Current Price</th>
                                    <th class="text-xs text-app-text-secondary uppercase tracking-wider py-4 px-6 text-left font-medium">Date</th>
                                    <th class="text-xs text-app-text-secondary uppercase tracking-wider py-4 px-6 text-right font-medium">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-app-border">
                                <?php if (isset($trades) && count($trades) > 0): ?>
                                        <?php foreach ($trades as $trade): ?>
                                                <?php
                                                // Extraire le symbole de mapped_instrument "BTC-USDT" -> "BTC" 
                                                $symbol = explode('-', $trade['mapped_instrument'])[0];
                                                ?>
                                                <tr class="hover:bg-app-card-hover transition-colors trade-row" 
                                                    data-type="<?= $trade['type'] ?>"
                                                    data-symbol="<?= $symbol ?>">
                                                    <td class="py-5 px-6">
                                                        <div class="flex items-center">
                                                            <?php if (!empty($trade['image_url'])): ?>
                                                                    <img src="<?= $trade['image_url'] ?>" alt="<?= $symbol ?>" class="h-10 w-10 rounded-full mr-3">
                                                            <?php else: ?>
                                                                    <div class="h-10 w-10 rounded-full bg-gradient-to-br from-app-accent to-app-accent-secondary flex items-center justify-center mr-3 glow-accent">
                                                                        <span class="font-bold text-white"><?= substr($symbol, 0, 2) ?></span>
                                                                    </div>
                                                            <?php endif; ?>
                                                            <div class="flex flex-col">
                                                                <span class="font-medium"><?= $symbol ?></span>
                                                                <span class="text-xs text-app-text-secondary"><?= $trade['mapped_instrument'] ?></span>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="py-5 px-6">
                                                        <?php if ($trade['type'] === 'buy'): ?>
                                                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-app-green/10 text-app-green border border-app-green/20">
                                                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path>
                                                                    </svg>
                                                                    Buy
                                                                </span>
                                                        <?php else: ?>
                                                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-app-red/10 text-app-red border border-app-red/20">
                                                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
                                                                    </svg>
                                                                    Sell
                                                                </span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td class="py-5 px-6">
                                                        <span class="font-mono"><?= number_format($trade['amount'], 8) ?></span>
                                                        <span class="text-xs text-app-text-secondary ml-1"><?= $symbol ?></span>
                                                    </td>
                                                    <td class="py-5 px-6">
                                                        <span class="font-mono">$<?= number_format($trade['price'], 2) ?></span>
                                                    </td>
                                                    <td class="py-5 px-6">
                                                        <span class="font-mono">$<?= number_format($trade['amount'] * $trade['price'], 2) ?></span>
                                                    </td>
                                                    <td class="py-5 px-6">
                                                        <div class="current-price" data-symbol="<?= $symbol ?>">
                                                            <div class="shimmer h-6 w-16 rounded"></div>
                                                        </div>
                                                    </td>
                                                    <td class="py-5 px-6"><?= date('M d, Y H:i', strtotime($trade['created_at'])) ?></td>
                                                    <td class="py-5 px-6 text-right">
                                                        <div class="flex items-center justify-end space-x-3">
                                                            <a href="/users/trades/edit/<?= $trade['id'] ?>" class="text-app-text-secondary hover:text-app-accent transition-colors duration-300" title="Edit trade">
                                                                <i class="fas fa-edit"></i>
                                                            </a>
                                                            <button class="text-app-text-secondary hover:text-app-accent transition-colors duration-300 view-trade-btn" 
                                                                    data-id="<?= $trade['id'] ?>"
                                                                    data-crypto="<?= $symbol ?>"
                                                                    data-symbol="<?= $trade['mapped_instrument'] ?>"
                                                                    data-type="<?= $trade['type'] ?>"
                                                                    data-amount="<?= $trade['amount'] ?>"
                                                                    data-price="<?= $trade['price'] ?>"
                                                                    data-date="<?= date('M d, Y H:i', strtotime($trade['created_at'])) ?>"
                                                                    data-image="<?= $trade['image_url'] ?>"
                                                                    title="View details">
                                                                <i class="fas fa-eye"></i>
                                                            </button>
                                                            <button class="text-app-text-secondary hover:text-app-red transition-colors duration-300 delete-trade-btn" 
                                                                    data-id="<?= $trade['id'] ?>"
                                                                    title="Delete trade">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </div>
                                                    </td>
                                                </tr>
                                        <?php endforeach; ?>
                                <?php else: ?>
                                        <tr id="no-trades-row">
                                            <td colspan="8" class="py-12 text-center text-app-text-secondary">
                                                <div class="inline-flex items-center justify-center h-16 w-16 rounded-full bg-app-card-hover mb-4">
                                                    <i class="fas fa-chart-line text-app-text-secondary/30 text-2xl"></i>
                                                </div>
                                                <h3 class="text-lg font-medium text-white">No trades yet</h3>
                                                <p class="text-app-text-secondary mt-2 max-w-sm mx-auto">Start trading to see your activity history displayed here.</p>
                                                <button id="emptyAddTradeBtn" class="mt-4 bg-app-accent hover:bg-app-accent-hover text-white px-5 py-2.5 rounded-lg font-medium inline-flex items-center transition-all duration-300">
                                                    <i class="fas fa-plus mr-2"></i>
                                                    Add Your First Trade
                                                </button>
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

    <!-- Nouveau Trade Modal -->
    <div id="addTradeModal" class="modal-backdrop">
        <div class="modal-content card w-full max-w-md p-6">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-xl font-semibold text-white">Add New Trade</h3>
                <button id="closeAddTradeModal" class="text-app-text-secondary hover:text-white transition-colors">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form action="/users/trades/add" method="POST">
                <div class="space-y-4">
                    <div>
                        <label for="crypto_select" class="block text-sm font-medium text-app-text-secondary mb-1">Cryptocurrency</label>
                        <div class="custom-select-wrapper">
                            <div id="crypto_select" class="custom-select">
                                <div id="selected_crypto" class="flex items-center">
                                    <div class="crypto-icon-placeholder">
                                        <span>?</span>
                                    </div>
                                    <span>Select a cryptocurrency</span>
                                </div>
                                <input type="hidden" id="crypto_id" name="crypto_id" required>
                                <input type="hidden" id="crypto_symbol" value="">
                                <div class="ml-auto">
                                    <i class="fas fa-chevron-down text-app-text-secondary"></i>
                                </div>
                            </div>
                            <div id="crypto_options" class="custom-select-options">
                                <?php foreach ($cryptos as $crypto): ?>
                                        <?php
                                        $cryptoSymbol = explode('-', $crypto['mapped_instrument'])[0];
                                        ?>
                                        <div class="custom-select-option" 
                                             data-value="<?= $crypto['id'] ?>" 
                                             data-symbol="<?= $cryptoSymbol ?>" 
                                             data-mapped-instrument="<?= $crypto['mapped_instrument'] ?>"
                                             data-image="<?= $crypto['image_url'] ?>">
                                            <?php if (!empty($crypto['image_url'])): ?>
                                                    <img src="<?= $crypto['image_url'] ?>" alt="<?= $cryptoSymbol ?>" class="crypto-icon">
                                            <?php else: ?>
                                                    <div class="crypto-icon-placeholder">
                                                        <span><?= substr($cryptoSymbol, 0, 2) ?></span>
                                                    </div>
                                            <?php endif; ?>
                                            <div class="flex flex-col">
                                                <span class="font-medium"><?= $cryptoSymbol ?></span>
                                                <span class="text-xs text-app-text-secondary"><?= $crypto['mapped_instrument'] ?></span>
                                            </div>
                                        </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                    <div>
                        <label for="type" class="block text-sm font-medium text-app-text-secondary mb-1">Trade Type</label>
                        <div class="grid grid-cols-2 gap-4">
                            <label class="flex items-center justify-center p-3 border border-app-border rounded-lg cursor-pointer hover:bg-app-card-hover transition-colors type-option">
                                <input type="radio" name="type" value="buy" class="sr-only" checked>
                                <div class="flex items-center">
                                    <div class="w-6 h-6 rounded-full bg-app-green/10 flex items-center justify-center mr-2">
                                        <i class="fas fa-arrow-up text-app-green text-xs"></i>
                                    </div>
                                    <span class="font-medium">Buy</span>
                                </div>
                            </label>
                            <label class="flex items-center justify-center p-3 border border-app-border rounded-lg cursor-pointer hover:bg-app-card-hover transition-colors type-option">
                                <input type="radio" name="type" value="sell" class="sr-only">
                                <div class="flex items-center">
                                    <div class="w-6 h-6 rounded-full bg-app-red/10 flex items-center justify-center mr-2">
                                        <i class="fas fa-arrow-down text-app-red text-xs"></i>
                                    </div>
                                    <span class="font-medium">Sell</span>
                                </div>
                            </label>
                        </div>
                    </div>
                    <div>
                        <label for="amount" class="block text-sm font-medium text-app-text-secondary mb-1">Amount</label>
                        <div class="relative">
                            <input type="number" id="amount" name="amount" step="0.00000001" min="0.00000001" required class="w-full bg-app-bg border border-app-border rounded-lg px-4 py-2.5 text-app-text focus:outline-none focus:ring-2 focus:ring-app-accent/50" placeholder="0.00000000">
                            <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-app-text-secondary">
                                <span id="cryptoSymbol"></span>
                            </div>
                        </div>
                        <p class="text-xs text-app-text-secondary mt-1">Quantity of cryptocurrency</p>
                    </div>
                    <div>
                        <label for="price" class="block text-sm font-medium text-app-text-secondary mb-1">Price per Coin</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-app-text-secondary">
                                $
                            </div>
                            <input type="number" id="price" name="price" step="0.00000001" min="0.00000001" required class="w-full bg-app-bg border border-app-border rounded-lg pl-8 pr-16 py-2.5 text-app-text focus:outline-none focus:ring-2 focus:ring-app-accent/50" placeholder="0.00">
                            <button type="button" id="fetchPriceBtn" class="absolute inset-y-0 right-0 px-3 flex items-center text-app-accent hover:text-app-accent-hover transition-colors tooltip">
                                <i class="fas fa-sync-alt"></i>
                                <span class="tooltip-text">Fetch current market price</span>
                            </button>
                        </div>
                        <p class="text-xs text-app-text-secondary mt-1">Price in USD/USDT</p>
                    </div>
                    <div class="pt-2">
                        <div class="flex justify-between text-sm text-app-text-secondary mb-1">
                            <span>Total</span>
                            <span id="totalAmount">$0.00</span>
                        </div>
                        <p class="text-xs text-app-text-secondary">
                            <span id="amount_display">0</span> <span id="symbol_display"></span> × 
                            $<span id="price_display">0</span> per coin
                        </p>
                    </div>
                </div>
                <div class="mt-6 flex justify-end space-x-3">
                    <button type="button" id="cancelAddTrade" class="px-4 py-2 border border-app-border rounded-lg text-app-text-secondary hover:text-white transition-colors">
                        Cancel
                    </button>
                    <button type="submit" class="px-4 py-2 bg-app-accent hover:bg-app-accent-hover text-white rounded-lg transition-colors">
                        Add Trade
                    </button>
                </div>
            </form>
        </div>
    </div>
    <!-- Modal d'affichage de trade -->
    <div id="viewTradeModal" class="modal-backdrop">
        <div class="modal-content card w-full max-w-md p-6">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-xl font-semibold text-white">Trade Details</h3>
                <button id="closeViewTradeModal" class="text-app-text-secondary hover:text-white transition-colors">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="space-y-6">
                <div class="flex items-center justify-center">
                    <div id="viewTradeCryptoImage" class="h-20 w-20 rounded-full bg-gradient-to-br from-app-accent to-app-accent-secondary flex items-center justify-center glow-accent">
                        <span id="viewTradeCryptoSymbol" class="font-bold text-white text-xl"></span>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div class="card p-4">
                        <div class="text-xs text-app-text-secondary uppercase tracking-wider font-medium mb-1">Type</div>
                        <div id="viewTradeType" class="text-lg font-semibold"></div>
                    </div>
                    <div class="card p-4">
                        <div class="text-xs text-app-text-secondary uppercase tracking-wider font-medium mb-1">Date</div>
                        <div id="viewTradeDate" class="text-lg font-semibold"></div>
                    </div>
                    <div class="card p-4">
                        <div class="text-xs text-app-text-secondary uppercase tracking-wider font-medium mb-1">Amount</div>
                        <div id="viewTradeAmount" class="text-lg font-semibold"></div>
                    </div>
                    <div class="card p-4">
                        <div class="text-xs text-app-text-secondary uppercase tracking-wider font-medium mb-1">Price</div>
                        <div id="viewTradePrice" class="text-lg font-semibold"></div>
                    </div>
                </div>
                <div class="card p-4">
                    <div class="text-xs text-app-text-secondary uppercase tracking-wider font-medium mb-1">Total Value</div>
                    <div id="viewTradeTotal" class="text-xl font-semibold gradient-text"></div>
                </div>
                <div class="card p-4">
                    <div class="text-xs text-app-text-secondary uppercase tracking-wider font-medium mb-1">Current Value</div>
                    <div class="flex justify-between items-center">
                        <div id="viewTradeCurrentValue" class="text-xl font-semibold">--</div>
                        <div id="viewTradeProfitLoss" class="text-sm"></div>
                    </div>
                </div>
                <div class="flex justify-between space-x-3">
                    <a id="editTradeLink" href="/users/trades/edit/<?= $trade['id'] ?>" class="flex-1 px-4 py-2.5 bg-app-accent-secondary/10 text-app-accent-secondary border border-app-accent-secondary/20 rounded-lg text-center hover:bg-app-accent-secondary/20 transition-colors">
                        <i class="fas fa-edit mr-2"></i>
                        Edit
                    </a>
                    <button id="deleteTradeBtn" class="flex-1 px-4 py-2.5 bg-app-red/10 text-app-red border border-app-red/20 rounded-lg text-center hover:bg-app-red/20 transition-colors">
                        <i class="fas fa-trash mr-2"></i>
                        Delete
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de confirmation de suppression -->
    <div id="deleteConfirmModal" class="modal-backdrop">
        <div class="modal-content card w-full max-w-md p-6">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-xl font-semibold text-white">Confirm Deletion</h3>
                <button id="closeDeleteConfirmModal" class="text-app-text-secondary hover:text-white transition-colors">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="mb-6">
                <p class="text-app-text">Are you sure you want to delete this trade? This action cannot be undone.</p>
            </div>
            <div class="flex justify-end space-x-3">
                <button id="cancelDelete" class="px-4 py-2 border border-app-border rounded-lg text-app-text-secondary hover:text-white transition-colors">
                    Cancel
                </button>
                <form id="deleteTradeForm" action="/users/trades/delete/" method="POST">
                    <input type="hidden" id="deleteTradeId" name="id" value="">
                    <button type="submit" class="px-4 py-2 bg-app-red hover:bg-app-red/80 text-white rounded-lg transition-colors">
                        Delete
                    </button>
                </form>
            </div>
        </div>
    </div>

    <?php include __DIR__ . '/../footer.php'; ?>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Mise en cache des éléments DOM
            const addTradeModal = document.getElementById('addTradeModal');
            const viewTradeModal = document.getElementById('viewTradeModal');
            const deleteConfirmModal = document.getElementById('deleteConfirmModal');
            const addTradeBtn = document.getElementById('addTradeBtn');
            const emptyAddTradeBtn = document.getElementById('emptyAddTradeBtn');
            const closeAddTradeModal = document.getElementById('closeAddTradeModal');
            const cancelAddTrade = document.getElementById('cancelAddTrade');
            const closeViewTradeModal = document.getElementById('closeViewTradeModal');
            const closeDeleteConfirmModal = document.getElementById('closeDeleteConfirmModal');
            const cancelDelete = document.getElementById('cancelDelete');
            const refreshPricesBtn = document.getElementById('refreshPricesBtn');
            
            // Modal d'ajout de trade
            if (addTradeBtn) {
                addTradeBtn.addEventListener('click', function() {
                    addTradeModal.classList.add('active');
                });
            }
            
            if (emptyAddTradeBtn) {
                emptyAddTradeBtn.addEventListener('click', function() {
                    addTradeModal.classList.add('active');
                });
            }
            
            if (closeAddTradeModal) {
                closeAddTradeModal.addEventListener('click', function() {
                    addTradeModal.classList.remove('active');
                });
            }
            
            if (cancelAddTrade) {
                cancelAddTrade.addEventListener('click', function() {
                    addTradeModal.classList.remove('active');
                });
            }
            
            // Sélection personnalisée pour Crypto dans le modal d'ajout de trade
            const cryptoSelect = document.getElementById('crypto_select');
            const cryptoOptions = document.getElementById('crypto_options');
            const selectedCrypto = document.getElementById('selected_crypto');
            const cryptoIdInput = document.getElementById('crypto_id');
            const cryptoSymbolInput = document.getElementById('crypto_symbol');
            const cryptoSymbol = document.getElementById('cryptoSymbol');
            const symbolDisplay = document.getElementById('symbol_display');
            
            if (cryptoSelect) {
                cryptoSelect.addEventListener('click', function() {
                    cryptoOptions.classList.toggle('active');
                });
                
                // Fermer le dropdown en cliquant ailleurs
                document.addEventListener('click', function(event) {
                    if (!cryptoSelect.contains(event.target) && !cryptoOptions.contains(event.target)) {
                        cryptoOptions.classList.remove('active');
                    }
                });
                
                // Gestion de la sélection d'options
                const options = document.querySelectorAll('.custom-select-option');
                options.forEach(option => {
                    option.addEventListener('click', function() {
                        const value = this.getAttribute('data-value');
                        const symbol = this.getAttribute('data-symbol');
                        const mappedInstrument = this.getAttribute('data-mapped-instrument');
                        const imageUrl = this.getAttribute('data-image');
                        
                        // Mise à jour des inputs cachés
                        cryptoIdInput.value = value;
                        cryptoSymbolInput.value = symbol;
                        
                        // Mise à jour de l'affichage
                        let iconHtml = '';
                        if (imageUrl && imageUrl !== 'null' && imageUrl !== '') {
                            iconHtml = `<img src="${imageUrl}" alt="${symbol}" class="crypto-icon">`;
                        } else {
                            iconHtml = `<div class="crypto-icon-placeholder"><span>${symbol.substring(0, 2)}</span></div>`;
                        }
                        
                        selectedCrypto.innerHTML = `
                            ${iconHtml}
                            <div class="flex flex-col">
                                <span class="font-medium">${symbol}</span>
                                <span class="text-xs text-app-text-secondary">${mappedInstrument}</span>
                            </div>
                        `;
                        
                        // Mise à jour du symbole pour le champ montant et autres affichages
                        if (cryptoSymbol) cryptoSymbol.textContent = symbol;
                        if (symbolDisplay) symbolDisplay.textContent = symbol;
                        
                        // Marquer comme sélectionné
                        options.forEach(opt => opt.classList.remove('selected'));
                        this.classList.add('selected');
                        
                        // Fermer le dropdown
                        cryptoOptions.classList.remove('active');
                        
                        // Calculer le total
                        calculateTotal();
                        
                        // Récupérer le prix actuel
                        if (fetchPriceBtn) {
                            fetchPriceBtn.click();
                        }
                    });
                });
                
                // Sélectionner la première option par défaut
                if (options.length > 0) {
                    options[0].click();
                }
            }
            
            // Calculer le montant total dans le formulaire d'ajout de trade
            const amountInput = document.getElementById('amount');
            const priceInput = document.getElementById('price');
            const totalAmount = document.getElementById('totalAmount');
            const amountDisplay = document.getElementById('amount_display');
            const priceDisplay = document.getElementById('price_display');
            
            function calculateTotal() {
                const amount = parseFloat(amountInput.value) || 0;
                const price = parseFloat(priceInput.value) || 0;
                const total = amount * price;
                
                totalAmount.textContent = '$' + total.toFixed(2);
                // Met à jour l'affichage du calcul
                if (amountDisplay) amountDisplay.textContent = amount.toString();
                if (priceDisplay) priceDisplay.textContent = price.toString();
            }
            
            if (amountInput && priceInput) {
                amountInput.addEventListener('input', calculateTotal);
                priceInput.addEventListener('input', calculateTotal);
            }
            
            // Récupérer le prix actuel dans le formulaire d'ajout de trade
            const fetchPriceBtn = document.getElementById('fetchPriceBtn');
            
            if (fetchPriceBtn) {
                fetchPriceBtn.addEventListener('click', function() {
                    const symbol = cryptoSymbolInput.value;
                    if (!symbol) return;
                    
                    // Afficher l'état de chargement
                    fetchPriceBtn.disabled = true;
                    fetchPriceBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
                    
                    // Récupérer le prix depuis l'API Coindesk
                    fetchCryptoPrice(symbol)
                        .then(price => {
                            if (price) {
                                // Mettre à jour le champ de prix
                                priceInput.value = price;
                                
                                // Ajouter un effet de surbrillance subtil au champ de prix
                                priceInput.classList.add('ring-2', 'ring-app-green/50');
                                setTimeout(() => {
                                    priceInput.classList.remove('ring-2', 'ring-app-green/50');
                                }, 2000);
                                
                                // Recalculer le total
                                calculateTotal();
                            }
                        })
                        .catch(error => {
                            console.error('Error fetching price:', error);
                        })
                        .finally(() => {
                            // Réinitialiser le bouton
                            fetchPriceBtn.disabled = false;
                            fetchPriceBtn.innerHTML = '<i class="fas fa-sync-alt"></i>';
                        });
                });
            }
            
            // Modal d'affichage de trade
            const viewTradeBtns = document.querySelectorAll('.view-trade-btn');
            viewTradeBtns.forEach(btn => {
                btn.addEventListener('click', function() {
                    const id = this.getAttribute('data-id');
                    const crypto = this.getAttribute('data-crypto');
                    const symbol = this.getAttribute('data-symbol');
                    const type = this.getAttribute('data-type');
                    const amount = parseFloat(this.getAttribute('data-amount'));
                    const price = parseFloat(this.getAttribute('data-price'));
                    const date = this.getAttribute('data-date');
                    const imageUrl = this.getAttribute('data-image');
                    
                    const cryptoImageEl = document.getElementById('viewTradeCryptoImage');
                    const cryptoSymbolEl = document.getElementById('viewTradeCryptoSymbol');
                    
                    if (imageUrl && imageUrl !== 'null' && imageUrl !== '') {
                        cryptoImageEl.innerHTML = '';
                        cryptoImageEl.style.background = 'none';
                        cryptoImageEl.classList.remove('glow-accent', 'bg-gradient-to-br', 'from-app-accent', 'to-app-accent-secondary');
                        
                        const img = document.createElement('img');
                        img.src = imageUrl;
                        img.alt = crypto;
                        img.className = 'h-20 w-20 rounded-full';
                        cryptoImageEl.appendChild(img);
                    } else {
                        cryptoImageEl.innerHTML = '';
                        cryptoImageEl.classList.add('glow-accent', 'bg-gradient-to-br', 'from-app-accent', 'to-app-accent-secondary');
                        
                        cryptoSymbolEl.textContent = crypto.substring(0, 2);
                        cryptoImageEl.appendChild(cryptoSymbolEl);
                    }
                    
                    document.getElementById('viewTradeType').textContent = type.charAt(0).toUpperCase() + type.slice(1);
                    document.getElementById('viewTradeType').className = 'text-lg font-semibold ' + (type === 'buy' ? 'text-app-green' : 'text-app-red');
                    document.getElementById('viewTradeDate').textContent = date;
                    document.getElementById('viewTradeAmount').textContent = `${amount.toFixed(8)} ${crypto}`;
                    document.getElementById('viewTradePrice').textContent = '$' + price.toFixed(2);
                    document.getElementById('viewTradeTotal').textContent = '$' + (amount * price).toFixed(2);
                    document.getElementById('editTradeLink').href = '/users/trades/edit/' + id;
                    document.getElementById('deleteTradeBtn').setAttribute('data-id', id);
                    
                    // Récupérer le prix actuel pour cette crypto
                    const viewTradeCurrentValue = document.getElementById('viewTradeCurrentValue');
                    const viewTradeProfitLoss = document.getElementById('viewTradeProfitLoss');
                    
                    viewTradeCurrentValue.innerHTML = '<div class="shimmer h-6 w-16 rounded"></div>';
                    viewTradeProfitLoss.innerHTML = '';
                    
                    fetchCryptoPrice(crypto)
                        .then(currentPrice => {
                            if (currentPrice) {
                                const currentValue = amount * currentPrice;
                                const originalValue = amount * price;
                                const pnl = currentValue - originalValue;
                                const pnlPercent = (pnl / originalValue) * 100;
                                
                                viewTradeCurrentValue.textContent = '$' + currentValue.toFixed(2);
                                
                                if (pnl > 0) {
                                    viewTradeProfitLoss.className = 'text-sm text-app-green';
                                    viewTradeProfitLoss.innerHTML = `<i class="fas fa-caret-up mr-1"></i> +$${pnl.toFixed(2)} (${pnlPercent.toFixed(2)}%)`;
                                } else if (pnl < 0) {
                                    viewTradeProfitLoss.className = 'text-sm text-app-red';
                                    viewTradeProfitLoss.innerHTML = `<i class="fas fa-caret-down mr-1"></i> -$${Math.abs(pnl).toFixed(2)} (${Math.abs(pnlPercent).toFixed(2)}%)`;
                                } else {
                                    viewTradeProfitLoss.className = 'text-sm text-app-text-secondary';
                                    viewTradeProfitLoss.textContent = 'No change';
                                }
                            } else {
                                viewTradeCurrentValue.textContent = 'Not available';
                            }
                        })
                        .catch(() => {
                            viewTradeCurrentValue.textContent = 'Not available';
                        });
                    
                    viewTradeModal.classList.add('active');
                });
            });
            
            if (closeViewTradeModal) {
                closeViewTradeModal.addEventListener('click', function() {
                    viewTradeModal.classList.remove('active');
                });
            }
            
            // Confirmation de suppression du trade
            const deleteTradeBtn = document.getElementById('deleteTradeBtn');
            const deleteTradeBtns = document.querySelectorAll('.delete-trade-btn');
            
            deleteTradeBtns.forEach(btn => {
                btn.addEventListener('click', function() {
                    const id = this.getAttribute('data-id');
                    document.getElementById('deleteTradeId').value = id;
                    document.getElementById('deleteTradeForm').action = '/users/trades/delete/' + id;
                    deleteConfirmModal.classList.add('active');
                });
            });
            
            if (deleteTradeBtn) {
                deleteTradeBtn.addEventListener('click', function() {
                    const id = this.getAttribute('data-id');
                    document.getElementById('deleteTradeId').value = id;
                    document.getElementById('deleteTradeForm').action = '/users/trades/delete/' + id;
                    viewTradeModal.classList.remove('active');
                    deleteConfirmModal.classList.add('active');
                });
            }
            
            if (closeDeleteConfirmModal) {
                closeDeleteConfirmModal.addEventListener('click', function() {
                    deleteConfirmModal.classList.remove('active');
                });
            }
            
            if (cancelDelete) {
                cancelDelete.addEventListener('click', function() {
                    deleteConfirmModal.classList.remove('active');
                });
            }
            
            // Pour recherche / filtrage
            const searchInput = document.getElementById('searchTrades');
            const filterSelect = document.getElementById('filterTrades');
            const tradeRows = document.querySelectorAll('.trade-row');
            const noTradesRow = document.getElementById('no-trades-row');
            
            function filterTrades() {
                const searchTerm = searchInput.value.toLowerCase();
                const filterType = filterSelect.value;
                let visibleCount = 0;
                
                tradeRows.forEach(row => {
                    const rowType = row.getAttribute('data-type');
                    const rowText = row.textContent.toLowerCase();
                    const typeMatch = filterType === 'all' || rowType === filterType;
                    const searchMatch = rowText.includes(searchTerm);
                    
                    if (typeMatch && searchMatch) {
                        row.style.display = '';
                        visibleCount++;
                    } else {
                        row.style.display = 'none';
                    }
                });
                
                // Afficher le message "aucune trade" si aucun résultat
                if (noTradesRow) {
                    if (tradeRows.length > 0 && visibleCount === 0) {
                        noTradesRow.style.display = '';
                        noTradesRow.querySelector('h3').textContent = 'Aucune trade correspondante';
                        noTradesRow.querySelector('p').textContent = 'Essayez d\'ajuster vos critères de recherche ou de filtre.';
                        noTradesRow.querySelector('button').style.display = 'none';
                    } else if (tradeRows.length === 0) {
                        noTradesRow.style.display = '';
                        noTradesRow.querySelector('button').style.display = '';
                    } else {
                        noTradesRow.style.display = 'none';
                    }
                }
            }
            
            if (searchInput) {
                searchInput.addEventListener('input', filterTrades);
            }
            
            if (filterSelect) {
                filterSelect.addEventListener('change', filterTrades);
            }
            
            // Styliser les boutons radio pour le type de trade
            const typeRadios = document.querySelectorAll('input[name="type"]');
            const typeOptions = document.querySelectorAll('.type-option');
            
            typeRadios.forEach(radio => {
                radio.addEventListener('change', function() {
                    typeOptions.forEach(option => {
                        const input = option.querySelector('input');
                        if (input.checked) {
                            option.classList.add('bg-app-card-hover', 'border-app-accent');
                        } else {
                            option.classList.remove('bg-app-card-hover', 'border-app-accent');
                        }
                    });
                });
            });
            
            // Déclencher le style initial pour le bouton radio sélectionné
            typeOptions.forEach(option => {
                const input = option.querySelector('input');
                if (input.checked) {
                    option.classList.add('bg-app-card-hover', 'border-app-accent');
                }
            });
            
            // Fonction pour récupérer le prix d'une crypto
            async function fetchCryptoPrice(symbol) {
                try {
                    const response = await fetch('https://data-api.coindesk.com/asset/v2/metadata?assets=' + symbol + '&asset_lookup_priority=SYMBOL&groups=ID,BASIC,SUPPLY,PRICE,MKT_CAP,VOLUME,CHANGE,TOPLIST_RANK');
                    const data = await response.json();
                    
                    if (data && data.Data && data.Data[symbol]) {
                        return parseFloat(data.Data[symbol].PRICE_USD).toFixed(2);
                    }
                    return null;
                } catch (error) {
                    console.error('Error fetching crypto price:', error);
                    return null;
                }
            }
            
            // Récupérer les prix actuels pour toutes les transactions dans le tableau
            function updateAllPrices() {
                const currentPriceElements = document.querySelectorAll('.current-price');
                const symbols = new Set();
                
                // Collecter tous les symboles uniques
                currentPriceElements.forEach(el => {
                    symbols.add(el.getAttribute('data-symbol'));
                });
                
                // Récupérer les prix pour tous les symboles
                symbols.forEach(symbol => {
                    const elements = document.querySelectorAll(`.current-price[data-symbol="${symbol}"]`);
                    
                    elements.forEach(el => {
                        el.innerHTML = '<div class="shimmer h-6 w-16 rounded"></div>';
                    });
                    
                    fetchCryptoPrice(symbol)
                        .then(price => {
                            if (price) {
                                elements.forEach(el => {
                                    el.innerHTML = `<span class="font-mono">$${parseFloat(price).toFixed(2)}</span>`;
                                });
                            } else {
                                elements.forEach(el => {
                                    el.textContent = 'Not available';
                                });
                            }
                        })
                        .catch(() => {
                            elements.forEach(el => {
                                el.textContent = 'Not available';
                            });
                        });
                });
            }
            
            // Mettre à jour les prix lors du chargement de la page
            updateAllPrices();
            
            // Bouton pour actualiser les prix
            if (refreshPricesBtn) {
                refreshPricesBtn.addEventListener('click', function() {
                    refreshPricesBtn.disabled = true;
                    refreshPricesBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Refreshing...';
                    
                    updateAllPrices();
                    
                    setTimeout(() => {
                        refreshPricesBtn.disabled = false;
                        refreshPricesBtn.innerHTML = '<i class="fas fa-sync-alt mr-2"></i> Refresh Prices';
                    }, 2000);
                });
            }
            
            // Ajouter une animation aux éléments lorsqu'ils entrent dans le champ de vision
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

