<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CryptoPredict · Edit Trade</title>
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
            opacity: 0;
        }

        /* Style personnalisé pour le select */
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

        .crypto-icon-large {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            margin-right: 1rem;
            object-fit: cover;
        }

        .crypto-icon-placeholder-large {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            margin-right: 1rem;
            background: linear-gradient(to right, #6D28D9, #8B5CF6);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            font-weight: bold;
            color: white;
        }

        /* Animation de pulsation pour le chargement */
        @keyframes pulse {

            0%,
            100% {
                opacity: 1;
            }

            50% {
                opacity: 0.5;
            }
        }

        .animate-pulse {
            animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }

        /* Infobulle */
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
            border: 1px solid rgba(255, 255, 255, 0.08);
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
    <?php include __DIR__ . '/../header.php'; ?>

    <div class="min-h-screen pt-[var(--header-height)]">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 py-8 md:py-12">
            <div class="mb-8 animate-fade-in">
                <a href="/users/trades"
                    class="text-app-text-secondary hover:text-app-accent transition-colors flex items-center">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Back to Trades
                </a>
                <h1 class="text-3xl md:text-4xl font-bold tracking-tight gradient-text mt-4">Edit Trade</h1>
                <p class="text-app-text-secondary text-base font-light mt-2">Update your trade details</p>
            </div>

            <div class="card p-6 md:p-8 animate-fade-in">
                <?php if (isset($error)): ?>
                    <div class="mb-6 p-4 bg-app-red/10 border border-app-red/20 rounded-lg text-app-red">
                        <div class="flex items-start">
                            <i class="fas fa-exclamation-circle mt-0.5 mr-3"></i>
                            <p><?= $error ?></p>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="mb-6 flex items-center">
                    <?php
                    // Extraire le symbole de mapped_instrument (par exemple, "BTC" de "BTC-USDT")
                    $symbol = explode('-', $trade['mapped_instrument'])[0];
                    ?>
                    <?php if (!empty($trade['image_url'])): ?>
                        <img src="<?= $trade['image_url'] ?>" alt="<?= $symbol ?>" class="crypto-icon-large">
                    <?php else: ?>
                        <div class="crypto-icon-placeholder-large">
                            <span><?= substr($symbol, 0, 2) ?></span>
                        </div>
                    <?php endif; ?>
                    <div>
                        <h2 class="text-xl font-semibold"><?= $symbol ?></h2>
                        <p class="text-app-text-secondary text-sm"><?= $trade['mapped_instrument'] ?></p>
                    </div>
                    <div class="ml-auto">
                        <div id="currentPrice" class="text-right">
                            <div class="text-sm text-app-text-secondary">Current Price</div>
                            <div id="priceDisplay" class="text-lg font-semibold">--</div>
                        </div>
                    </div>
                </div>

                <form action="/users/trades/edit/<?= $trade['id'] ?>" method="POST">
                    <div class="space-y-6">
                        <div>
                            <label for="crypto_select" class="block text-sm font-medium text-app-text mb-2">
                                <div class="flex items-center">
                                    <i class="fas fa-coins text-app-accent mr-2"></i>
                                    Cryptocurrency
                                </div>
                            </label>
                            <div class="custom-select-wrapper">
                                <div id="crypto_select" class="custom-select">
                                    <div id="selected_crypto" class="flex items-center">
                                        <?php if (!empty($trade['image_url'])): ?>
                                            <img src="<?= $trade['image_url'] ?>" alt="<?= $symbol ?>" class="crypto-icon">
                                        <?php else: ?>
                                            <div class="crypto-icon-placeholder">
                                                <span><?= substr($symbol, 0, 2) ?></span>
                                            </div>
                                        <?php endif; ?>
                                        <div class="flex flex-col">
                                            <span class="font-medium"><?= $symbol ?></span>
                                            <span
                                                class="text-xs text-app-text-secondary"><?= $trade['mapped_instrument'] ?></span>
                                        </div>
                                    </div>
                                    <input type="hidden" id="crypto_id" name="crypto_id"
                                        value="<?= $trade['crypto_id'] ?>" required>
                                    <input type="hidden" id="crypto_symbol" value="<?= $symbol ?>">
                                    <input type="hidden" id="crypto_mapped_instrument"
                                        value="<?= $trade['mapped_instrument'] ?>">
                                    <div class="ml-auto">
                                        <i class="fas fa-chevron-down text-app-text-secondary"></i>
                                    </div>
                                </div>
                                <div id="crypto_options" class="custom-select-options">
                                    <?php foreach ($cryptos as $crypto): ?>
                                        <?php
                                        $cryptoSymbol = explode('-', $crypto['mapped_instrument'])[0];
                                        ?>
                                        <div class="custom-select-option <?= $crypto['id'] == $trade['crypto_id'] ? 'selected' : '' ?>"
                                            data-value="<?= $crypto['id'] ?>" data-symbol="<?= $cryptoSymbol ?>"
                                            data-mapped-instrument="<?= $crypto['mapped_instrument'] ?>"
                                            data-image="<?= $crypto['image_url'] ?>">
                                            <?php if (!empty($crypto['image_url'])): ?>
                                                <img src="<?= $crypto['image_url'] ?>" alt="<?= $cryptoSymbol ?>"
                                                    class="crypto-icon">
                                            <?php else: ?>
                                                <div class="crypto-icon-placeholder">
                                                    <span><?= substr($cryptoSymbol, 0, 2) ?></span>
                                                </div>
                                            <?php endif; ?>
                                            <div class="flex flex-col">
                                                <span class="font-medium"><?= $cryptoSymbol ?></span>
                                                <span
                                                    class="text-xs text-app-text-secondary"><?= $crypto['mapped_instrument'] ?></span>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-app-text mb-2">
                                <div class="flex items-center">
                                    <i class="fas fa-exchange-alt text-app-accent mr-2"></i>
                                    Trade Type
                                </div>
                            </label>
                            <div class="grid grid-cols-2 gap-4">
                                <label
                                    class="flex items-center justify-center p-4 border border-app-border rounded-lg cursor-pointer hover:bg-app-card-hover transition-colors type-option">
                                    <input type="radio" name="type" value="buy" class="sr-only"
                                        <?= $trade['type'] === 'buy' ? 'checked' : '' ?>>
                                    <div class="flex items-center">
                                        <div
                                            class="w-8 h-8 rounded-full bg-app-green/10 flex items-center justify-center mr-3">
                                            <i class="fas fa-arrow-up text-app-green"></i>
                                        </div>
                                        <span class="font-medium text-lg">Buy</span>
                                    </div>
                                </label>
                                <label
                                    class="flex items-center justify-center p-4 border border-app-border rounded-lg cursor-pointer hover:bg-app-card-hover transition-colors type-option">
                                    <input type="radio" name="type" value="sell" class="sr-only"
                                        <?= $trade['type'] === 'sell' ? 'checked' : '' ?>>
                                    <div class="flex items-center">
                                        <div
                                            class="w-8 h-8 rounded-full bg-app-red/10 flex items-center justify-center mr-3">
                                            <i class="fas fa-arrow-down text-app-red"></i>
                                        </div>
                                        <span class="font-medium text-lg">Sell</span>
                                    </div>
                                </label>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="amount" class="block text-sm font-medium text-app-text mb-2">
                                    <div class="flex items-center">
                                        <i class="fas fa-coins text-app-accent mr-2"></i>
                                        Amount
                                    </div>
                                    <span class="text-xs text-app-text-secondary">Quantity of <span
                                            id="amount_symbol"><?= $symbol ?></span></span>
                                </label>
                                <div class="relative">
                                    <input type="number" id="amount" name="amount" step="0.00000001" min="0.00000001"
                                        required
                                        class="w-full bg-app-bg border border-app-border rounded-lg px-4 py-3 text-app-text focus:outline-none focus:ring-2 focus:ring-app-accent/50"
                                        placeholder="0.00000000" value="<?= $trade['amount'] ?>">
                                    <div
                                        class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-app-text-secondary">
                                        <span id="cryptoSymbol"><?= $symbol ?></span>
                                    </div>
                                </div>
                            </div>
                            <div>
                                <label for="price" class="block text-sm font-medium text-app-text mb-2">
                                    <div class="flex items-center">
                                        <i class="fas fa-tag text-app-accent mr-2"></i>
                                        Price per Coin
                                    </div>
                                    <span class="text-xs text-app-text-secondary">Price in USD/USDT</span>
                                </label>
                                <div class="relative">
                                    <div
                                        class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-app-text-secondary">
                                        $
                                    </div>
                                    <input type="number" id="price" name="price" step="0.00000001" min="0.00000001"
                                        required
                                        class="w-full bg-app-bg border border-app-border rounded-lg pl-8 pr-16 py-3 text-app-text focus:outline-none focus:ring-2 focus:ring-app-accent/50"
                                        placeholder="0.00" value="<?= $trade['price'] ?>">
                                    <button type="button" id="fetchPriceBtn"
                                        class="absolute inset-y-0 right-0 px-3 flex items-center text-app-accent hover:text-app-accent-hover transition-colors tooltip">
                                        <i class="fas fa-sync-alt"></i>
                                        <span class="tooltip-text">Fetch current market price</span>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="border-t border-app-border pt-6">
                            <div class="flex justify-between items-center">
                                <div class="flex items-center">
                                    <i class="fas fa-calculator text-app-accent mr-2"></i>
                                    <span class="text-app-text-secondary">Total Value</span>
                                </div>
                                <span id="totalValue"
                                    class="text-xl font-semibold">$<?= number_format($trade['amount'] * $trade['price'], 2) ?></span>
                            </div>
                            <p class="text-xs text-app-text-secondary mt-2">
                                <span id="amount_display"><?= $trade['amount'] ?></span> <span
                                    id="symbol_display"><?= $symbol ?></span> ×
                                $<span id="price_display"><?= $trade['price'] ?></span> per coin
                            </p>
                        </div>
                    </div>

                    <div class="mt-8 flex justify-end space-x-4">
                        <a href="/users/trades"
                            class="px-6 py-3 border border-app-border rounded-lg text-app-text-secondary hover:text-white transition-colors flex items-center">
                            <i class="fas fa-times mr-2"></i>
                            Cancel
                        </a>
                        <button type="submit"
                            class="px-6 py-3 bg-app-accent hover:bg-app-accent-hover text-white rounded-lg transition-colors shadow-glow flex items-center">
                            <i class="fas fa-save mr-2"></i>
                            Update Trade
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <?php include __DIR__ . '/../footer.php'; ?>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Mettre en cache les éléments DOM
            const cryptoSelect = document.getElementById('crypto_select');
            const cryptoOptions = document.getElementById('crypto_options');
            const selectedCrypto = document.getElementById('selected_crypto');
            const cryptoIdInput = document.getElementById('crypto_id');
            const cryptoSymbol = document.getElementById('cryptoSymbol');
            const cryptoSymbolInput = document.getElementById('crypto_symbol');
            const cryptoMappedInstrumentInput = document.getElementById('crypto_mapped_instrument');
            const amountSymbol = document.getElementById('amount_symbol');
            const amountInput = document.getElementById('amount');
            const priceInput = document.getElementById('price');
            const totalValue = document.getElementById('totalValue');
            const amountDisplay = document.getElementById('amount_display');
            const symbolDisplay = document.getElementById('symbol_display');
            const priceDisplay = document.getElementById('price_display');
            const fetchPriceBtn = document.getElementById('fetchPriceBtn');
            const currentPriceDisplay = document.getElementById('priceDisplay');

            // Select personnalisé pour Crypto
            if (cryptoSelect) {
                cryptoSelect.addEventListener('click', function () {
                    cryptoOptions.classList.toggle('active');
                });

                // Fermer le menu déroulant en cliquant à l'extérieur
                document.addEventListener('click', function (event) {
                    if (!cryptoSelect.contains(event.target) && !cryptoOptions.contains(event.target)) {
                        cryptoOptions.classList.remove('active');
                    }
                });

                // Gérer la sélection d'option
                const options = document.querySelectorAll('.custom-select-option');
                options.forEach(option => {
                    option.addEventListener('click', function () {
                        const value = this.getAttribute('data-value');
                        const symbol = this.getAttribute('data-symbol');
                        const mappedInstrument = this.getAttribute('data-mapped-instrument');
                        const imageUrl = this.getAttribute('data-image');

                        // Mettre à jour les inputs cachés
                        cryptoIdInput.value = value;
                        cryptoSymbolInput.value = symbol;
                        cryptoMappedInstrumentInput.value = mappedInstrument;

                        // Mettre à jour l'affichage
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

                        // Mettre à jour le symbole pour le champ de quantité et autres affichages
                        if (cryptoSymbol) cryptoSymbol.textContent = symbol;
                        if (amountSymbol) amountSymbol.textContent = symbol;
                        if (symbolDisplay) symbolDisplay.textContent = symbol;

                        // Réinitialiser l'affichage du prix actuel
                        if (currentPriceDisplay) currentPriceDisplay.textContent = '--';

                        // Marquer comme sélectionné
                        options.forEach(opt => opt.classList.remove('selected'));
                        this.classList.add('selected');

                        // Fermer le menu déroulant
                        cryptoOptions.classList.remove('active');

                        // Calculer le total
                        calculateTotal();
                    });
                });
            }

            // Calculer la valeur totale
            function calculateTotal() {
                const amount = parseFloat(amountInput.value) || 0;
                const price = parseFloat(priceInput.value) || 0;
                const total = amount * price;

                totalValue.textContent = '$' + total.toFixed(2);

                // Mettre à jour l'affichage du calcul
                if (amountDisplay) amountDisplay.textContent = amount.toString();
                if (priceDisplay) priceDisplay.textContent = price.toString();
            }

            if (amountInput && priceInput && totalValue) {
                amountInput.addEventListener('input', calculateTotal);
                priceInput.addEventListener('input', calculateTotal);
            }

            // Récupérer le prix actuel
            if (fetchPriceBtn) {
                fetchPriceBtn.addEventListener('click', function () {
                    const symbol = cryptoSymbolInput.value;
                    if (!symbol) return;

                    // Afficher l'état de chargement
                    fetchPriceBtn.disabled = true;
                    fetchPriceBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
                    currentPriceDisplay.innerHTML = '<div class="shimmer h-6 w-16 rounded"></div>';

                    // Récupérer le prix de l'API Coindesk
                    fetchCryptoPrice(symbol)
                        .then(price => {
                            if (price) {
                                // Mettre à jour l'input du prix
                                priceInput.value = price;

                                // Mettre à jour l'affichage du prix actuel
                                currentPriceDisplay.innerHTML = `$${parseFloat(price).toFixed(2)}`;

                                // Ajouter un léger effet de surbrillance à l'input du prix
                                priceInput.classList.add('ring-2', 'ring-app-green/50');
                                setTimeout(() => {
                                    priceInput.classList.remove('ring-2', 'ring-app-green/50');
                                }, 2000);

                                // Recalculer le total
                                calculateTotal();
                            } else {
                                currentPriceDisplay.textContent = 'Not available';
                            }
                        })
                        .catch(error => {
                            console.error('Error fetching price:', error);
                            currentPriceDisplay.textContent = 'Error';
                        })
                        .finally(() => {
                            // Réinitialiser le bouton
                            fetchPriceBtn.disabled = false;
                            fetchPriceBtn.innerHTML = '<i class="fas fa-sync-alt"></i>';
                        });
                });

                // Récupérer le prix au chargement de la page
                const initialSymbol = cryptoSymbolInput.value;
                if (initialSymbol) {
                    currentPriceDisplay.innerHTML = '<div class="shimmer h-6 w-16 rounded"></div>';
                    fetchCryptoPrice(initialSymbol)
                        .then(price => {
                            if (price) {
                                currentPriceDisplay.textContent = `$${parseFloat(price).toFixed(2)}`;
                            } else {
                                currentPriceDisplay.textContent = 'Not available';
                            }
                        })
                        .catch(() => {
                            currentPriceDisplay.textContent = 'Not available';
                        });
                }
            }

            // Fonction pour récupérer le prix de la crypto
            async function fetchCryptoPrice(symbol) {
                try {
                    const response = await fetch('https://data-api.coindesk.com/asset/v2/metadata?assets=' + symbol + '&asset_lookup_priority=SYMBOL&groups=ID,BASIC,SUPPLY,PRICE,MKT_CAP,VOLUME,CHANGE,TOPLIST_RANK');
                    const data = await response.json();

                    if (data && data.Data && data.Data[symbol]) {
                        return data.Data[symbol].PRICE_USD;
                    }
                    return null;
                } catch (error) {
                    console.error('Error fetching crypto price:', error);
                    return null;
                }
            }

            // Style des boutons radio pour le type de trade
            const typeRadios = document.querySelectorAll('input[name="type"]');
            const typeOptions = document.querySelectorAll('.type-option');

            typeRadios.forEach(radio => {
                radio.addEventListener('change', function () {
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

            // Déclencher le style initial pour le radio coché
            typeOptions.forEach(option => {
                const input = option.querySelector('input');
                if (input.checked) {
                    option.classList.add('bg-app-card-hover', 'border-app-accent');
                }
            });

            // Initialiser l'affichage du calcul
            calculateTotal();
        });
    </script>
</body>

</html>