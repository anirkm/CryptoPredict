<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CryptoPredict · Cryptocurrencies</title>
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

        .crypto-card {
            transition: all 0.3s ease;
        }

        .crypto-card:hover {
            transform: translateY(-4px);
        }

        .sparkline {
            height: 40px;
            width: 120px;
        }

        .price-up {
            color: #10B981;
            background: rgba(16, 185, 129, 0.1);
        }

        .price-down {
            color: #EF4444;
            background: rgba(239, 68, 68, 0.1);
        }

        .crypto-logo {
            width: 40px;
            height: 40px;
            object-fit: cover;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.05);
            padding: 2px;
        }

        .grid-view {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 1.5rem;
        }

        #market-chart {
            min-height: 240px;
        }
        
        .sort-indicator {
            display: inline-block;
            vertical-align: middle;
            margin-left: 4px;
        }
    
        .shimmer-bg {
            background: linear-gradient(90deg, #0A0A0A, #12121A, #0A0A0A);
            background-size: 200% 100%;
            animation: shimmer 1.5s infinite;
        }
        
        @keyframes shimmer {
            0% { background-position: -100% 0; }
            100% { background-position: 100% 0; }
        }
    </style>
</head>

<body class="font-sans antialiased tracking-tight min-h-screen bg-app-bg text-app-text">
    <?php include __DIR__ . '/../header.php'; ?>

    <div class="min-h-screen pt-[var(--header-height)]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 md:py-0 md:pb-12 space-y-8 md:space-y-10">
            
            <!-- En-tête -->
            <div class="flex flex-col md:flex-row md:items-end md:justify-between mb-8 animate-fade-in">
                <div class="space-y-2 mb-6 md:mb-0">
                    <h1 class="text-4xl md:text-5xl font-bold tracking-tight gradient-text">Cryptocurrencies</h1>
                    <p class="text-app-text-secondary text-base font-light">Explore the latest market data and trends. <span class="text-app-accent">Data updated daily.</span></p>
                </div>
                
                <!-- Aperçu du marché -->
                <div class="card p-5 hover:shadow-glow">
                    <div class="text-xs text-app-text-secondary uppercase tracking-widest mb-1.5 font-medium">Market Cap</div>
                    <div class="text-2xl md:text-3xl font-semibold gradient-text">
                        <?php if ($totalMarketCap > 0): ?>
                            <?php 
                                $displayCap = $totalMarketCap;
                            ?>
                            $<?= number_format($displayCap, 2); ?>B
                        <?php else: ?>
                            <span class="text-app-text-secondary text-lg">No data</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <!-- Résumé du graphique du marché -->
            <div class="card p-6 animate-fade-in delay-100">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-6 gap-4">
                    <div>
                        <h2 class="text-lg font-medium text-white">Market Summary</h2>
                        <p class="text-app-text-secondary text-sm font-light mt-0.5">
                            <?= isset($_GET['days']) ? ($_GET['days'] == 1 ? 'Daily' : ($_GET['days'] == 7 ? 'Weekly' : ($_GET['days'] == 30 ? 'Monthly' : 'Yearly'))) : 'Weekly' ?> market volume
                        </p>
                    </div>
                    <div class="flex space-x-1 bg-app-bg p-1 rounded-full">
                        <a href="?days=1<?= isset($_GET['sort']) ? '&sort='.$_GET['sort'] : '' ?><?= isset($_GET['order']) ? '&order='.$_GET['order'] : '' ?>" 
                           class="px-3 py-1.5 rounded-full text-xs font-medium <?= (isset($_GET['days']) && $_GET['days'] == 1) ? 'text-white bg-app-accent' : 'text-app-text-secondary hover:text-white transition-colors' ?>">1D</a>
                        <a href="?days=7<?= isset($_GET['sort']) ? '&sort='.$_GET['sort'] : '' ?><?= isset($_GET['order']) ? '&order='.$_GET['order'] : '' ?>" 
                           class="px-3 py-1.5 rounded-full text-xs font-medium <?= (!isset($_GET['days']) || $_GET['days'] == 7) ? 'text-white bg-app-accent' : 'text-app-text-secondary hover:text-white transition-colors' ?>">1W</a>
                        <a href="?days=30<?= isset($_GET['sort']) ? '&sort='.$_GET['sort'] : '' ?><?= isset($_GET['order']) ? '&order='.$_GET['order'] : '' ?>" 
                           class="px-3 py-1.5 rounded-full text-xs font-medium <?= (isset($_GET['days']) && $_GET['days'] == 30) ? 'text-white bg-app-accent' : 'text-app-text-secondary hover:text-white transition-colors' ?>">1M</a>
                        <a href="?days=365<?= isset($_GET['sort']) ? '&sort='.$_GET['sort'] : '' ?><?= isset($_GET['order']) ? '&order='.$_GET['order'] : '' ?>" 
                           class="px-3 py-1.5 rounded-full text-xs font-medium <?= (isset($_GET['days']) && $_GET['days'] == 365) ? 'text-white bg-app-accent' : 'text-app-text-secondary hover:text-white transition-colors' ?>">1Y</a>
                    </div>
                </div>

                <?php if (!empty($marketCapValues)): ?>
                    <div id="market-chart"></div>
                <?php else: ?>
                    <!-- Afficher un message lorsqu'aucune donnée n'est disponible -->
                    <div class="flex flex-col items-center justify-center p-10 text-center">
                        <i class="fas fa-chart-line text-app-text-secondary text-4xl mb-4"></i>
                        <h3 class="text-lg font-medium mb-2">No market data available</h3>
                        <p class="text-app-text-secondary max-w-md">
                            There is no market data available for the selected time period. Please try a different period or check back later.
                        </p>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Ajouter un bandeau d'information après la section Résumé du graphique du marché -->
            <div class="card p-4 bg-app-bg/50 border-l-4 border-app-accent animate-fade-in delay-200 mb-4">
                <div class="flex items-center">
                    <i class="fas fa-info-circle text-app-accent mr-3 text-lg"></i>
                    <p class="text-sm text-app-text-secondary">
                        <span class="font-medium text-white">Note:</span> All cryptocurrency prices, market caps, and volumes are updated once per day. Historical data is available for analysis.
                    </p>
                </div>
            </div>

            <!-- Recherche et filtres -->
            <div class="flex flex-col md:flex-row space-y-4 md:space-y-0 md:space-x-4 md:items-center justify-between animate-fade-in delay-200">
                <div class="relative flex-grow max-w-md">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-search text-app-text-secondary"></i>
                    </div>
                    <input type="text" id="crypto-search" 
                        class="bg-app-card border border-app-border rounded-lg py-3 pl-10 pr-4 w-full text-sm placeholder:text-app-text-secondary focus:ring-2 focus:ring-app-accent focus:border-transparent outline-none" 
                        placeholder="Search cryptocurrencies...">
                </div>
                
                <div class="flex items-center space-x-4">
                    <div class="flex items-center space-x-2">
                        <span class="text-sm text-app-text-secondary">View:</span>
                        <button id="grid-view-btn" class="p-2 rounded-md bg-app-accent text-white">
                            <i class="fas fa-th-large"></i>
                        </button>
                        <button id="list-view-btn" class="p-2 rounded-md bg-app-card text-app-text-secondary hover:bg-app-card-hover hover:text-white transition-colors">
                            <i class="fas fa-list"></i>
                        </button>
                    </div>
                    
                    <div class="relative">
                        <select id="sort-select" class="appearance-none bg-app-card border border-app-border rounded-lg py-2 pl-4 pr-10 text-sm focus:ring-2 focus:ring-app-accent focus:border-transparent outline-none">
                            <option value="market_cap" <?= $sorting['sortBy'] === 'market_cap' ? 'selected' : '' ?>>Sort by Market Cap</option>
                            <option value="price" <?= $sorting['sortBy'] === 'price' ? 'selected' : '' ?>>Sort by Price</option>
                            <option value="price_change_24h" <?= $sorting['sortBy'] === 'price_change_24h' ? 'selected' : '' ?>>Sort by 24h Change</option>
                            <option value="volume_24h" <?= $sorting['sortBy'] === 'volume_24h' ? 'selected' : '' ?>>Sort by Volume</option>
                            <option value="mapped_instrument" <?= $sorting['sortBy'] === 'mapped_instrument' ? 'selected' : '' ?>>Sort by Name</option>
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-app-text-secondary">
                            <i class="fas fa-chevron-down text-xs"></i>
                        </div>
                    </div>
                    
                    <button id="sort-order-btn" class="p-2 rounded-md bg-app-card text-app-text-secondary hover:bg-app-card-hover hover:text-white transition-colors">
                        <i class="fas fa-<?= $sorting['sortOrder'] === 'DESC' ? 'sort-amount-down' : 'sort-amount-up' ?>"></i>
                    </button>
                </div>
            </div>

            <!-- Liste de cryptomonnaies - Vue en grille -->
            <div id="crypto-grid" class="grid-view animate-fade-in delay-300">
                <?php if (!empty($cryptos)): ?>
                    <?php foreach ($cryptos as $index => $crypto): ?>
                        <?php 
                            $isUp = isset($crypto['price_change_percentage_24h']) && $crypto['price_change_percentage_24h'] >= 0;
                            $delay = ($index % 9) * 100;
                        ?>
                        <div class="card crypto-card p-6 animate-fade-in" style="animation-delay: <?= $delay ?>ms;">
                            <div class="flex justify-between items-start mb-4">
                                <div class="flex items-center">
                                    <?php if (!empty($crypto['image_url'])): ?>
                                        <img src="<?= htmlspecialchars($crypto['image_url']); ?>" alt="<?= htmlspecialchars($crypto['mapped_instrument']); ?>" class="crypto-logo mr-3">
                                    <?php else: ?>
                                        <div class="crypto-logo flex items-center justify-center mr-3 bg-app-accent/10">
                                            <i class="fas fa-coins text-app-accent"></i>
                                        </div>
                                    <?php endif; ?>
                                    <div>
                                        <h3 class="font-semibold"><?= htmlspecialchars($crypto['mapped_instrument']); ?></h3>
                                        <p class="text-xs text-app-text-secondary"><?= htmlspecialchars($crypto['base_quote']); ?></p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mt-2">
                                <div class="flex justify-between items-baseline">
                                    <span class="text-xl font-semibold">
                                        <?php if (isset($crypto['price'])): ?>
                                            $<?= number_format($crypto['price'], 2); ?>
                                        <?php else: ?>
                                            <span class="text-app-text-secondary">No data</span>
                                        <?php endif; ?>
                                    </span>
                                    <?php if (isset($crypto['price_change_percentage_24h'])): ?>
                                        <span class="px-2 py-1 rounded-full text-xs font-medium <?= $isUp ? 'price-up' : 'price-down' ?>">
                                            <?= $isUp ? '+' : '' ?><?= number_format($crypto['price_change_percentage_24h'], 2); ?>%
                                        </span>
                                    <?php else: ?>
                                        <span class="px-2 py-1 rounded-full text-xs font-medium text-app-text-secondary bg-app-card">
                                            N/A
                                        </span>
                                    <?php endif; ?>
                                </div>
                                <div class="sparkline mt-3" id="spark-<?= $index ?>"></div>
                            </div>
                            
                            <div class="mt-4 pt-4 border-t border-app-border">
                                <div class="grid grid-cols-2 gap-2 text-xs">
                                    <div>
                                        <p class="text-app-text-secondary">Market Cap</p>
                                        <?php if (isset($crypto['market_cap'])): ?>
                                            <p class="font-medium">$<?= number_format($crypto['market_cap'] / 1e9, 2); ?>B</p>
                                        <?php else: ?>
                                            <p class="font-medium text-app-text-secondary">No data</p>
                                        <?php endif; ?>
                                    </div>
                                    <div>
                                        <p class="text-app-text-secondary">Volume</p>
                                        <?php if (isset($crypto['volume_24h'])): ?>
                                            <p class="font-medium">$<?= number_format($crypto['volume_24h'] / 1000000, 2); ?>M</p>
                                        <?php else: ?>
                                            <p class="font-medium text-app-text-secondary">No data</p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            
                            <a href="/users/crypto/detail?symbol=<?= urlencode($crypto['mapped_instrument']); ?>" 
                               class="mt-4 block text-center py-2 rounded-lg border border-app-accent text-app-accent hover:bg-app-accent hover:text-white transition-colors text-sm font-medium">
                                View Details
                            </a>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-span-full card p-8 text-center">
                        <i class="fas fa-search text-3xl text-app-text-secondary mb-4"></i>
                        <h3 class="text-xl font-medium mb-2">No cryptocurrencies found</h3>
                        <p class="text-app-text-secondary">Try adjusting your search parameters</p>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- Liste de cryptomonnaies - Vue tableau -->
            <div id="crypto-table" class="hidden animate-fade-in delay-300">
                <div class="card overflow-hidden shadow-card">
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="text-xs text-app-text-secondary uppercase border-b border-app-border">
                                    <th class="py-4 px-6 text-left">#</th>
                                    <th class="py-4 px-6 text-left">
                                        <a href="?sort=mapped_instrument&order=<?= ($sorting['sortBy'] === 'mapped_instrument' && $sorting['sortOrder'] === 'ASC') ? 'DESC' : 'ASC' ?>" 
                                           class="hover:text-white transition-colors flex items-center">
                                           Asset
                                           <?php if ($sorting['sortBy'] === 'mapped_instrument'): ?>
                                               <span class="sort-indicator">
                                                   <i class="fas fa-caret-<?= $sorting['sortOrder'] === 'ASC' ? 'up' : 'down' ?>"></i>
                                               </span>
                                           <?php endif; ?>
                                        </a>
                                    </th>
                                    <th class="py-4 px-6 text-right">
                                        <a href="?sort=price&order=<?= ($sorting['sortBy'] === 'price' && $sorting['sortOrder'] === 'ASC') ? 'DESC' : 'ASC' ?>" 
                                           class="hover:text-white transition-colors flex items-center justify-end">
                                           Price
                                           <?php if ($sorting['sortBy'] === 'price'): ?>
                                               <span class="sort-indicator">
                                                   <i class="fas fa-caret-<?= $sorting['sortOrder'] === 'ASC' ? 'up' : 'down' ?>"></i>
                                               </span>
                                           <?php endif; ?>
                                        </a>
                                    </th>
                                    <th class="py-4 px-6 text-right">
                                        <a href="?sort=price_change_24h&order=<?= ($sorting['sortBy'] === 'price_change_24h' && $sorting['sortOrder'] === 'ASC') ? 'DESC' : 'ASC' ?>" 
                                           class="hover:text-white transition-colors flex items-center justify-end">
                                           Daily Change
                                           <?php if ($sorting['sortBy'] === 'price_change_24h'): ?>
                                               <span class="sort-indicator">
                                                   <i class="fas fa-caret-<?= $sorting['sortOrder'] === 'ASC' ? 'up' : 'down' ?>"></i>
                                               </span>
                                           <?php endif; ?>
                                        </a>
                                    </th>
                                    <th class="py-4 px-6 text-right">
                                        <a href="?sort=market_cap&order=<?= ($sorting['sortBy'] === 'market_cap' && $sorting['sortOrder'] === 'ASC') ? 'DESC' : 'ASC' ?>" 
                                           class="hover:text-white transition-colors flex items-center justify-end">
                                           Market Cap
                                           <?php if ($sorting['sortBy'] === 'market_cap'): ?>
                                               <span class="sort-indicator">
                                                   <i class="fas fa-caret-<?= $sorting['sortOrder'] === 'ASC' ? 'up' : 'down' ?>"></i>
                                               </span>
                                           <?php endif; ?>
                                        </a>
                                    </th>
                                    <th class="py-4 px-6 text-right">
                                        <a href="?sort=volume_24h&order=<?= ($sorting['sortBy'] === 'volume_24h' && $sorting['sortOrder'] === 'ASC') ? 'DESC' : 'ASC' ?>" 
                                           class="hover:text-white transition-colors flex items-center justify-end">
                                           Volume
                                           <?php if ($sorting['sortBy'] === 'volume_24h'): ?>
                                               <span class="sort-indicator">
                                                   <i class="fas fa-caret-<?= $sorting['sortOrder'] === 'ASC' ? 'up' : 'down' ?>"></i>
                                               </span>
                                           <?php endif; ?>
                                        </a>
                                    </th>
                                    <th class="py-4 px-6 text-center">Chart</th>
                                    <th class="py-4 px-6 text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-app-border">
                                <?php if (!empty($cryptos)): ?>
                                    <?php foreach ($cryptos as $index => $crypto): ?>
                                        <?php 
                                            $isUp = isset($crypto['price_change_percentage_24h']) && $crypto['price_change_percentage_24h'] >= 0;
                                        ?>
                                        <tr class="hover:bg-app-card-hover transition-colors">
                                            <td class="py-4 px-6 text-left"><?= ($pagination['page'] - 1) * $pagination['limit'] + $index + 1; ?></td>
                                            <td class="py-4 px-6 text-left">
                                                <div class="flex items-center">
                                                    <?php if (!empty($crypto['image_url'])): ?>
                                                        <img src="<?= htmlspecialchars($crypto['image_url']); ?>" alt="<?= htmlspecialchars($crypto['mapped_instrument']); ?>" class="w-8 h-8 rounded-full mr-3">
                                                    <?php else: ?>
                                                        <div class="w-8 h-8 rounded-full bg-app-accent/10 flex items-center justify-center mr-3">
                                                            <i class="fas fa-coins text-app-accent"></i>
                                                        </div>
                                                    <?php endif; ?>
                                                    <div>
                                                        <p class="font-medium"><?= htmlspecialchars($crypto['mapped_instrument']); ?></p>
                                                        <p class="text-xs text-app-text-secondary"><?= htmlspecialchars($crypto['base_quote']); ?></p>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="py-4 px-6 text-right font-medium">
                                                <?php if (isset($crypto['price'])): ?>
                                                    $<?= number_format($crypto['price'], 2); ?>
                                                <?php else: ?>
                                                    <span class="text-app-text-secondary">No data</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="py-4 px-6 text-right">
                                                <?php if (isset($crypto['price_change_percentage_24h'])): ?>
                                                    <span class="px-2 py-1 rounded-full text-xs font-medium <?= $isUp ? 'price-up' : 'price-down' ?>">
                                                        <?= $isUp ? '+' : '' ?><?= number_format($crypto['price_change_percentage_24h'], 2); ?>%
                                                    </span>
                                                <?php else: ?>
                                                    <span class="px-2 py-1 rounded-full text-xs font-medium text-app-text-secondary bg-app-card">
                                                        N/A
                                                    </span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="py-4 px-6 text-right">
                                                <?php if (isset($crypto['market_cap'])): ?>
                                                    <p class="font-medium">$<?= number_format($crypto['market_cap'] / 1e9, 2); ?>B</p>
                                                <?php else: ?>
                                                    <span class="text-app-text-secondary">No data</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="py-4 px-6 text-right">
                                                <?php if (isset($crypto['volume_24h'])): ?>
                                                    $<?= number_format($crypto['volume_24h'] / 1000000, 2); ?>M
                                                <?php else: ?>
                                                    <span class="text-app-text-secondary">No data</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="py-4 px-6">
                                                <div class="spark-table" id="spark-table-<?= $index ?>"></div>
                                            </td>
                                            <td class="py-4 px-6 text-center">
                                                <a href="/users/crypto/detail?symbol=<?= urlencode($crypto['mapped_instrument']); ?>"
                                                   class="px-4 py-1 rounded-lg border border-app-accent text-app-accent hover:bg-app-accent hover:text-white transition-colors text-sm">
                                                    Details
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="8" class="py-10 text-center text-app-text-secondary">
                                            No cryptocurrencies found
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Pagination -->
            <?php if ($pagination['totalPages'] > 1): ?>
                <div class="flex justify-center mt-8 animate-fade-in delay-400">
                    <nav class="flex items-center space-x-2">
                        <?php
                            $currentSort = "sort={$sorting['sortBy']}&order={$sorting['sortOrder']}";
                            $prevPage = max(1, $pagination['page'] - 1);
                            $nextPage = min($pagination['totalPages'], $pagination['page'] + 1);
                        ?>
                        <a href="?page=<?= $prevPage ?>&<?= $currentSort ?>" 
                           class="p-2 rounded-lg border border-app-border text-app-text-secondary hover:text-white hover:border-app-accent transition-colors <?= $pagination['page'] <= 1 ? 'opacity-50 pointer-events-none' : '' ?>">
                            <i class="fas fa-chevron-left"></i>
                        </a>
                        
                        <?php 
                            // Afficher les liens de pagination
                            $startPage = max(1, $pagination['page'] - 2);
                            $endPage = min($pagination['totalPages'], $pagination['page'] + 2);
                            
                            // Toujours afficher la première page
                            if ($startPage > 1) {
                                echo '<a href="?page=1&' . $currentSort . '" class="p-2 min-w-[40px] text-center rounded-lg border border-app-border text-app-text-secondary hover:text-white hover:border-app-accent transition-colors">1</a>';
                                
                                if ($startPage > 2) {
                                    echo '<span class="px-2 text-app-text-secondary">...</span>';
                                }
                            }
                            
                            // Afficher les numéros de pages
                            for ($i = $startPage; $i <= $endPage; $i++) {
                                $isActive = $i === $pagination['page'];
                                echo '<a href="?page=' . $i . '&' . $currentSort . '" class="p-2 min-w-[40px] text-center rounded-lg ' . 
                                    ($isActive ? 'bg-app-accent text-white' : 'border border-app-border text-app-text-secondary hover:text-white hover:border-app-accent transition-colors') . 
                                    '">' . $i . '</a>';
                            }
                            
                            // Toujours afficher la dernière page
                            if ($endPage < $pagination['totalPages']) {
                                if ($endPage < $pagination['totalPages'] - 1) {
                                    echo '<span class="px-2 text-app-text-secondary">...</span>';
                                }
                                
                                echo '<a href="?page=' . $pagination['totalPages'] . '&' . $currentSort . '" class="p-2 min-w-[40px] text-center rounded-lg border border-app-border text-app-text-secondary hover:text-white hover:border-app-accent transition-colors">' . $pagination['totalPages'] . '</a>';
                            }
                        ?>
                        
                        <a href="?page=<?= $nextPage ?>&<?= $currentSort ?>" 
                           class="p-2 rounded-lg border border-app-border text-app-text-secondary hover:text-white hover:border-app-accent transition-colors <?= $pagination['page'] >= $pagination['totalPages'] ? 'opacity-50 pointer-events-none' : '' ?>">
                            <i class="fas fa-chevron-right"></i>
                        </a>
                    </nav>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <?php include __DIR__ . '/../footer.php'; ?>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialisation du graphique du marché - uniquement si des données sont disponibles
            <?php if (!empty($marketCapValues)): ?>
            const marketChartOptions = {
                series: [{
                    name: 'Volume',
                    data: <?= json_encode($marketCapValues) ?>
                }],
                chart: {
                    height: 240,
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
                        speed: 800
                    },
                    background: 'transparent',
                },
                colors: ['#6D28D9'],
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
                    categories: <?= json_encode($marketCapDates) ?>,
                    labels: {
                        style: {
                            colors: 'rgba(255, 255, 255, 0.50)',
                            fontFamily: '"Plus Jakarta Sans", sans-serif',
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
                        },
                        formatter: function (value) {
                            return '$' + value + 'M';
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
                            return '$' + value + 'M';
                        }
                    }
                }
            };

            const marketChart = new ApexCharts(document.getElementById('market-chart'), marketChartOptions);
            marketChart.render();
            <?php endif; ?>
            
            <?php if (!empty($cryptos)): ?>
                <?php foreach ($cryptos as $index => $crypto): ?>
                    const sparkData<?= $index ?> = <?= !empty($crypto['sparkline_data']) ? $crypto['sparkline_data'] : 'Array.from({length: 24}, () => Math.floor(Math.random() * 100))' ?>;
                    
                    if (document.getElementById('spark-<?= $index ?>')) {
                        const sparkOptions<?= $index ?> = {
                            series: [{
                                data: sparkData<?= $index ?>
                            }],
                            chart: {
                                type: 'line',
                                height: 40,
                                width: '100%',
                                sparkline: {
                                    enabled: true
                                },
                                animations: {
                                    enabled: true,
                                    easing: 'easeinout',
                                    speed: 800
                                }
                            },
                            colors: ['<?= isset($crypto['price_change_percentage_24h']) && $crypto['price_change_percentage_24h'] >= 0 ? '#10B981' : '#EF4444' ?>'],
                            stroke: {
                                width: 2,
                                curve: 'smooth'
                            },
                            tooltip: {
                                enabled: false
                            }
                        };
                        
                        const sparkChart<?= $index ?> = new ApexCharts(document.getElementById('spark-<?= $index ?>'), sparkOptions<?= $index ?>);
                        sparkChart<?= $index ?>.render();
                    }
                    
                    if (document.getElementById('spark-table-<?= $index ?>')) {
                        const sparkTableOptions<?= $index ?> = {
                            series: [{
                                data: sparkData<?= $index ?>
                            }],
                            chart: {
                                type: 'line',
                                height: 30,
                                width: 120,
                                sparkline: {
                                    enabled: true
                                }
                            },
                            colors: ['<?= isset($crypto['price_change_percentage_24h']) && $crypto['price_change_percentage_24h'] >= 0 ? '#10B981' : '#EF4444' ?>'],
                            stroke: {
                                width: 2,
                                curve: 'smooth'
                            },
                            tooltip: {
                                enabled: false
                            }
                        };
                        
                        const sparkTableChart<?= $index ?> = new ApexCharts(document.getElementById('spark-table-<?= $index ?>'), sparkTableOptions<?= $index ?>);
                        sparkTableChart<?= $index ?>.render();
                    }
                <?php endforeach; ?>
            <?php endif; ?>

            // Basculer entre l'affichage en grille et la vue en liste
            const gridViewBtn = document.getElementById('grid-view-btn');
            const listViewBtn = document.getElementById('list-view-btn');
            const cryptoGrid = document.getElementById('crypto-grid');
            const cryptoTable = document.getElementById('crypto-table');

            gridViewBtn.addEventListener('click', function() {
                cryptoGrid.classList.remove('hidden');
                cryptoTable.classList.add('hidden');
                gridViewBtn.classList.remove('bg-app-card', 'text-app-text-secondary');
                gridViewBtn.classList.add('bg-app-accent', 'text-white');
                listViewBtn.classList.remove('bg-app-accent', 'text-white');
                listViewBtn.classList.add('bg-app-card', 'text-app-text-secondary');
                
                // Enregistrer la préférence dans localStorage
                localStorage.setItem('cryptoView', 'grid');
            });

            listViewBtn.addEventListener('click', function() {
                cryptoGrid.classList.add('hidden');
                cryptoTable.classList.remove('hidden');
                listViewBtn.classList.remove('bg-app-card', 'text-app-text-secondary');
                listViewBtn.classList.add('bg-app-accent', 'text-white');
                gridViewBtn.classList.remove('bg-app-accent', 'text-white');
                gridViewBtn.classList.add('bg-app-card', 'text-app-text-secondary');
                
                // Enregistrer la préférence dans localStorage
                localStorage.setItem('cryptoView', 'list');
            });
            
            // Charger la préférence enregistrée
            const savedView = localStorage.getItem('cryptoView');
            if (savedView === 'list') {
                listViewBtn.click();
            }

            // Fonctionnalité de recherche
            const searchInput = document.getElementById('crypto-search');
            searchInput.addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase();
                const cryptoCards = document.querySelectorAll('#crypto-grid .crypto-card');
                const cryptoRows = document.querySelectorAll('#crypto-table tbody tr');
                
                // Filtrer la vue en grille
                cryptoCards.forEach(card => {
                    const cryptoName = card.querySelector('h3').textContent.toLowerCase();
                    const cryptoSymbol = card.querySelector('.text-xs').textContent.toLowerCase();
                    
                    if (cryptoName.includes(searchTerm) || cryptoSymbol.includes(searchTerm)) {
                        card.style.display = '';
                    } else {
                        card.style.display = 'none';
                    }
                });
                
                // Filtrer la vue en tableau
                cryptoRows.forEach(row => {
                    const cryptoName = row.querySelector('.font-medium').textContent.toLowerCase();
                    const cryptoSymbol = row.querySelector('.text-xs').textContent.toLowerCase();
                    
                    if (cryptoName.includes(searchTerm) || cryptoSymbol.includes(searchTerm)) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            });
            
            // Fonctionnalité de tri
            document.getElementById('sort-select').addEventListener('change', function() {
                const sortBy = this.value;
                const currentOrder = '<?= $sorting['sortOrder'] ?>';
                window.location.href = `?sort=${sortBy}&order=${currentOrder}`;
            });
            
            // Basculer l'ordre de tri
            document.getElementById('sort-order-btn').addEventListener('click', function() {
                const currentSort = '<?= $sorting['sortBy'] ?>';
                const newOrder = '<?= $sorting['sortOrder'] === 'ASC' ? 'DESC' : 'ASC' ?>';
                window.location.href = `?sort=${currentSort}&order=${newOrder}`;
            });
            
            // Ajouter l'animation aux éléments lorsqu'ils entrent dans le champ de vision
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