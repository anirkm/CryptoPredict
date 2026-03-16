<!DOCTYPE html>
<html lang="fr" class="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CryptoPredict · User Trades</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                fontFamily: {
                    'sans': ['Inter', 'system-ui', 'sans-serif'],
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
            background-color: #000000;
            background-image:
                radial-gradient(circle at 15% 5%, rgba(109, 40, 217, 0.05) 0%, transparent 25%),
                radial-gradient(circle at 85% 90%, rgba(139, 92, 246, 0.03) 0%, transparent 25%);
            background-attachment: fixed;
            color: rgba(255, 255, 255, 0.95);
        }

        .card {
            background: rgba(10, 10, 10, 0.8);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.04);
            border-radius: 16px;
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.25);
        }

        .card:hover {
            border-color: rgba(255, 255, 255, 0.08);
        }

        .gradient-text {
            background: linear-gradient(to right, rgba(255, 255, 255, 0.95), rgba(255, 255, 255, 0.7));
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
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

        .glow-border {}

        .glow-border:hover {}

        .trade-table {
            border-collapse: separate;
            border-spacing: 0;
        }

        .trade-table th {
            position: sticky;
            top: 0;
            background-color: rgba(10, 10, 10, 0.95);
            z-index: 10;
            backdrop-filter: blur(10px);
        }

        .trade-row {
            transition: all 0.2s ease;
        }

        .trade-row:hover {
            background-color: rgba(109, 40, 217, 0.05);
        }

        .crypto-badge {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .crypto-icon {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(109, 40, 217, 0.1);
            color: #8B5CF6;
            overflow: hidden;
        }
        .stats-card {
            transition: all 0.3s ease;
            transform: translateZ(0);
            backface-visibility: hidden;
        }

        .stats-card:hover {
            transform: translateY(-5px) scale(1.02);
        }

        .pagination-button {
            transition: all 0.2s ease;
        }

        .pagination-button:hover:not(.pagination-active) {
            background-color: rgba(109, 40, 217, 0.1);
            color: #8B5CF6;
        }

        .pagination-active {
            background-color: #6D28D9;
            color: white;
        }

        .glass {
            background: rgba(10, 10, 10, 0.6);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.05);
        }
        .hover-lift {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .hover-lift:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
        }

        .tooltip {
            position: relative;
        }

        .tooltip-content {
            visibility: hidden;
            position: absolute;
            z-index: 100;
            bottom: 125%;
            left: 50%;
            transform: translateX(-50%);
            background: rgba(10, 10, 10, 0.9);
            backdrop-filter: blur(10px);
            padding: 8px 12px;
            border-radius: 8px;
            font-size: 12px;
            white-space: nowrap;
            opacity: 0;
            transition: opacity 0.3s, visibility 0.3s;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.05);
        }

        .tooltip:hover .tooltip-content {
            visibility: visible;
            opacity: 1;
        }

        .sort-indicator {
            display: inline-block;
            margin-left: 4px;
            transition: transform 0.2s ease;
        }

        .sort-asc .sort-indicator {
            transform: rotate(180deg);
        }

        @keyframes shimmer {
            0% {
                background-position: -1000px 0;
            }

            100% {
                background-position: 1000px 0;
            }
        }

        .shimmer {
            animation: shimmer 2s infinite linear;
            background: linear-gradient(to right, rgba(255, 255, 255, 0.03) 8%, rgba(255, 255, 255, 0.07) 18%, rgba(255, 255, 255, 0.03) 33%);
            background-size: 1000px 100%;
        }

        .date-picker {
            background: rgba(10, 10, 10, 0.8);
            border: 1px solid rgba(255, 255, 255, 0.04);
            border-radius: 8px;
            color: rgba(255, 255, 255, 0.9);
        }

        .date-picker:focus {
            outline: none;
            border-color: rgba(109, 40, 217, 0.5);
            box-shadow: 0 0 0 2px rgba(109, 40, 217, 0.25);
        }

        .custom-checkbox {
            appearance: none;
            width: 16px;
            height: 16px;
            border-radius: 4px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            background-color: transparent;
            cursor: pointer;
            position: relative;
            transition: all 0.2s ease;
        }

        .custom-checkbox:checked {
            background-color: #6D28D9;
            border-color: #6D28D9;
        }

        .custom-checkbox:checked::after {
            content: '✓';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            color: white;
            font-size: 10px;
        }

        .custom-checkbox:focus {
            outline: none;
            box-shadow: 0 0 0 2px rgba(109, 40, 217, 0.25);
        }

        @keyframes dropdownFadeIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .dropdown-animation {
            animation: dropdownFadeIn 0.2s ease forwards;
        }

        
        @keyframes pulse {
            0% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.1);
            }

            100% {
                transform: scale(1);
            }
        }

        .pulse {
            animation: pulse 1s ease infinite;
        }
    </style>
</head>

