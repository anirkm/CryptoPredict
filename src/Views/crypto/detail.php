<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CryptoPredict · <?= htmlspecialchars($crypto['mapped_instrument']); ?></title>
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

        /* Animation de fondu en entrée */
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

        .price-up {
            color: #10B981;
        }

        .price-down {
            color: #EF4444;
        }

        .bg-price-up {
            background: rgba(16, 185, 129, 0.1);
        }

        .bg-price-down {
            background: rgba(239, 68, 68, 0.1);
        }

        .crypto-logo {
            width: 72px;
            height: 72px;
            object-fit: cover;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.05);
            padding: 4px;
        }

        .shimmer-bg {
            background: linear-gradient(90deg, #0A0A0A, #12121A, #0A0A0A);
            background-size: 200% 100%;
            animation: shimmer 1.5s infinite;
        }

        @keyframes shimmer {
            0% {
                background-position: -100% 0;
            }
            100% {
                background-position: 100% 0;
            }
        }

        /* Masquer les flèches par défaut des champs de saisie numériques */
        /* Chrome, Safari, Edge, Opera */
        input[type=number]::-webkit-inner-spin-button,
        input[type=number]::-webkit-outer-spin-button {
          -webkit-appearance: none;
          margin: 0;
        }

        /* Firefox */
        input[type=number] {
          -moz-appearance: textfield;
        }

        /* Effet de focus personnalisé pour les boutons */
        .number-input-btn:focus {
          outline: none;
          box-shadow: 0 0 0 2px rgba(109, 40, 217, 0.4);
        }
    </style>
</head>

<body class="font-sans antialiased tracking-tight min-h-screen bg-app-bg text-app-text">
    <?php include __DIR__ . '/../header.php'; ?>

    <div class="min-h-screen pt-[var(--header-height)]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 md:py-0 md:pb-12 space-y-8 md:space-y-10">
            
            <!-- Bouton de retour -->
            <div class="animate-fade-in">
                <a href="/users/crypto" class="inline-flex items-center text-app-text-secondary hover:text-white transition-colors space-x-1">
                    <i class="fas fa-arrow-left text-xs"></i>
                    <span class="text-sm font-medium">Back to cryptocurrencies</span>
                </a>
            </div>
            
            <!-- Section d'en-tête -->
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6 animate-fade-in">
                <div class="flex items-center">
                    <?php if (!empty($crypto['image_url'])): ?>
                        <img src="<?= htmlspecialchars($crypto['image_url']); ?>" alt="<?= htmlspecialchars($crypto['mapped_instrument']); ?>" class="crypto-logo mr-5">
                    <?php else: ?>
                        <div class="crypto-logo flex items-center justify-center mr-5 bg-app-accent/10">
                            <i class="fas fa-coins text-3xl text-app-accent"></i>
                        </div>
                    <?php endif; ?>
                    
                    <div>
                        <div class="flex items-center gap-3 mb-1">
                            <h1 class="text-3xl md:text-4xl font-bold tracking-tight gradient-text"><?= htmlspecialchars($crypto['mapped_instrument']); ?></h1>
                            <span class="text-sm font-medium bg-app-bg py-1 px-3 rounded-full"><?= htmlspecialchars($crypto['base_quote']); ?></span>
                        </div>
                        
                        <div class="flex items-center gap-4">
                            <div class="text-2xl font-semibold">
                                $<?= number_format($crypto['current_price'], 2); ?>
                            </div>
                            <?php 
                                $isUp = isset($crypto['price_change_percentage_24h']) && $crypto['price_change_percentage_24h'] >= 0;
                            ?>
                            <span class="px-2.5 py-1 rounded-full text-sm font-medium <?= $isUp ? 'bg-price-up price-up' : 'bg-price-down price-down' ?>">
                                <?= $isUp ? '+' : '' ?><?= number_format($crypto['price_change_percentage_24h'] ?? 0, 2); ?>%
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Section du graphique de prix -->
            <div class="card p-6 animate-fade-in delay-100">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-6 gap-4">
                    <div>
                        <h2 class="text-lg font-medium text-white">Price Chart</h2>
                        <p class="text-app-text-secondary text-sm font-light mt-0.5">
                            Real-time market data from TradingView
                        </p>
                    </div>
                </div>

                <!-- Début du widget TradingView -->
                <div class="tradingview-widget-container w-full" style="aspect-ratio: 21/9; border-radius: 12px; overflow: hidden;">
                    <div class="tradingview-widget-container__widget h-full"></div>
                    <div class="tradingview-widget-copyright text-xs text-app-text-secondary mt-2">
                        <a href="https://www.tradingview.com/" rel="noopener nofollow" target="_blank" class="text-app-accent text-sm font-medium hover:text-app-accent-hover transition-colors">
                            Powered by TradingView
                        </a>
                    </div>
                    <script type="text/javascript" src="https://s3.tradingview.com/external-embedding/embed-widget-symbol-overview.js" async>
                    {
                    "symbols": [
                        [
                        "KRAKEN:<?= str_replace('-', '', $crypto['mapped_instrument']); ?>|YTD"
                        ]
                    ],
                    "chartOnly": true,
                    "width": "100%",
                    "height": "100%",
                    "locale": "en",
                    "colorTheme": "dark",
                    "autosize": true,
                    "showVolume": false,
                    "showMA": false,
                    "hideDateRanges": false,
                    "hideMarketStatus": true,
                    "hideSymbolLogo": true,
                    "scalePosition": "right",
                    "scaleMode": "Normal",
                    "fontFamily": "Plus Jakarta Sans, sans-serif",
                    "fontSize": "12",
                    "noTimeScale": false,
                    "valuesTracking": "1",
                    "changeMode": "price-and-percent",
                    "chartType": "area",
                    "lineColor": "#6D28D9",
                    "topColor": "rgba(109, 40, 217, 0.3)",
                    "bottomColor": "rgba(109, 40, 217, 0.05)",
                    "maLineColor": "#6D28D9",
                    "maLineWidth": 1,
                    "maLength": 9,
                    "backgroundColor": "rgba(10, 10, 10, 0)",
                    "headerFontSize": "medium",
                    "lineWidth": 2,
                    "lineType": 0,
                    "dateRanges": [
                        "ytd|1D"
                    ]
                    }
                    </script>
                </div>
                <!-- Fin du widget TradingView -->
            </div>
            
            <!-- Section des métriques clés -->
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4 animate-fade-in delay-200">
                <div class="card p-5">
                    <div class="text-xs text-app-text-secondary uppercase tracking-widest mb-1.5 font-medium">Market Cap</div>
                    <div class="text-2xl font-semibold gradient-text">
                        <?php if (isset($crypto['market_cap']) && $crypto['market_cap'] > 0): ?>
                            $<?= number_format($crypto['market_cap'] / 1e9, 2); ?>B
                        <?php else: ?>
                            <span class="text-app-text-secondary text-lg">No data</span>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="card p-5">
                    <div class="text-xs text-app-text-secondary uppercase tracking-widest mb-1.5 font-medium">24h Volume</div>
                    <div class="text-2xl font-semibold gradient-text">
                        <?php if (isset($crypto['current_volume']) && $crypto['current_volume'] > 0): ?>
                            $<?= number_format($crypto['current_volume'] * $crypto['current_price'] / 1e6, 2); ?>M
                        <?php else: ?>
                            <span class="text-app-text-secondary text-lg">No data</span>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="card p-5">
                    <div class="text-xs text-app-text-secondary uppercase tracking-widest mb-1.5 font-medium">30d High</div>
                    <div class="text-2xl font-semibold gradient-text">
                        <?php if (isset($marketStats['month_high']) && $marketStats['month_high'] > 0): ?>
                            $<?= number_format($marketStats['month_high'], 2); ?>
                        <?php else: ?>
                            <span class="text-app-text-secondary text-lg">No data</span>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="card p-5">
                    <div class="text-xs text-app-text-secondary uppercase tracking-widest mb-1.5 font-medium">30d Low</div>
                    <div class="text-2xl font-semibold gradient-text">
                        <?php if (isset($marketStats['month_low']) && $marketStats['month_low'] > 0): ?>
                            $<?= number_format($marketStats['month_low'], 2); ?>
                        <?php else: ?>
                            <span class="text-app-text-secondary text-lg">No data</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <!-- Section de prédiction de prix -->
            <div class="card p-6 animate-fade-in delay-200">
                <h2 class="text-lg font-medium mb-2">Price Prediction</h2>
                <p class="text-app-text-secondary text-sm mb-6">Price forecasts based on market data and technical indicators</p>
                
                <div class="grid grid-cols-1 lg:grid-cols-7 gap-6">
                    <!-- Graphique de prédiction -->
                    <div class="lg:col-span-4 h-64">
                        <div id="prediction-chart" class="h-full"></div>
                    </div>
                    
                    <!-- Cartes de prédiction -->
                    <div class="lg:col-span-3 grid grid-cols-1 sm:grid-cols-3 lg:grid-cols-1 gap-4">
                        <?php foreach ($predictionDays as $dayInterval): ?>
                            <?php if (isset($predictions[$dayInterval])): 
                                $prediction = $predictions[$dayInterval];
                                $isPositive = $prediction['change_percent'] >= 0;
                            ?>
                            <div class="bg-app-card/50 border border-app-border rounded-xl p-4 transition-all hover:bg-app-card-hover">
                                <div class="flex justify-between items-center mb-3">
                                    <span class="text-sm text-app-text-secondary font-medium"><?= $dayInterval ?> Day Forecast</span>
                                    <div class="px-2 py-1 rounded-full text-xs <?= $isPositive ? 'bg-app-green/10 text-app-green' : 'bg-app-red/10 text-app-red' ?>">
                                        <?= $isPositive ? '+' : '' ?><?= number_format($prediction['change_percent'], 2) ?>%
                                    </div>
                                </div>
                                <div class="text-xl font-semibold">$<?= number_format($prediction['price'], 2) ?></div>
                                <div class="mt-2 flex items-center gap-2">
                                    <span class="text-xs <?= $isPositive ? 'text-app-green' : 'text-app-red' ?>">
                                        <?= $isPositive ? '↗' : '↘' ?> $<?= number_format(abs($prediction['change_amount']), 2) ?>
                                    </span>
                                    <div class="flex-grow h-1 bg-app-border rounded-full overflow-hidden">
                                        <div class="h-full <?= $isPositive ? 'bg-app-green' : 'bg-app-red' ?>"
                                             style="width: <?= min(abs($prediction['change_percent'] * 2), 100) ?>%"></div>
                                    </div>
                                </div>
                            </div>
                            <?php endif; ?>
                        <?php endforeach; ?>

                        <div class="p-4 border border-app-border border-dashed rounded-xl bg-app-card/30">
                            <div class="flex items-center text-app-text-secondary gap-2 mb-1">
                                <i class="fas fa-robot text-app-accent"></i>
                                <span class="text-sm font-medium">Prediction Model</span>
                            </div>
                            <p class="text-xs text-app-text-secondary">
                                Predictions use technical indicators including EMA, Bollinger Bands, ROC, RSI and volume analysis. 
                                Market conditions change rapidly - use as guidance only.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Outils de simulation -->
            <div class="mt-6 bg-app-card/50 border border-app-border rounded-xl p-5">
                <div class="flex items-center gap-2 mb-3">
                    <i class="fas fa-calculator text-app-accent"></i>
                    <h3 class="text-base font-medium">Investment Simulator</h3>
                </div>
                
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="invest-amount" class="block text-xs text-app-text-secondary mb-2 font-medium">
                            Investment Amount (USD)
                        </label>
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-app-text-secondary">$</span>
                            <input 
                                type="number" 
                                id="invest-amount" 
                                class="w-full bg-app-bg border border-app-border focus:border-app-accent rounded-lg py-2.5 pl-8 pr-16 text-white transition-colors focus:outline-none number-input" 
                                placeholder="Enter amount" 
                                min="10" 
                                step="10"
                                value="1000"
                            >
                            <div class="absolute right-1 top-1/2 -translate-y-1/2 flex">
                                <button id="decrease-amount" class="w-8 h-8 flex items-center justify-center rounded-l-md bg-app-bg hover:bg-app-accent/10 border-y border-l border-app-border transition-colors">
                                    <i class="fas fa-minus text-xs text-app-text-secondary hover:text-app-accent"></i>
                                </button>
                                <button id="increase-amount" class="w-8 h-8 flex items-center justify-center rounded-r-md bg-app-bg hover:bg-app-accent/10 border border-app-border transition-colors">
                                    <i class="fas fa-plus text-xs text-app-text-secondary hover:text-app-accent"></i>
                                </button>
                            </div>
                        </div>
                        <p class="text-xs text-app-text-secondary mt-1.5">Simulate returns based on our price predictions</p>
                    </div>
                    
                    <div class="bg-app-bg/50 rounded-lg p-4 space-y-3">
                        <div class="flex justify-between items-center border-b border-app-border pb-2">
                            <span class="text-xs text-app-text-secondary">Potential Value</span>
                            <div class="flex flex-col items-end">
                                <span id="potential-value" class="font-medium">$0.00</span>
                                <span id="potential-percent" class="text-xs text-app-green">+0.00%</span>
                            </div>
                        </div>
                        
                        <div class="flex items-center justify-between">
                            <div class="flex flex-col">
                                <span class="text-xs text-app-text-secondary mb-2">Time horizon</span>
                                <div class="relative">
                                    <div id="time-horizon-display" class="bg-app-bg border border-app-border hover:border-app-accent rounded-lg py-2 px-3 flex items-center justify-between cursor-pointer transition-colors w-32">
                                        <span id="selected-horizon" class="text-sm font-medium"><?= $predictionDays[0] ?> Days</span>
                                        <i class="fas fa-chevron-down text-app-text-secondary text-xs transition-transform"></i>
                                    </div>
                                    <div id="time-horizon-dropdown" class="absolute top-full left-0 mt-1 w-full bg-app-card border border-app-border rounded-lg py-1 z-10 shadow-lg hidden">
                                        <?php foreach($predictionDays as $index => $day): ?>
                                            <div class="time-horizon-option py-2 px-3 hover:bg-app-accent/10 cursor-pointer transition-colors <?= $index === 0 ? 'text-app-accent' : 'text-white' ?>" data-value="<?= $day ?>">
                                                <span class="text-sm"><?= $day ?> Days</span>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                                <input type="hidden" id="time-horizon" value="<?= $predictionDays[0] ?>">
                            </div>
                            <button id="simulate-btn" class="bg-app-accent hover:bg-app-accent-hover text-white text-sm font-medium py-2 px-4 rounded-lg transition-colors flex items-center gap-2">
                                <i class="fas fa-arrow-trend-up text-xs"></i>
                                <span>Calculate</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <script>
                // Ajoutez ceci à l'écouteur DOMContentLoaded existant
                const investAmountInput = document.getElementById('invest-amount');
                const timeHorizonSelect = document.getElementById('time-horizon');
                const simulateBtn = document.getElementById('simulate-btn');
                const potentialValueEl = document.getElementById('potential-value');
                const potentialPercentEl = document.getElementById('potential-percent');
                const increaseBtn = document.getElementById('increase-amount');
                const decreaseBtn = document.getElementById('decrease-amount');
                
                // Stockez les prédictions dans un objet JavaScript
                const predictions = {
                    <?php foreach($predictionDays as $day): ?>
                        <?php if(isset($predictions[$day])): ?>
                            "<?= $day ?>": {
                                price: <?= $predictions[$day]['price'] ?>,
                                changePercent: <?= $predictions[$day]['change_percent'] ?>
                            },
                        <?php endif; ?>
                    <?php endforeach; ?>
                };
                
                // Référence du prix actuel
                const currentPrice = <?= $crypto['current_price'] ?>;
                
                // Fonction pour calculer les rendements potentiels
                function calculateReturns() {
                    const investAmount = parseFloat(investAmountInput.value) || 0;
                    const days = timeHorizonSelect.value;
                    
                    if (predictions[days]) {
                        // Calculez combien de pièces l'investissement achèterait au prix actuel
                        const coinAmount = investAmount / currentPrice;
                        
                        // Calculez la valeur future basée sur le prix prédit
                        const futureValue = coinAmount * predictions[days].price;
                        
                        // Calculez la variation en pourcentage
                        const changePercent = ((futureValue - investAmount) / investAmount) * 100;
                        
                        // Mettez à jour l'affichage
                        potentialValueEl.textContent = '$' + futureValue.toLocaleString('en-US', {
                            minimumFractionDigits: 2,
                            maximumFractionDigits: 2
                        });
                        
                        // Définissez la couleur et le préfixe en fonction du signe
                        if (changePercent >= 0) {
                            potentialPercentEl.textContent = '+' + changePercent.toFixed(2) + '%';
                            potentialPercentEl.className = 'text-xs text-app-green';
                        } else {
                            potentialPercentEl.textContent = changePercent.toFixed(2) + '%';
                            potentialPercentEl.className = 'text-xs text-app-red';
                        }
                    }
                }
                
                // Ajoutez des écouteurs d'évènements
                simulateBtn.addEventListener('click', calculateReturns);
                
                // Boutons d'incrémentation/décrémentation personnalisés
                increaseBtn.addEventListener('click', function() {
                    const currentVal = parseInt(investAmountInput.value) || 0;
                    investAmountInput.value = currentVal + 10;
                });
                
                decreaseBtn.addEventListener('click', function() {
                    const currentVal = parseInt(investAmountInput.value) || 0;
                    if (currentVal >= 20) {
                        investAmountInput.value = currentVal - 10;
                    }
                });
                
                // Calculez les valeurs initiales
                calculateReturns();

                // Menu déroulant personnalisé pour l'horizon temporel
                const timeHorizonDisplay = document.getElementById('time-horizon-display');
                const timeHorizonDropdown = document.getElementById('time-horizon-dropdown');
                const selectedHorizon = document.getElementById('selected-horizon');
                const timeHorizonInput = document.getElementById('time-horizon');
                const timeHorizonOptions = document.querySelectorAll('.time-horizon-option');
                
                // Bascule du menu déroulant
                timeHorizonDisplay.addEventListener('click', function() {
                    const isHidden = timeHorizonDropdown.classList.contains('hidden');
                    timeHorizonDropdown.classList.toggle('hidden', !isHidden);
                    const icon = timeHorizonDisplay.querySelector('i');
                    icon.classList.toggle('transform', isHidden);
                    icon.classList.toggle('rotate-180', isHidden);
                });
                
                // Ferme le menu déroulant en cliquant à l'extérieur
                document.addEventListener('click', function(event) {
                    if (!timeHorizonDisplay.contains(event.target) && !timeHorizonDropdown.contains(event.target)) {
                        timeHorizonDropdown.classList.add('hidden');
                        timeHorizonDisplay.querySelector('i').classList.remove('transform', 'rotate-180');
                    }
                });
                
                // Sélectionnez une option
                timeHorizonOptions.forEach(option => {
                    option.addEventListener('click', function() {
                        const value = this.getAttribute('data-value');
                        const text = this.innerText;
                        
                        // Mise à jour de l'affichage et de l'entrée cachée
                        selectedHorizon.innerText = text;
                        timeHorizonInput.value = value;
                        
                        // Mise à jour des styles actifs
                        timeHorizonOptions.forEach(opt => opt.classList.remove('text-app-accent'));
                        this.classList.add('text-app-accent');
                        
                        // Masquer le menu déroulant
                        timeHorizonDropdown.classList.add('hidden');
                        timeHorizonDisplay.querySelector('i').classList.remove('transform', 'rotate-180');
                        
                        // Déclenchez le calcul
                        calculateReturns();
                    });
                });
            </script>
            
            <!-- Section À Propos -->
            <div class="card p-6 animate-fade-in delay-300">
                <h2 class="text-lg font-medium mb-4">About <?= htmlspecialchars($crypto['mapped_instrument']); ?></h2>
                
                <div class="space-y-6">
                    <p class="text-app-text-secondary">
                        <?= htmlspecialchars($crypto['mapped_instrument']); ?> is a cryptocurrency trading on <?= htmlspecialchars($crypto['base_quote']); ?>. View real-time price data and trade <?= htmlspecialchars($crypto['mapped_instrument']); ?> on our platform.
                    </p>
                    
                    <!-- Tableau des statistiques -->
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="text-xs text-app-text-secondary uppercase border-b border-app-border">
                                    <th class="py-3 px-4 text-left font-medium">Statistic</th>
                                    <th class="py-3 px-4 text-right font-medium">Value</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-app-border">
                                <tr>
                                    <td class="py-3 px-4 text-sm text-app-text-secondary">Current Price</td>
                                    <td class="py-3 px-4 text-right font-medium">$<?= number_format($crypto['current_price'], 2); ?></td>
                                </tr>
                                <tr>
                                    <td class="py-3 px-4 text-sm text-app-text-secondary">Daily Change</td>
                                    <td class="py-3 px-4 text-right font-medium <?= $isUp ? 'price-up' : 'price-down' ?>">
                                        <?= $isUp ? '+' : '' ?>$
                                        <?= abs($crypto['price_change_24h'] ?? 0) < 1 ? number_format($crypto['price_change_24h'] ?? 0, 4) : number_format($crypto['price_change_24h'] ?? 0, 2) ?>
                                        (
                                        <?= $isUp ? '+' : '' ?>
                                        <?= abs($crypto['price_change_percentage_24h'] ?? 0) < 1 ? number_format($crypto['price_change_percentage_24h'] ?? 0, 4) : number_format($crypto['price_change_percentage_24h'] ?? 0, 2) ?>%)
                                    </td>
                                </tr>
                                <tr>
                                    <td class="py-3 px-4 text-sm text-app-text-secondary">30-Day Average</td>
                                    <td class="py-3 px-4 text-right font-medium">$<?= number_format($marketStats['month_avg'] ?? 0, 2); ?></td>
                                </tr>
                                <tr>
                                    <td class="py-3 px-4 text-sm text-app-text-secondary">Average Daily Volume</td>
                                    <td class="py-3 px-4 text-right font-medium">$<?= number_format(($marketStats['avg_volume'] ?? 0) * ($crypto['current_price'] ?? 0) / 1e6, 2); ?>M</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <!-- Section FAQ -->
            <div class="card p-6 animate-fade-in delay-300">
                <div class="flex items-center gap-3 mb-6">
                    <div class="h-8 w-8 rounded-full bg-app-accent/10 flex items-center justify-center">
                        <i class="fas fa-question text-app-accent"></i>
                    </div>
                    <h2 class="text-lg font-medium">Frequently Asked Questions</h2>
                </div>
                
                <div class="space-y-4">
                    <!-- Élément FAQ 1 -->
                    <div class="faq-item border border-app-border rounded-xl overflow-hidden">
                        <button class="faq-toggle w-full flex justify-between items-center p-4 text-left focus:outline-none">
                            <span class="font-medium">How are price predictions calculated?</span>
                            <i class="fas fa-chevron-down text-app-text-secondary text-sm transition-transform"></i>
                        </button>
                        <div class="faq-content hidden px-4 pb-4 text-sm text-app-text-secondary">
                            <p>Our prediction model uses a combination of technical analysis indicators and historical data patterns to forecast potential price movements. The model analyzes 200 days of historical data and applies weighted calculations to various technical indicators to estimate future price trajectories.</p>
                            <p class="mt-2">While our model is sophisticated, please remember that all predictions are estimates and not guaranteed outcomes.</p>
                        </div>
                    </div>

                    <!-- Élément FAQ 2 -->
                    <div class="faq-item border border-app-border rounded-xl overflow-hidden">
                        <button class="faq-toggle w-full flex justify-between items-center p-4 text-left focus:outline-none">
                            <span class="font-medium">What technical indicators are used?</span>
                            <i class="fas fa-chevron-down text-app-text-secondary text-sm transition-transform"></i>
                        </button>
                        <div class="faq-content hidden px-4 pb-4 text-sm text-app-text-secondary">
                            <ul class="space-y-2 list-disc pl-5">
                                <li><span class="text-white">EMA (Exponential Moving Average):</span> A 14-day EMA helps establish the current price trend.</li>
                                <li><span class="text-white">Bollinger Bands:</span> 20-day calculation that helps identify extreme price movements and volatility.</li>
                                <li><span class="text-white">RSI (Relative Strength Index):</span> A 14-day RSI measures overbought or oversold conditions.</li>
                                <li><span class="text-white">ROC (Rate of Change):</span> A 10-day momentum indicator that calculates price changes as percentages.</li>
                                <li><span class="text-white">Volume Analysis:</span> Tracking 20-day average volume helps confirm trend strength.</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Élément FAQ 3 -->
                    <div class="faq-item border border-app-border rounded-xl overflow-hidden">
                        <button class="faq-toggle w-full flex justify-between items-center p-4 text-left focus:outline-none">
                            <span class="font-medium">Why were these specific indicators chosen?</span>
                            <i class="fas fa-chevron-down text-app-text-secondary text-sm transition-transform"></i>
                        </button>
                        <div class="faq-content hidden px-4 pb-4 text-sm text-app-text-secondary">
                            <p>Each indicator serves a specific purpose in creating a balanced prediction model:</p>
                            <ul class="space-y-2 mt-2">
                                <li>• <span class="text-white">Trend indicators (EMA)</span> establish the overall direction</li>
                                <li>• <span class="text-white">Volatility measures (Bollinger Bands)</span> account for market fluctuations</li>
                                <li>• <span class="text-white">Momentum indicators (RSI, ROC)</span> identify potential reversal points</li>
                                <li>• <span class="text-white">Volume analysis</span> confirms trend strength and sustainability</li>
                            </ul>
                            <p class="mt-2">This multi-factor approach provides a more balanced prediction than relying on any single indicator.</p>
                        </div>
                    </div>

                    <!-- Élément FAQ 4 -->
                    <div class="faq-item border border-app-border rounded-xl overflow-hidden">
                        <button class="faq-toggle w-full flex justify-between items-center p-4 text-left focus:outline-none">
                            <span class="font-medium">What are the limitations of these predictions?</span>
                            <i class="fas fa-chevron-down text-app-text-secondary text-sm transition-transform"></i>
                        </button>
                        <div class="faq-content hidden px-4 pb-4 text-sm text-app-text-secondary">
                            <p>Our predictions have several important limitations to keep in mind:</p>
                            <ul class="space-y-2 mt-2">
                                <li>• They cannot account for unexpected news events or market shocks</li>
                                <li>• Regulatory changes can dramatically impact prices</li>
                                <li>• Market manipulation can affect short-term price movements</li>
                                <li>• Cryptocurrency markets are highly volatile by nature</li>
                                <li>• Technical analysis works better in some market conditions than others</li>
                            </ul>
                            <p class="mt-2">Always use predictions as one of multiple tools for your investment decisions.</p>
                        </div>
                    </div>
                    
                    <!-- Élément FAQ 5 -->
                    <div class="faq-item border border-app-border rounded-xl overflow-hidden">
                        <button class="faq-toggle w-full flex justify-between items-center p-4 text-left focus:outline-none">
                            <span class="font-medium">What risks should I be aware of?</span>
                            <i class="fas fa-chevron-down text-app-text-secondary text-sm transition-transform"></i>
                        </button>
                        <div class="faq-content hidden px-4 pb-4 text-sm text-app-text-secondary">
                            <div class="p-3 bg-app-red/10 rounded-lg mb-3 border border-app-red/20">
                                <p class="flex items-start">
                                    <i class="fas fa-exclamation-triangle text-app-red mr-2 mt-0.5"></i>
                                    <span>Cryptocurrency investing involves substantial risk of loss and is not suitable for every investor. Only invest what you can afford to lose.</span>
                                </p>
                            </div>
                            <p>Key risks include:</p>
                            <ul class="space-y-2 mt-2">
                                <li>• <span class="text-white">Extreme volatility</span> - prices can change dramatically in short timeframes</li>
                                <li>• <span class="text-white">Regulatory uncertainty</span> - government policies can impact market values</li>
                                <li>• <span class="text-white">Security concerns</span> - exchanges and wallets can be vulnerable to hacks</li>
                                <li>• <span class="text-white">Market manipulation</span> - less regulated than traditional markets</li>
                                <li>• <span class="text-white">Liquidity issues</span> - some assets may be difficult to sell quickly</li>
                            </ul>
                        </div>
                    </div>
                    
                    <!-- Élément FAQ 6 -->
                    <div class="faq-item border border-app-border rounded-xl overflow-hidden">
                        <button class="faq-toggle w-full flex justify-between items-center p-4 text-left focus:outline-none">
                            <span class="font-medium">How should I use these predictions?</span>
                            <i class="fas fa-chevron-down text-app-text-secondary text-sm transition-transform"></i>
                        </button>
                        <div class="faq-content hidden px-4 pb-4 text-sm text-app-text-secondary">
                            <p>For best results:</p>
                            <ul class="space-y-2 mt-2">
                                <li>• Use predictions as one input among many for your decisions</li>
                                <li>• Don't rely exclusively on technical indicators</li>
                                <li>• Consider fundamental factors and news events</li>
                                <li>• Use the simulator to test "what-if" scenarios, not as guarantees</li>
                                <li>• Develop your own investment strategy based on your risk tolerance</li>
                                <li>• Consider consulting with a financial advisor</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Autres cryptomonnaies -->
            <?php if (!empty($relatedCryptos)): ?>
            <div class="animate-fade-in delay-300">
                <h2 class="text-lg font-medium mb-4">Related Cryptocurrencies</h2>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <?php foreach($relatedCryptos as $related): ?>
                        <?php 
                            $isRelatedUp = isset($related['price_change_percentage_24h']) && $related['price_change_percentage_24h'] >= 0;
                        ?>
                        <div class="card p-5">
                            <div class="flex items-center mb-4">
                                <?php if (!empty($related['image_url'])): ?>
                                    <img src="<?= htmlspecialchars($related['image_url']); ?>" alt="<?= htmlspecialchars($related['mapped_instrument']); ?>" class="w-10 h-10 rounded-full mr-3">
                                <?php else: ?>
                                    <div class="w-10 h-10 rounded-full bg-app-accent/10 flex items-center justify-center mr-3">
                                        <i class="fas fa-coins text-app-accent"></i>
                                    </div>
                                <?php endif; ?>
                                <div>
                                    <h3 class="font-medium"><?= htmlspecialchars($related['mapped_instrument']); ?></h3>
                                    <p class="text-xs text-app-text-secondary"><?= htmlspecialchars($related['base_quote']); ?></p>
                                </div>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="font-medium">$<?= number_format($related['price'], 2); ?></span>
                                <span class="text-xs <?= $isRelatedUp ? 'text-app-green' : 'text-app-red' ?>">
                                    <?= $isRelatedUp ? '+' : '' ?><?= number_format($related['price_change_percentage_24h'] ?? 0, 2); ?>%
                                </span>
                            </div>
                            <div class="mt-4">
                                <a href="/users/crypto/detail?symbol=<?= urlencode($related['mapped_instrument']); ?>" class="text-app-accent text-sm font-medium hover:text-app-accent-hover transition-colors">
                                    View details →
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
        </div>
        </div>

        <?php include __DIR__ . '/../footer.php'; ?>

        <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Graphique des prix
            const priceChartOptions = {
            series: [{
                name: '<?= htmlspecialchars($crypto['mapped_instrument']); ?>',
                data: <?= json_encode($chartPrices); ?>
            }],
            chart: {
                type: 'area',
                height: '100%',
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
                categories: <?= json_encode($chartDates); ?>,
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
                    return '$' + value.toFixed(2);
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
                    return '$' + value.toFixed(2);
                }
                }
            }
            };

            // Graphique de volume
            const volumeChartOptions = {
            series: [{
                name: 'Volume',
                data: <?= json_encode($chartVolumes); ?>
            }],
            chart: {
                type: 'bar',
                height: '100%',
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
            colors: ['rgba(109, 40, 217, 0.3)'],
            plotOptions: {
                bar: {
                columnWidth: '70%',
                borderRadius: 4
                }
            },
            dataLabels: {
                enabled: false
            },
            grid: {
                borderColor: 'rgba(255, 255, 255, 0.04)',
                strokeDashArray: 4,
                xaxis: {
                lines: {
                    show: false
                }
                },
                yaxis: {
                lines: {
                    show: false
                }
                }
            },
            xaxis: {
                categories: <?= json_encode($chartDates); ?>,
                labels: {
                show: false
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
                    fontSize: '10px'
                },
                formatter: function (value) {
                    return '$' + value.toFixed(1) + 'M';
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
                    return '$' + value.toFixed(2) + 'M';
                }
                }
            }
            };

            const priceChart = new ApexCharts(document.getElementById('price-chart'), priceChartOptions);
            priceChart.render();
            
            const volumeChart = new ApexCharts(document.getElementById('volume-chart'), volumeChartOptions);
            volumeChart.render();
            
            // Ajouter une animation aux éléments lorsqu'ils entrent dans la vue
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

            // Graphique Prediction
            const predictionData = [
                <?= $crypto['current_price'] ?>,
                <?php 
                    foreach($predictionDays as $day) {
                        if (isset($predictions[$day])) {
                            echo $predictions[$day]['price'] . ',';
                        } else {
                            echo 'null,';
                        }
                    }
                ?>
            ];

            const predictionLabels = [
                'Current',
                <?php 
                    foreach($predictionDays as $day) {
                        echo "'" . $day . " Days',";
                    }
                ?>
            ];

            const predictionChartOptions = {
                series: [{
                    name: 'Price Forecast',
                    data: predictionData
                }],
                chart: {
                    height: '100%',
                    type: 'line',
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
                stroke: {
                    width: 3,
                    curve: 'smooth',
                    dashArray: [0, 5, 5, 0]
                },
                grid: {
                    borderColor: 'rgba(255, 255, 255, 0.04)',
                    strokeDashArray: 4,
                },
                markers: {
                    size: 6,
                    colors: ['#6D28D9'],
                    strokeColors: '#000',
                    strokeWidth: 2,
                    hover: {
                        size: 8
                    }
                },
                xaxis: {
                    categories: predictionLabels,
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
                            return '$' + value.toFixed(2);
                        }
                    }
                },
                tooltip: {
                    theme: 'dark',
                    y: {
                        formatter: function (value) {
                            return '$' + value.toFixed(2);
                        }
                    }
                },
                annotations: {
                    points: [
                        {
                            x: 'Current',
                            y: <?= $crypto['current_price'] ?>,
                            marker: {
                                size: 8,
                                fillColor: '#fff',
                                strokeColor: '#6D28D9',
                                strokeWidth: 2
                            },
                            label: {
                                text: 'Current Price',
                                offsetY: 0,
                                style: {
                                    color: '#fff',
                                    background: '#6D28D9'
                                }
                            }
                        }
                    ]
                }
            };

            if (document.getElementById('prediction-chart')) {
                const predictionChart = new ApexCharts(document.getElementById('prediction-chart'), predictionChartOptions);
                predictionChart.render();
            }
        });
    </script>

    <script>
        // FAQ 
        document.addEventListener('DOMContentLoaded', function() {
            const faqToggles = document.querySelectorAll('.faq-toggle');
            
            faqToggles.forEach(toggle => {
                toggle.addEventListener('click', function() {
                    const faqItem = this.closest('.faq-item');
                    const content = faqItem.querySelector('.faq-content');
                    const icon = this.querySelector('i');
                    
                    // Basculer l'état actif
                    const isOpen = content.classList.contains('block');
                    
                    // Fermer toutes les FAQs
                    document.querySelectorAll('.faq-content').forEach(el => {
                        el.classList.remove('block');
                        el.classList.add('hidden');
                    });
                    
                    document.querySelectorAll('.faq-toggle i').forEach(el => {
                        el.classList.remove('rotate-180');
                    });
                    
                    // Si la FAQ cliquée n'était pas ouverte, l'ouvrir
                    if (!isOpen) {
                        content.classList.remove('hidden');
                        content.classList.add('block');
                        icon.classList.add('rotate-180');
                        
                        // Ajouter un effet de surbrillance à la FAQ active
                        faqItem.classList.add('border-app-accent');
                        faqItem.classList.add('bg-app-card-hover');
                        
                        // Faire défiler le contenu dans la vue si nécessaire
                        setTimeout(() => {
                            content.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                        }, 300);
                    } else {
                        faqItem.classList.remove('border-app-accent');
                        faqItem.classList.remove('bg-app-card-hover');
                    }
                });
            });
            
            // Ajouter des effets de survol
            const faqItems = document.querySelectorAll('.faq-item');
            faqItems.forEach(item => {
                item.addEventListener('mouseenter', function() {
                    if (!this.querySelector('.faq-content').classList.contains('block')) {
                        this.classList.add('bg-app-card-hover/30');
                    }
                });
                
                item.addEventListener('mouseleave', function() {
                    if (!this.querySelector('.faq-content').classList.contains('block')) {
                        this.classList.remove('bg-app-card-hover/30');
                    }
                });
            });
        });
    </script>
</body>

</html>