<body class="font-sans antialiased tracking-tight min-h-screen bg-app-bg text-app-text">

    <?php require_once __DIR__ . '/../header.php'; ?>

    <div class="p-6 md:p-8 pt-24 md:pt-12 max-w-7xl mx-auto">
        <div class="flex items-center gap-4 mb-6">
            <a href="/admin/user/<?= $targetUser['id'] ?>"
                class="text-app-text-secondary hover:text-app-text transition-colors">
                <i class="fas fa-arrow-left text-xl"></i>
            </a>
            <h1 class="text-3xl md:text-4xl font-bold tracking-tight gradient-text">Trade History</h1>
        </div>

        <div class="flex flex-col md:flex-row md:items-center justify-between mb-8 gap-4">
            <div>
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 rounded-full bg-app-accent/10 flex items-center justify-center">
                        <?php if (!empty($targetUser['avatar'])): ?>
                            <img src="<?= $targetUser['avatar'] ?>"
                                alt="<?= htmlspecialchars($targetUser['username'] ?: $targetUser['email']) ?>"
                                class="w-12 h-12 rounded-full object-cover">
                        <?php else: ?>
                            <span class="text-lg font-bold text-app-accent">
                                <?= strtoupper(substr($targetUser['username'] ?: $targetUser['email'], 0, 2)) ?>
                            </span>
                        <?php endif; ?>
                    </div>
                    <div>
                        <h2 class="text-xl font-semibold"><?= htmlspecialchars($targetUser['username'] ?: 'User') ?>
                        </h2>
                        <p class="text-app-text-secondary text-sm"><?= htmlspecialchars($targetUser['email']) ?></p>
                    </div>
                </div>
            </div>
            <div class="flex gap-3">
                <a href="/admin/user/<?= $targetUser['id'] ?>"
                    class="px-4 py-2 bg-app-accent/10 text-app-accent rounded-lg hover:bg-app-accent/20 transition-colors">
                    <i class="fas fa-user mr-2"></i>User Profile
                </a>
                <a href="/admin/dashboard"
                    class="px-4 py-2 bg-app-accent/10 text-app-accent rounded-lg hover:bg-app-accent/20 transition-colors">
                    <i class="fas fa-tachometer-alt mr-2"></i>Dashboard
                </a>
            </div>
        </div>

        <!-- Alertes -->
        <?php if (isset($_SESSION['message'])): ?>
            <div class="mb-6 p-4 bg-app-green/10 border border-app-green/20 rounded-lg text-app-green animate-fade-in">
                <div class="flex items-start">
                    <i class="fas fa-check-circle mt-0.5 mr-3"></i>
                    <p><?= $_SESSION['message'] ?></p>
                </div>
            </div>
            <?php unset($_SESSION['message']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="mb-6 p-4 bg-app-red/10 border border-app-red/20 rounded-lg text-app-red animate-fade-in">
                <div class="flex items-start">
                    <i class="fas fa-exclamation-circle mt-0.5 mr-3"></i>
                    <p><?= $_SESSION['error'] ?></p>
                </div>
            </div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <!-- Statistiques des transactions -->
        <?php if (isset($tradeStats) && !empty($trades)): ?>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="card p-6 stats-card animate-fade-in glow-border hover-lift">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-app-text-secondary text-sm font-medium">Total Trades</h3>
                        <div
                            class="w-12 h-12 rounded-full bg-app-accent/10 flex items-center justify-center text-app-accent">
                            <i class="fas fa-exchange-alt text-lg"></i>
                        </div>
                    </div>
                    <p class="text-4xl font-bold mb-2"><?= number_format($tradeStats['total_trades']) ?></p>
                    <div class="flex items-center gap-4 text-sm">
                        <div class="flex items-center text-app-green">
                            <i class="fas fa-arrow-up mr-1.5"></i>
                            <span><?= number_format($tradeStats['buy_trades']) ?> buys</span>
                        </div>
                        <div class="flex items-center text-app-red">
                            <i class="fas fa-arrow-down mr-1.5"></i>
                            <span><?= number_format($tradeStats['sell_trades']) ?> sells</span>
                        </div>
                    </div>
                </div>

                <div class="card p-6 stats-card animate-fade-in animate-delay-100 glow-border hover-lift">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-app-text-secondary text-sm font-medium">Total Volume</h3>
                        <div class="w-12 h-12 rounded-full bg-app-blue/10 flex items-center justify-center text-app-blue">
                            <i class="fas fa-dollar-sign text-lg"></i>
                        </div>
                    </div>
                    <p class="text-4xl font-bold mb-2">
                        $<?= number_format($tradeStats['total_bought'] + $tradeStats['total_sold'], 2) ?></p>
                    <div class="flex items-center gap-4 text-sm">
                        <div class="flex items-center text-app-green">
                            <i class="fas fa-shopping-cart mr-1.5"></i>
                            <span>$<?= number_format($tradeStats['total_bought'], 2) ?> bought</span>
                        </div>
                        <div class="flex items-center text-app-red">
                            <i class="fas fa-shopping-cart mr-1.5"></i>
                            <span>$<?= number_format($tradeStats['total_sold'], 2) ?> sold</span>
                        </div>
                    </div>
                </div>

                <div class="card p-6 stats-card animate-fade-in animate-delay-200 glow-border hover-lift">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-app-text-secondary text-sm font-medium">Net Profit/Loss</h3>
                        <div
                            class="w-12 h-12 rounded-full bg-<?= ($tradeStats['total_sold'] - $tradeStats['total_bought']) >= 0 ? 'app-green' : 'app-red' ?>/10 flex items-center justify-center text-<?= ($tradeStats['total_sold'] - $tradeStats['total_bought']) >= 0 ? 'app-green' : 'app-red' ?>">
                            <i class="fas fa-chart-line text-lg"></i>
                        </div>
                    </div>
                    <p
                        class="text-4xl font-bold mb-2 text-<?= ($tradeStats['total_sold'] - $tradeStats['total_bought']) >= 0 ? 'app-green' : 'app-red' ?>">
                        $<?= number_format(abs($tradeStats['total_sold'] - $tradeStats['total_bought']), 2) ?>
                    </p>
                    <div class="flex items-center text-sm text-app-text-secondary">
                        <i class="fas fa-info-circle mr-1.5"></i>
                        <span><?= ($tradeStats['total_sold'] - $tradeStats['total_bought']) >= 0 ? 'Profit' : 'Loss' ?>
                            based on buy/sell difference</span>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- Tableau de l'historique des transactions -->
        <div class="card p-6 animate-fade-in animate-delay-300 glow-border">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
            <h2 class="text-2xl font-bold">Trade History</h2>

            <!-- Contrôles de Recherche et de Filtrage -->
                <div class="w-full md:w-auto flex flex-col md:flex-row gap-4">
                    <div class="relative w-full md:w-64">
                        <input type="text" id="search-input" placeholder="Search trades..."
                            class="w-full bg-app-card-hover rounded-lg px-4 py-2 pl-10 text-app-text border border-app-border focus:outline-none focus:border-app-accent focus:ring-1 focus:ring-app-accent">
                        <i
                            class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-app-text-secondary"></i>
                    </div>

                    <div class="flex gap-3">
                        <div class="relative">
                            <button id="filter-button"
                                class="px-4 py-2 bg-app-card-hover rounded-lg text-app-text-secondary hover:text-app-text transition-colors flex items-center">
                                <i class="fas fa-filter mr-2"></i>Filter
                                <i class="fas fa-chevron-down ml-2 text-xs"></i>
                            </button>
                            <div id="filter-dropdown"
                                class="hidden absolute right-0 mt-2 w-64 glass rounded-lg shadow-lg z-10 p-3 dropdown-animation">
                                <div class="mb-3">
                                    <label class="block text-sm font-medium mb-2">Trade Type</label>
                                    <div class="space-y-2">
                                        <label class="flex items-center">
                                            <input type="checkbox" id="filter-buy" class="custom-checkbox mr-2" checked>
                                            <span class="text-sm">Buy</span>
                                        </label>
                                        <label class="flex items-center">
                                            <input type="checkbox" id="filter-sell" class="custom-checkbox mr-2"
                                                checked>
                                            <span class="text-sm">Sell</span>
                                        </label>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="block text-sm font-medium mb-2">Cryptocurrency</label>
                                    <select id="filter-crypto"
                                        class="w-full bg-app-card rounded-lg px-3 py-2 text-sm text-app-text border border-app-border focus:outline-none focus:border-app-accent focus:ring-1 focus:ring-app-accent">
                                        <option value="">All cryptocurrencies</option>
                                        <?php
                                        // Récupérer les crypto-monnaies uniques à partir des trades
                                        $cryptos = [];
                                        foreach ($trades as $trade) {
                                            $symbol = $trade['mapped_instrument'] ?? $trade['base_quote'] ?? 'Unknown';
                                            if (!in_array($symbol, $cryptos)) {
                                                $cryptos[] = $symbol;
                                                echo "<option value=\"$symbol\">$symbol</option>";
                                            }
                                        }
                                        ?>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label class="block text-sm font-medium mb-2">Date Range</label>
                                    <select id="filter-date-preset"
                                        class="w-full bg-app-card rounded-lg px-3 py-2 text-sm text-app-text border border-app-border focus:outline-none focus:border-app-accent focus:ring-1 focus:ring-app-accent mb-2">
                                        <option value="all">All time</option>
                                        <option value="today">Today</option>
                                        <option value="week">Last 7 days</option>
                                        <option value="month">Last 30 days</option>
                                        <option value="quarter">Last 90 days</option>
                                        <option value="custom">Custom range</option>
                                    </select>

                                    <div id="custom-date-range" class="hidden space-y-2">
                                        <div>
                                            <label class="block text-xs text-app-text-secondary mb-1">From</label>
                                            <input type="date" id="date-from"
                                                class="w-full date-picker px-3 py-1.5 text-sm">
                                        </div>
                                        <div>
                                            <label class="block text-xs text-app-text-secondary mb-1">To</label>
                                            <input type="date" id="date-to"
                                                class="w-full date-picker px-3 py-1.5 text-sm">
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="block text-sm font-medium mb-2">Amount Range</label>
                                    <div class="flex items-center gap-2">
                                        <input type="number" id="amount-min" placeholder="Min"
                                            class="w-full bg-app-card rounded-lg px-3 py-1.5 text-sm text-app-text border border-app-border focus:outline-none focus:border-app-accent focus:ring-1 focus:ring-app-accent">
                                        <span class="text-app-text-secondary">-</span>
                                        <input type="number" id="amount-max" placeholder="Max"
                                            class="w-full bg-app-card rounded-lg px-3 py-1.5 text-sm text-app-text border border-app-border focus:outline-none focus:border-app-accent focus:ring-1 focus:ring-app-accent">
                                    </div>
                                </div>

                                <div class="flex justify-end gap-2">
                                    <button id="reset-filters"
                                        class="px-3 py-1.5 border border-app-border rounded-lg text-app-text-secondary hover:text-app-text transition-colors text-sm">
                                        Reset
                                    </button>
                                    <button id="apply-filters"
                                        class="px-3 py-1.5 bg-app-accent hover:bg-app-accent-hover text-white rounded-lg transition-colors text-sm">
                                        Apply Filters
                                    </button>
                                </div>
                            </div>
                        </div>


                        <button id="refresh-button"
                            class="px-4 py-2 bg-app-card-hover rounded-lg text-app-text-secondary hover:text-app-text transition-colors">
                            <i class="fas fa-sync-alt mr-2"></i>Refresh
                        </button>
                    </div>
                </div>
            </div>
            <!-- Affichage des filtres actifs -->
            <div id="active-filters" class="mb-4 hidden">
                <div class="flex flex-wrap gap-2 items-center">
                    <span class="text-sm text-app-text-secondary">Active filters:</span>
                    <div id="filter-badges" class="flex flex-wrap gap-2">
                        <!-- Les badges de filtre seront ajoutés dynamiquement -->
                    </div>
                    <button id="clear-all-filters" class="text-xs text-app-accent hover:text-app-accent-hover ml-2">
                        Clear all
                    </button>
                </div>
            </div>

            <?php if (empty($trades)): ?>
                <div class="bg-app-card-hover rounded-xl p-12 text-center">
                    <i class="fas fa-chart-line text-app-text-secondary text-5xl mb-4 opacity-30"></i>
                    <h3 class="text-xl font-semibold mb-2">No Trades Found</h3>
                    <p class="text-app-text-secondary">This user hasn't made any trades yet.</p>
                </div>
            <?php else: ?>
                <div id="trades-loading" class="hidden">
                    <div class="flex justify-center items-center py-12">
                        <div class="animate-spin rounded-full h-12 w-12 border-t-2 border-b-2 border-app-accent"></div>
                    </div>
                </div>

                <div id="trades-container" class="overflow-x-auto rounded-lg">
                    <table class="w-full trade-table" id="trades-table">
                        <thead>
                            <tr>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-app-text-secondary rounded-tl-lg cursor-pointer"
                                    data-sort="id">
                                    ID <span class="sort-indicator">▼</span>
                                </th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-app-text-secondary cursor-pointer"
                                    data-sort="crypto">
                                    Cryptocurrency <span class="sort-indicator">▼</span>
                                </th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-app-text-secondary cursor-pointer"
                                    data-sort="type">
                                    Type <span class="sort-indicator">▼</span>
                                </th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-app-text-secondary cursor-pointer"
                                    data-sort="amount">
                                    Amount <span class="sort-indicator">▼</span>
                                </th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-app-text-secondary cursor-pointer"
                                    data-sort="price">
                                    Price <span class="sort-indicator">▼</span>
                                </th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-app-text-secondary cursor-pointer"
                                    data-sort="total">
                                    Total Value <span class="sort-indicator">▼</span>
                                </th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-app-text-secondary rounded-tr-lg cursor-pointer"
                                    data-sort="date">
                                    Date/Time <span class="sort-indicator">▼</span>
                                </th>
                            </tr>
                        </thead>
                        <tbody id="trades-body">
                            <?php foreach ($trades as $index => $trade):
                                $cryptoSymbol = strtoupper($trade['mapped_instrument'] ?? $trade['base_quote'] ?? 'Unknown');
                                $cryptoName = '';
                                $imageUrl = '';

                                // Récupérer les informations crypto depuis la table crypto si disponible
                                if (isset($cryptoInfo[$trade['crypto_id']])) {
                                    $cryptoData = $cryptoInfo[$trade['crypto_id']];
                                    $cryptoSymbol = $cryptoData['mapped_instrument'] ?? $cryptoSymbol;
                                    $imageUrl = $cryptoData['image_url'] ?? '';
                                }

                                // Mapper les symboles crypto courants vers leurs noms
                                $cryptoMap = [
                                    'BTCUSD' => 'Bitcoin',
                                    'ETHUSD' => 'Ethereum',
                                    'LTCUSD' => 'Litecoin',
                                    'XRPUSD' => 'Ripple',
                                    'ADAUSD' => 'Cardano',
                                    'DOTUSD' => 'Polkadot',
                                    'SOLUSD' => 'Solana',
                                    'DOGEUSD' => 'Dogecoin',
                                    'AVAXUSD' => 'Avalanche',
                                    'MATICUSD' => 'Polygon'
                                ];

                                if (isset($cryptoMap[$cryptoSymbol])) {
                                    $cryptoName = $cryptoMap[$cryptoSymbol];
                                } else {
                                    // Essayer d'extraire la devise de base
                                    $baseCurrency = preg_replace('/USD$/', '', $cryptoSymbol);
                                    if ($baseCurrency !== $cryptoSymbol) {
                                        $cryptoName = $baseCurrency;
                                    }
                                }

                                // Déterminer l'icône en fonction de la crypto
                                $iconClass = 'fa-coins'; // Icône par défaut
                        
                                if (strpos($cryptoSymbol, 'BTC') !== false)
                                    $iconClass = 'fa-bitcoin';
                                else if (strpos($cryptoSymbol, 'ETH') !== false)
                                    $iconClass = 'fa-ethereum';

                                $rowClass = $index % 2 === 0 ? 'bg-app-card' : 'bg-app-card-hover';
                                $tradeDate = date('Y-m-d H:i', strtotime($trade['created_at'] ?? $trade['timestamp']));
                                $tradeDateDisplay = date('d/m/Y H:i', strtotime($trade['created_at'] ?? $trade['timestamp']));
                                ?>
                                <tr class="trade-row <?= $rowClass ?> border-b border-app-border" data-id="<?= $trade['id'] ?>"
                                    data-crypto="<?= $cryptoSymbol ?>" data-type="<?= $trade['type'] ?>"
                                    data-amount="<?= $trade['amount'] ?>" data-price="<?= $trade['price'] ?>"
                                    data-total="<?= $trade['amount'] * $trade['price'] ?>" data-date="<?= $tradeDate ?>">
                                    <td class="px-6 py-4 text-sm"><?= $trade['id'] ?></td>
                                    <td class="px-6 py-4">
                                        <div class="crypto-badge">
                                            <div class="crypto-icon">
                                                <?php if (!empty($imageUrl)): ?>
                                                    <img src="<?= $imageUrl ?>" alt="<?= $cryptoSymbol ?>"
                                                        class="w-full h-full object-cover">
                                                <?php else: ?>
                                                    <i class="fab <?= $iconClass ?>"></i>
                                                <?php endif; ?>
                                            </div>
                                            <div>
                                                <div class="font-medium"><?= $cryptoSymbol ?></div>
                                                <?php if ($cryptoName): ?>
                                                    <div class="text-xs text-app-text-secondary"><?= $cryptoName ?></div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span
                                            class="px-3 py-1 rounded-full text-xs font-medium <?= $trade['type'] === 'buy' ? 'bg-app-green/20 text-app-green' : 'bg-app-red/20 text-app-red' ?>">
                                            <?= ucfirst($trade['type']) ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 font-mono">
                                        <?= number_format($trade['amount'], 8) ?>
                                    </td>
                                    <td class="px-6 py-4 font-mono">
                                        $<?= number_format($trade['price'], 2) ?>
                                    </td>
                                    <td class="px-6 py-4 font-mono font-medium">
                                        $<?= number_format($trade['amount'] * $trade['price'], 2) ?>
                                    </td>
                                    <td class="px-6 py-4 text-app-text-secondary">
                                        <?= $tradeDateDisplay ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Message d'absence de résultats -->
                <div id="no-results" class="hidden bg-app-card-hover rounded-xl p-12 text-center">
                    <i class="fas fa-search text-app-text-secondary text-5xl mb-4 opacity-30"></i>
                    <h3 class="text-xl font-semibold mb-2">No Matching Trades</h3>
                    <p class="text-app-text-secondary">Try adjusting your filters to see more results.</p>
                    <button id="clear-filters"
                        class="mt-4 px-4 py-2 bg-app-accent hover:bg-app-accent-hover text-white rounded-lg transition-colors">
                        Clear Filters
                    </button>
                </div>

                <!-- Pagination -->
                <div class="flex justify-between items-center mt-6">
                    <div class="text-sm text-app-text-secondary">
                        Showing <span id="showing-count"><?= count($trades) ?></span> of <span
                            id="total-count"><?= count($trades) ?></span> trades
                    </div>

                    <div class="flex gap-2" id="pagination-container">
                        <button
                            class="pagination-button w-9 h-9 rounded-lg flex items-center justify-center text-app-text-secondary"
                            id="prev-page" disabled>
                            <i class="fas fa-chevron-left"></i>
                        </button>
                        <button
                            class="pagination-button pagination-active w-9 h-9 rounded-lg flex items-center justify-center"
                            data-page="1">
                            1
                        </button>
                        <button
                            class="pagination-button w-9 h-9 rounded-lg flex items-center justify-center text-app-text-secondary"
                            id="next-page">
                            <i class="fas fa-chevron-right"></i>
                        </button>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <?php require_once __DIR__ . '/../footer.php'; ?>


    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Variables
            const tradesTable = document.getElementById('trades-table');
            const tradesBody = document.getElementById('trades-body');
            const tradesContainer = document.getElementById('trades-container');
            const tradesLoading = document.getElementById('trades-loading');
            const noResults = document.getElementById('no-results');
            const searchInput = document.getElementById('search-input');
            const filterButton = document.getElementById('filter-button');
            const filterDropdown = document.getElementById('filter-dropdown');
            const exportButton = document.getElementById('export-button');
            const exportDropdown = document.getElementById('export-dropdown');
            const refreshButton = document.getElementById('refresh-button');
            const filterBuy = document.getElementById('filter-buy');
            const filterSell = document.getElementById('filter-sell');
            const filterCrypto = document.getElementById('filter-crypto');
            const filterDatePreset = document.getElementById('filter-date-preset');
            const customDateRange = document.getElementById('custom-date-range');
            const dateFrom = document.getElementById('date-from');
            const dateTo = document.getElementById('date-to');
            const amountMin = document.getElementById('amount-min');
            const amountMax = document.getElementById('amount-max');
            const resetFilters = document.getElementById('reset-filters');
            const applyFilters = document.getElementById('apply-filters');
            const activeFilters = document.getElementById('active-filters');
            const filterBadges = document.getElementById('filter-badges');
            const clearAllFilters = document.getElementById('clear-all-filters');
            const clearFilters = document.getElementById('clear-filters');
            const showingCount = document.getElementById('showing-count');
            const totalCount = document.getElementById('total-count');
            const paginationContainer = document.getElementById('pagination-container');
            const prevPage = document.getElementById('prev-page');
            const nextPage = document.getElementById('next-page');

            // État
            let allTrades = [];
            let filteredTrades = [];
            let currentSort = { column: 'date', direction: 'desc' };
            let currentPage = 1;
            let itemsPerPage = 10;

            // Initialiser
            if (tradesBody) {
                // Récupérer tous les trades du DOM
                const tradeRows = tradesBody.querySelectorAll('.trade-row');
                tradeRows.forEach(row => {
                    allTrades.push({
                        element: row,
                        id: parseInt(row.dataset.id),
                        crypto: row.dataset.crypto,
                        type: row.dataset.type,
                        amount: parseFloat(row.dataset.amount),
                        price: parseFloat(row.dataset.price),
                        total: parseFloat(row.dataset.total),
                        date: row.dataset.date
                    });
                });

                filteredTrades = [...allTrades];

                // Initialiser le tri
                initSorting();

                // Initialiser la pagination
                updatePagination();
            }

            // Bascule du menu déroulant de filtre
            if (filterButton && filterDropdown) {
                filterButton.addEventListener('click', (e) => {
                    e.stopPropagation();
                    filterDropdown.classList.toggle('hidden');
                    if (exportDropdown) exportDropdown.classList.add('hidden');
                });
            }

            // Bascule du menu déroulant d'export
            if (exportButton && exportDropdown) {
                exportButton.addEventListener('click', (e) => {
                    e.stopPropagation();
                    exportDropdown.classList.toggle('hidden');
                    if (filterDropdown) filterDropdown.classList.add('hidden');
                });
            }

            // Fermer les menus déroulants lors d'un clic à l'extérieur
            document.addEventListener('click', (e) => {
                if (filterDropdown && !filterButton.contains(e.target) && !filterDropdown.contains(e.target)) {
                    filterDropdown.classList.add('hidden');
                }

                if (exportDropdown && !exportButton.contains(e.target) && !exportDropdown.contains(e.target)) {
                    exportDropdown.classList.add('hidden');
                }
            });

            // Changement de préréglage de la plage de dates
            if (filterDatePreset && customDateRange) {
                filterDatePreset.addEventListener('change', () => {
                    if (filterDatePreset.value === 'custom') {
                        customDateRange.classList.remove('hidden');
                    } else {
                        customDateRange.classList.add('hidden');
                    }
                });
            }

            // Appliquer les filtres
            if (applyFilters) {
                applyFilters.addEventListener('click', () => {
                    applyTradeFilters();
                    if (filterDropdown) filterDropdown.classList.add('hidden');
                });
            }

            // Réinitialiser les filtres
            if (resetFilters) {
                resetFilters.addEventListener('click', () => {
                    resetAllFilters();
                });
            }

            // Effacer tous les filtres
            if (clearAllFilters) {
                clearAllFilters.addEventListener('click', () => {
                    resetAllFilters();
                    applyTradeFilters();
                });
            }

            // Effacer les filtres depuis le message d'absence de résultats
            if (clearFilters) {
                clearFilters.addEventListener('click', () => {
                    resetAllFilters();
                    applyTradeFilters();
                });
            }

            // Champ de recherche
            if (searchInput) {
                searchInput.addEventListener('input', debounce(() => {
                    applyTradeFilters();
                }, 300));
            }

            // Bouton de rafraîchissement
            if (refreshButton) {
                refreshButton.addEventListener('click', () => {
                    const icon = refreshButton.querySelector('i');
                    icon.classList.add('fa-spin');

                    // Simuler le chargement
                    if (tradesContainer) tradesContainer.classList.add('hidden');
                    if (tradesLoading) tradesLoading.classList.remove('hidden');

                    setTimeout(() => {
                        if (tradesContainer) tradesContainer.classList.remove('hidden');
                        if (tradesLoading) tradesLoading.classList.add('hidden');
                        icon.classList.remove('fa-spin');
                        resetAllFilters();
                        applyTradeFilters();
                    }, 1000);
                });
            }

            // Gestionnaires d'export
            if (document.getElementById('export-csv')) {
                document.getElementById('export-csv').addEventListener('click', (e) => {
                    e.preventDefault();
                    exportData('csv');
                });
            }

            if (document.getElementById('export-excel')) {
                document.getElementById('export-excel').addEventListener('click', (e) => {
                    e.preventDefault();
                    exportData('excel');
                });
            }

            if (document.getElementById('export-pdf')) {
                document.getElementById('export-pdf').addEventListener('click', (e) => {
                    e.preventDefault();
                    exportData('pdf');
                });
            }

            // Gestionnaires de pagination
            if (prevPage) {
                prevPage.addEventListener('click', () => {
                    if (currentPage > 1) {
                        currentPage--;
                        updatePagination();
                        renderTrades();
                    }
                });
            }

            if (nextPage) {
                nextPage.addEventListener('click', () => {
                    const totalPages = Math.ceil(filteredTrades.length / itemsPerPage);
                    if (currentPage < totalPages) {
                        currentPage++;
                        updatePagination();
                        renderTrades();
                    }
                });
            }
            
            // Fonctions
            function initSorting() {
                const headers = tradesTable.querySelectorAll('th[data-sort]');

                headers.forEach(header => {
                    header.addEventListener('click', () => {
                        const column = header.dataset.sort;

                        // Inverser la direction si même colonne, sinon par défaut ascendant
                        if (currentSort.column === column) {
                            currentSort.direction = currentSort.direction === 'asc' ? 'desc' : 'asc';
                        } else {
                            currentSort.column = column;
                            currentSort.direction = 'asc';
                        }

                        // Mettre à jour l'UI
                        headers.forEach(h => {
                            h.classList.remove('sort-asc', 'text-app-accent');
                            if (h.dataset.sort === currentSort.column) {
                                h.classList.toggle('sort-asc', currentSort.direction === 'asc');
                                h.classList.add('text-app-accent');
                            }
                        });

                        // Trier et afficher
                        sortTrades();
                        renderTrades();
                    });
                });
            }

            function sortTrades() {
                filteredTrades.sort((a, b) => {
                    let valueA = a[currentSort.column];
                    let valueB = b[currentSort.column];

                    // Gérer différents types de données
                    if (typeof valueA === 'string') {
                        valueA = valueA.toLowerCase();
                        valueB = valueB.toLowerCase();
                    }

                    if (valueA < valueB) return currentSort.direction === 'asc' ? -1 : 1;
                    if (valueA > valueB) return currentSort.direction === 'asc' ? 1 : -1;
                    return 0;
                });
            }

            function applyTradeFilters() {
                // Commencer avec tous les trades
                filteredTrades = [...allTrades];

                // Filtre de recherche
                if (searchInput && searchInput.value.trim() !== '') {
                    const searchTerm = searchInput.value.trim().toLowerCase();
                    filteredTrades = filteredTrades.filter(trade =>
                        trade.id.toString().includes(searchTerm) ||
                        trade.crypto.toLowerCase().includes(searchTerm) ||
                        trade.type.toLowerCase().includes(searchTerm)
                    );

                    addFilterBadge('search', `Search: "${searchInput.value.trim()}"`, () => {
                        searchInput.value = '';
                        applyTradeFilters();
                    });
                } else {
                    removeFilterBadge('search');
                }

                // Filtre de type
                if (filterBuy && filterSell) {
                    const buyChecked = filterBuy.checked;
                    const sellChecked = filterSell.checked;

                    if (buyChecked && !sellChecked) {
                        filteredTrades = filteredTrades.filter(trade => trade.type === 'buy');
                        addFilterBadge('type', 'Type: Buy', () => {
                            filterBuy.checked = true;
                            filterSell.checked = true;
                            applyTradeFilters();
                        });
                    } else if (!buyChecked && sellChecked) {
                        filteredTrades = filteredTrades.filter(trade => trade.type === 'sell');
                        addFilterBadge('type', 'Type: Sell', () => {
                            filterBuy.checked = true;
                            filterSell.checked = true;
                            applyTradeFilters();
                        });
                    } else if (!buyChecked && !sellChecked) {
                        // Aucun trade ne correspond
                        filteredTrades = [];
                        addFilterBadge('type', 'Type: None', () => {
                            filterBuy.checked = true;
                            filterSell.checked = true;
                            applyTradeFilters();
                        });
                    } else {
                        removeFilterBadge('type');
                    }
                }

                // Filtre Crypto
                if (filterCrypto && filterCrypto.value) {
                    filteredTrades = filteredTrades.filter(trade =>
                        trade.crypto === filterCrypto.value
                    );

                    addFilterBadge('crypto', `Crypto: ${filterCrypto.value}`, () => {
                        filterCrypto.value = '';
                        applyTradeFilters();
                    });
                } else {
                    removeFilterBadge('crypto');
                }

                // Filtre de plage de dates
                if (filterDatePreset && filterDatePreset.value !== 'all') {
                    let fromDate = null;
                    let toDate = new Date();
                    toDate.setHours(23, 59, 59, 999);

                    if (filterDatePreset.value === 'today') {
                        fromDate = new Date();
                        fromDate.setHours(0, 0, 0, 0);
                        addFilterBadge('date', 'Date: Today', () => {
                            filterDatePreset.value = 'all';
                            applyTradeFilters();
                        });
                    } else if (filterDatePreset.value === 'week') {
                        fromDate = new Date();
                        fromDate.setDate(fromDate.getDate() - 7);
                        addFilterBadge('date', 'Date: Last 7 days', () => {
                            filterDatePreset.value = 'all';
                            applyTradeFilters();
                        });
                    } else if (filterDatePreset.value === 'month') {
                        fromDate = new Date();
                        fromDate.setDate(fromDate.getDate() - 30);
                        addFilterBadge('date', 'Date: Last 30 days', () => {
                            filterDatePreset.value = 'all';
                            applyTradeFilters();
                        });
                    } else if (filterDatePreset.value === 'quarter') {
                        fromDate = new Date();
                        fromDate.setDate(fromDate.getDate() - 90);
                        addFilterBadge('date', 'Date: Last 90 days', () => {
                            filterDatePreset.value = 'all';
                            applyTradeFilters();
                        });
                    } else if (filterDatePreset.value === 'custom' && dateFrom.value && dateTo.value) {
                        fromDate = new Date(dateFrom.value);
                        toDate = new Date(dateTo.value);
                        toDate.setHours(23, 59, 59, 999);

                        addFilterBadge('date', `Date: ${dateFrom.value} to ${dateTo.value}`, () => {
                            filterDatePreset.value = 'all';
                            dateFrom.value = '';
                            dateTo.value = '';
                            applyTradeFilters();
                        });
                    }

                    if (fromDate) {
                        filteredTrades = filteredTrades.filter(trade => {
                            const tradeDate = new Date(trade.date);
                            return tradeDate >= fromDate && tradeDate <= toDate;
                        });
                    }
                } else {
                    removeFilterBadge('date');
                }

                // Filtre de plage de montant
                if ((amountMin && amountMin.value) || (amountMax && amountMax.value)) {
                    const min = amountMin.value ? parseFloat(amountMin.value) : 0;
                    const max = amountMax.value ? parseFloat(amountMax.value) : Infinity;

                    filteredTrades = filteredTrades.filter(trade =>
                        trade.amount >= min && trade.amount <= max
                    );

                    let rangeText = '';
                    if (min > 0 && max < Infinity) {
                        rangeText = `Amount: ${min} to ${max}`;
                    } else if (min > 0) {
                        rangeText = `Amount: ≥ ${min}`;
                    } else if (max < Infinity) {
                        rangeText = `Amount: ≤ ${max}`;
                    }

                    addFilterBadge('amount', rangeText, () => {
                        amountMin.value = '';
                        amountMax.value = '';
                        applyTradeFilters();
                    });
                } else {
                    removeFilterBadge('amount');
                }

                // Afficher/masquer la section des filtres actifs
                if (filterBadges.children.length > 0) {
                    activeFilters.classList.remove('hidden');
                } else {
                    activeFilters.classList.add('hidden');
                }

                // Trier les trades filtrés
                sortTrades();

                // Réinitialiser à la première page
                currentPage = 1;

                // Mettre à jour la pagination
                updatePagination();

                // Afficher les trades filtrés
                renderTrades();
            }

            function renderTrades() {
                if (!tradesBody) return;

                // Effacer le tableau
                tradesBody.innerHTML = '';

                // Calculer la pagination
                const startIndex = (currentPage - 1) * itemsPerPage;
                const endIndex = Math.min(startIndex + itemsPerPage, filteredTrades.length);
                const pageTrades = filteredTrades.slice(startIndex, endIndex);

                // Update counts
                // Mettre à jour les comptes
                if (showingCount) showingCount.textContent = pageTrades.length;
                if (totalCount) totalCount.textContent = filteredTrades.length;

                // Afficher le message d'absence de résultats si nécessaire
                if (filteredTrades.length === 0) {
                    if (tradesContainer) tradesContainer.classList.add('hidden');
                    if (noResults) noResults.classList.remove('hidden');
                } else {
                    if (tradesContainer) tradesContainer.classList.remove('hidden');
                    if (noResults) noResults.classList.add('hidden');

                    // Ajouter les trades filtrés au tableau
                    pageTrades.forEach((trade, index) => {
                        const rowClass = index % 2 === 0 ? 'bg-app-card' : 'bg-app-card-hover';
                        tradesBody.appendChild(trade.element.cloneNode(true));
                    });

                    // Rajouter les effets de survol
                    const tradeRows = tradesBody.querySelectorAll('.trade-row');
                    tradeRows.forEach(row => {
                        row.addEventListener('mouseenter', () => {
                            row.classList.add('bg-app-accent/5');
                        });
                        row.addEventListener('mouseleave', () => {
                            row.classList.remove('bg-app-accent/5');
                        });
                    });
                }
            }

            function updatePagination() {
                if (!paginationContainer) return;

                const totalPages = Math.ceil(filteredTrades.length / itemsPerPage);

                // Activer/désactiver les boutons précédent/suivant
                if (prevPage) prevPage.disabled = currentPage <= 1;
                if (nextPage) nextPage.disabled = currentPage >= totalPages;

                // Effacer les boutons de page existants
                const pageButtons = paginationContainer.querySelectorAll('[data-page]');
                pageButtons.forEach(btn => {
                    if (btn !== prevPage && btn !== nextPage) {
                        btn.remove();
                    }
                });

                // Ajouter les boutons de page
                if (totalPages <= 5) {
                    // Afficher toutes les pages
                    for (let i = 1; i <= totalPages; i++) {
                        addPageButton(i);
                    }
                } else {
                    // Afficher la première, la dernière et les pages autour de la page courante
                    addPageButton(1);

                    if (currentPage > 3) {
                        addEllipsis();
                    }

                    // Pages autour de la page courante
                    const start = Math.max(2, currentPage - 1);
                    const end = Math.min(totalPages - 1, currentPage + 1);

                    for (let i = start; i <= end; i++) {
                        addPageButton(i);
                    }

                    if (currentPage < totalPages - 2) {
                        addEllipsis();
                    }

                    if (totalPages > 1) {
                        addPageButton(totalPages);
                    }
                }
            }

            function addPageButton(pageNum) {
                const button = document.createElement('button');
                button.className = `pagination-button w-9 h-9 rounded-lg flex items-center justify-center ${currentPage === pageNum ? 'pagination-active' : 'text-app-text-secondary'}`;
                button.textContent = pageNum;
                button.dataset.page = pageNum;

                button.addEventListener('click', () => {
                    currentPage = pageNum;
                    updatePagination();
                    renderTrades();
                });

                // Insérer avant le bouton suivant
                if (nextPage) {
                    paginationContainer.insertBefore(button, nextPage);
                } else {
                    paginationContainer.appendChild(button);
                }
            }

            function addEllipsis() {
                const ellipsis = document.createElement('span');
                ellipsis.className = 'w-9 h-9 flex items-center justify-center text-app-text-secondary';
                ellipsis.textContent = '...';

                // Insérer avant le bouton suivant
                if (nextPage) {
                    paginationContainer.insertBefore(ellipsis, nextPage);
                } else {
                    paginationContainer.appendChild(ellipsis);
                }
            }

            function addFilterBadge(id, text, onRemove) {
                // Supprimer le badge existant avec le même ID
                removeFilterBadge(id);

                // Créer un nouveau badge
                const badge = document.createElement('div');
                badge.className = 'px-2 py-1 bg-app-accent/10 text-app-accent rounded-lg text-xs flex items-center';
                badge.dataset.filterId = id;

                badge.innerHTML = `
                    <span>${text}</span>
                    <button class="ml-2 text-app-accent hover:text-app-accent-hover">
                        <i class="fas fa-times"></i>
                    </button>
                `;

                const removeButton = badge.querySelector('button');
                removeButton.addEventListener('click', () => {
                    badge.remove();
                    onRemove();
                });

                filterBadges.appendChild(badge);
            }

            function removeFilterBadge(id) {
                const existingBadge = filterBadges.querySelector(`[data-filter-id="${id}"]`);
                if (existingBadge) {
                    existingBadge.remove();
                }
            }

            function resetAllFilters() {
                if (searchInput) searchInput.value = '';
                if (filterBuy) filterBuy.checked = true;
                if (filterSell) filterSell.checked = true;
                if (filterCrypto) filterCrypto.value = '';
                if (filterDatePreset) filterDatePreset.value = 'all';
                if (customDateRange) customDateRange.classList.add('hidden');
                if (dateFrom) dateFrom.value = '';
                if (dateTo) dateTo.value = '';
                if (amountMin) amountMin.value = '';
                if (amountMax) amountMax.value = '';

                // Effacer les badges de filtre
                if (filterBadges) filterBadges.innerHTML = '';
                if (activeFilters) activeFilters.classList.add('hidden');
            }

            function exportData(format) {

                const notification = document.createElement('div');
                notification.className = 'fixed bottom-4 right-4 bg-app-green/90 text-white px-4 py-3 rounded-lg shadow-lg z-50 animate-fade-in';
                notification.innerHTML = `
                    <div class="flex items-center">
                        <i class="fas fa-check-circle mr-3"></i>
                        <div>
                            <p class="font-medium">Export Started</p>
                            <p class="text-sm">Your ${format.toUpperCase()} export is being prepared.</p>
                        </div>
                    </div>
                `;

                document.body.appendChild(notification);

                setTimeout(() => {
                    notification.classList.add('animate-fade-out');
                    setTimeout(() => {
                        notification.remove();
                    }, 500);
                }, 3000);

                if (exportDropdown) exportDropdown.classList.add('hidden');
            }

            function debounce(func, wait) {
                let timeout;
                return function () {
                    const context = this;
                    const args = arguments;
                    clearTimeout(timeout);
                    timeout = setTimeout(() => {
                        func.apply(context, args);
                    }, wait);
                };
            }
        });
    </script>
</body>

</html>