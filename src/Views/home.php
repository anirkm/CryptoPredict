<?php
$coins = ['BTC', 'ETH', 'SOL', 'ADA', 'BNB', 'XRP', 'TRX', 'TON', 'USDT'];
?>

<!DOCTYPE html>
<html lang="en" class="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CryptoPredict | Advanced Cryptocurrency Predictions & Portfolio Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        'accent': '#0070F3',
                        'dark': '#000000',
                        'light-dark': '#0A0A0A',
                        'card': '#111111',
                        'border': 'rgba(255, 255, 255, 0.1)'
                    },
                    animation: {
                        'ticker': 'ticker 30s linear infinite',
                        'fade-in': 'fadeIn 0.5s ease-out',
                        'slide-up': 'slideUp 0.5s ease-out',
                        'pulse-slow': 'pulse 4s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                    },
                    keyframes: {
                        ticker: {
                            '0%': { transform: 'translateX(100%)' },
                            '100%': { transform: 'translateX(-100%)' }
                        },
                        fadeIn: {
                            '0%': { opacity: '0' },
                            '100%': { opacity: '1' }
                        },
                        slideUp: {
                            '0%': { transform: 'translateY(20px)', opacity: '0' },
                            '100%': { transform: 'translateY(0)', opacity: '1' }
                        }
                    }
                }
            }
        }
    </script>
    <style>
        body {
            background-color: #000000;
            color: #FFFFFF;
            overflow-x: hidden;
        }

        .glass {
            background: rgba(10, 10, 10, 0.7);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.05);
        }

        .hover-scale {
            transition: all 0.3s ease;
        }

        .hover-scale:hover {
            transform: scale(1.02);
        }

        .ticker {
            overflow: hidden;
            white-space: nowrap;
            display: flex;
            justify-content: center;
            justify-items: center;
        }

        .ticker-content {
            display: inline-block;
        }

        .gradient-text {
            background: linear-gradient(90deg, #0070F3, #00C6FF);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .gradient-border {
            position: relative;
            border-radius: 0.5rem;
        }

        .gradient-border::before {
            content: "";
            position: absolute;
            inset: 0;
            border-radius: 0.5rem;
            padding: 1px;
            background: linear-gradient(90deg, #0070F3, #00C6FF);
            -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
            -webkit-mask-composite: xor;
            mask-composite: exclude;
            pointer-events: none;
        }

        .faq-content {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease, opacity 0.3s ease;
            opacity: 0;
        }

        .faq-content.active {
            max-height: 500px;
            opacity: 1;
        }

        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }

        ::-webkit-scrollbar-track {
            background: #0A0A0A;
        }

        ::-webkit-scrollbar-thumb {
            background: #333;
            border-radius: 3px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #555;
        }

        .chart-line {
            stroke-dasharray: 1000;
            stroke-dashoffset: 1000;
            animation: dash 3s ease-in-out forwards;
        }

        @keyframes dash {
            to {
                stroke-dashoffset: 0;
            }
        }

        .blur-bg {
            position: absolute;
            width: 150px;
            height: 150px;
            border-radius: 100%;
            background: #0070F3;
            filter: blur(80px);
            opacity: 0.15;
            z-index: 0;
        }
    </style>
</head>

<body class="bg-dark text-white antialiased">
    <?php include __DIR__ . '/header.php'; ?>

    <div class="fixed top-16 w-full glass py-2 z-40 border-b border-white/5">
        <div class="ticker">
            <div class="ticker-content">
                <?php
                foreach ($coins as $symbol):
                    $crypto = $cryptoData[$symbol] ?? null;
                    if (!$crypto)
                        continue;
                    $price = number_format($crypto['PRICE_USD'] ?? 0, 2);
                    $change = number_format($crypto['SPOT_MOVING_24_HOUR_CHANGE_PERCENTAGE_USD'] ?? 0, 1);
                    $colorClass = ($change >= 0) ? 'text-green-500' : 'text-red-500';
                    ?>
                    <span class="inline-flex items-center mx-4">
                        <img src="https://cryptologos.cc/logos/<?php echo strtolower($symbol); ?>-<?php echo strtolower($symbol); ?>-logo.png"
                            alt="<?php echo $symbol; ?>" class="w-5 h-5 mr-1">
                        <span class="font-medium"><?php echo $symbol; ?></span>
                        <span class="ml-1 <?php echo $colorClass; ?>">$<?php echo $price; ?></span>
                        <span class="ml-1 text-xs <?php echo $colorClass; ?>">
                            <?php echo $change >= 0 ? '+' : ''; ?>     <?php echo $change; ?>%
                        </span>
                    </span>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- Contenu principal -->
    <main class="pt-28 pb-16">
        <!-- Section Héros -->
        <section class="py-16 relative overflow-hidden">
            <div class="blur-bg top-20 left-1/4"></div>
            <div class="blur-bg bottom-20 right-1/4" style="background: #00C6FF;"></div>
            <div class="container mx-auto px-4 sm:px-6 lg:px-8 relative">
                <div class="flex flex-col md:flex-row items-center justify-between">
                    <div class="md:w-1/2 text-center md:text-left mb-12 md:mb-0 animate-slide-up">
                        <h1 class="text-5xl md:text-6xl font-bold leading-tight mb-6">
                            <span class="text-white">Predict.</span>
                            <span class="block gradient-text mt-2">Simulate.</span>
                            <span class="block text-white mt-2">Master Crypto.</span>
                        </h1>
                        <p class="text-xl text-gray-300 mb-8 max-w-lg">
                            Unlock the future of cryptocurrency trading with our advanced prediction algorithm and comprehensive portfolio simulation tools.
                        </p>
                        <div class="flex flex-col sm:flex-row gap-4 justify-center md:justify-start">
                            <a href="/register"
                                class="px-6 py-3 rounded-md bg-accent text-white font-medium hover:bg-accent/90 transition-all hover:translate-y-[-2px] shadow-lg shadow-accent/20">
                                Get Started Free
                            </a>
                        </div>
                    </div>
                    <div class="md:w-1/2 relative animate-fade-in">
                        <div class="relative w-full h-96 rounded-xl overflow-hidden gradient-border">
                            <div class="absolute inset-0 bg-gradient-to-br from-black/80 to-black/40 z-10"></div>
                            <img src="https://images.unsplash.com/photo-1621761191319-c6fb62004040" alt="Crypto Trading"
                                class="absolute inset-0 w-full h-full object-cover">
                            <div class="absolute bottom-0 left-0 right-0 p-6 z-20">
                                <div class="flex items-center justify-between mb-4">
                                    <div>
                                        <?php
                                        $btcData = $cryptoData['BTC'] ?? null;
                                        $btcName = $btcData['NAME'] ?? 'Bitcoin';
                                        ?>
                                        <h3 class="text-xl font-bold"><?php echo $btcName; ?> (BTC)</h3>
                                        <p class="text-sm text-gray-300">7-Day Prediction</p>
                                    </div>
                                    <div class="text-right">
                                        <?php
                                        $btcPrice = number_format($btcData['PRICE_USD'] ?? 0, 2);
                                        if (!($btc_prediction === null)) {
                                            $btc_prediction = number_format($btc_prediction, 2);
                                        } else {
                                            $btc_prediction = "No Data";
                                        }
                                        ?>
                                        <p class="text-2xl font-bold text-green-500">$<?php echo $btcPrice; ?></p>
                                        <p class="text-sm"><?php echo $btc_prediction; ?></p>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Statistiques -->
        <section class="py-12 glass">
            <div class="container mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                    <div class="text-center animate-fade-in" style="animation-delay: 0.1s;">
                        <p class="text-3xl md:text-4xl font-bold gradient-text">Multiple Indicators</p>
                        <p class="text-gray-400 mt-2">Predictions</p>
                    </div>
                    <div class="text-center animate-fade-in" style="animation-delay: 0.2s;">
                        <p class="text-3xl md:text-4xl font-bold gradient-text">Simulated Trading</p>
                        <p class="text-gray-400 mt-2">Practice Investments</p>
                    </div>
                    <div class="text-center animate-fade-in" style="animation-delay: 0.3s;">
                        <p class="text-3xl md:text-4xl font-bold gradient-text">Portfolio Tools</p>
                        <p class="text-gray-400 mt-2">Manage & Track</p>
                    </div>
                    <div class="text-center animate-fade-in" style="animation-delay: 0.4s;">
                        <p class="text-3xl md:text-4xl font-bold gradient-text">Real-Time</p>
                        <p class="text-gray-400 mt-2">Market Analysis</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Section Fonctionnalités -->
        <section class="py-20 relative">
            <div class="blur-bg top-1/4 left-1/3"></div>
            <div class="container mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <h2 class="text-3xl md:text-4xl font-bold mb-4">Key Features</h2>
                    <p class="text-xl text-gray-400 max-w-2xl mx-auto">Powerful tools to navigate the crypto landscape.
                    </p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="glass rounded-xl p-8 hover-scale border border-white/5 relative overflow-hidden group">
                        <div class="absolute inset-0 bg-gradient-to-br from-accent/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                        </div>
                        <div class="w-14 h-14 rounded-full bg-accent/10 flex items-center justify-center mb-6 relative z-10">
                            <i class="fas fa-robot text-2xl text-accent"></i>
                        </div>
                        <h3 class="text-2xl font-bold mb-4 relative z-10">Advanced Prediction Algorithm</h3>
                        <p class="text-gray-400 mb-6 relative z-10">Our algorithm leverages historical data and deterministic analysis to forecast market trends with high precision.</p>
                        <ul class="mt-4 space-y-3 relative z-10">
                            <li class="flex items-center text-gray-300"><i class="fas fa-check text-accent mr-3"></i>Deterministic Calculations</li>
                            <li class="flex items-center text-gray-300"><i class="fas fa-check text-accent mr-3"></i>Data-Driven Analysis</li>
                        </ul>
                    </div>
                    <div class="glass rounded-xl p-8 hover-scale border border-white/5 relative overflow-hidden group">
                        <div
                            class="absolute inset-0 bg-gradient-to-br from-accent/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                        </div>
                        <div
                            class="w-14 h-14 rounded-full bg-accent/10 flex items-center justify-center mb-6 relative z-10">
                            <i class="fas fa-chart-line text-2xl text-accent"></i>
                        </div>
                        <h3 class="text-2xl font-bold mb-4 relative z-10">Portfolio Simulation</h3>
                        <p class="text-gray-400 mb-6 relative z-10">Test your trading strategies and practice with
                            simulated investments.</p>
                        <ul class="mt-4 space-y-3 relative z-10">
                            <li class="flex items-center text-gray-300"><i
                                    class="fas fa-check text-accent mr-3"></i>Risk-Free Trading Practice</li>
                            <li class="flex items-center text-gray-300"><i
                                    class="fas fa-check text-accent mr-3"></i>Strategy Backtesting</li>
                        </ul>
                    </div>
                    <div class="glass rounded-xl p-8 hover-scale border border-white/5 relative overflow-hidden group">
                        <div
                            class="absolute inset-0 bg-gradient-to-br from-accent/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                        </div>
                        <div
                            class="w-14 h-14 rounded-full bg-accent/10 flex items-center justify-center mb-6 relative z-10">
                            <i class="fas fa-wallet text-2xl text-accent"></i>
                        </div>
                        <h3 class="text-2xl font-bold mb-4 relative z-10">Portfolio Management Tools</h3>
                        <p class="text-gray-400 mb-6 relative z-10">Track and optimize your crypto holdings with our
                            intuitive portfolio management platform.</p>
                        <ul class="mt-4 space-y-3 relative z-10">
                            <li class="flex items-center text-gray-300"><i
                                    class="fas fa-check text-accent mr-3"></i>Track Simulated Investments</li>
                            <li class="flex items-center text-gray-300"><i
                                    class="fas fa-check text-accent mr-3"></i>Performance Analytics (Future)</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <!-- Cryptomonnaies populaires -->
        <section class="py-20 glass">
            <div class="container mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-12">
                    <h2 class="text-3xl md:text-4xl font-bold mb-4">Popular Cryptocurrencies</h2>
                    <p class="text-xl text-gray-400 max-w-2xl mx-auto">Track the performance of leading
                        cryptocurrencies.</p>
                </div>
                <div class="overflow-x-auto rounded-xl border border-white/5">
                    <table class="w-full min-w-[800px]">
                        <thead>
                            <tr class="border-b border-white/10 bg-white/5">
                                <th class="py-4 px-6 text-left">#</th>
                                <th class="py-4 px-6 text-left">Name</th>
                                <th class="py-4 px-6 text-right">Price</th>
                                <th class="py-4 px-6 text-right">24h %</th>
                                <th class="py-4 px-6 text-right">Market Cap</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $rank = 1;
                            foreach ($coins as $symbol):
                                $crypto = $cryptoData[$symbol] ?? null;
                                if (!$crypto)
                                    continue;
                                $price = number_format($crypto['PRICE_USD'] ?? 0, 2);
                                $change = number_format($crypto['SPOT_MOVING_24_HOUR_CHANGE_PERCENTAGE_USD'] ?? 0, 1);
                                $marketCap = number_format(($crypto['CIRCULATING_MKT_CAP_USD'] ?? 0) / 1000000000, 2);
                                $changeColor = ($change >= 0) ? 'text-green-500' : 'text-red-500';
                                ?>
                                <tr class="border-b border-white/5 hover:bg-white/5 transition-colors">
                                    <td class="py-4 px-6"><?php echo $rank++; ?></td>
                                    <td class="py-4 px-6">
                                        <div class="flex items-center">
                                            <img src="https://cryptologos.cc/logos/<?php echo strtolower($symbol); ?>-<?php echo strtolower($symbol); ?>-logo.png"
                                                alt="<?php echo $crypto['NAME'] ?? $symbol; ?>" class="w-8 h-8 mr-3">
                                            <div>
                                                <p class="font-medium"><?php echo $crypto['NAME'] ?? $symbol; ?></p>
                                                <p class="text-sm text-gray-500"><?php echo $symbol; ?></p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-4 px-6 text-right font-medium">$<?php echo $price; ?></td>
                                    <td class="py-4 px-6 text-right <?php echo $changeColor; ?>">
                                        <?php echo $change >= 0 ? '+' : ''; ?>     <?php echo $change; ?>%
                                    </td>
                                    <td class="py-4 px-6 text-right">$<?php echo $marketCap; ?>B</td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <!-- Comment ça marche -->
        <section class="py-20 relative">
            <div class="blur-bg bottom-1/4 right-1/3"></div>
            <div class="container mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <h2 class="text-3xl md:text-4xl font-bold mb-4">How It Works</h2>
                    <p class="text-xl text-gray-400 max-w-2xl mx-auto">Three simple steps to start using our platform.
                    </p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="relative animate-fade-in" style="animation-delay: 0.1s;">
                        <div class="glass rounded-xl p-8 relative z-10 border border-white/5 h-full">
                            <div
                                class="w-12 h-12 rounded-full bg-accent flex items-center justify-center mb-6 text-white font-bold">
                                1</div>
                            <h3 class="text-xl font-bold mb-4">Create Your Account</h3>
                            <p class="text-gray-400">Sign up for free in seconds and access our intuitive platform.</p>
                        </div>
                        <div
                            class="absolute h-px w-full md:w-1/2 bg-gradient-to-r from-accent to-transparent top-1/2 left-full hidden md:block">
                        </div>
                    </div>
                    <div class="relative animate-fade-in" style="animation-delay: 0.3s;">
                        <div class="glass rounded-xl p-8 relative z-10 border border-white/5 h-full">
                            <div
                                class="w-12 h-12 rounded-full bg-accent flex items-center justify-center mb-6 text-white font-bold">
                                2</div>
                            <h3 class="text-xl font-bold mb-4">Take control of the platform</h3>
                            <p class="text-gray-400">Add your first trades.</p>
                        </div>
                        <div
                            class="absolute h-px w-full md:w-1/2 bg-gradient-to-r from-accent to-transparent top-1/2 left-full hidden md:block">
                        </div>
                    </div>
                    <div class="relative animate-fade-in" style="animation-delay: 0.5s;">
                        <div class="glass rounded-xl p-8 relative z-10 border border-white/5 h-full">
                            <div
                                class="w-12 h-12 rounded-full bg-accent flex items-center justify-center mb-6 text-white font-bold">
                                3</div>
                            <h3 class="text-xl font-bold mb-4">Get Predictions</h3>
                            <p class="text-gray-400">Access precise predictions to inform your simulated
                                investment strategies.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Témoignages -->
        <section class="py-20 glass">
            <div class="container mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <h2 class="text-3xl md:text-4xl font-bold mb-4">What Our Users Say</h2>
                    <p class="text-xl text-gray-400 max-w-2xl mx-auto">Discover how CryptoPredict is helping traders
                        simulate smarter investments.</p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="glass rounded-xl p-8 hover-scale border border-white/5 relative overflow-hidden">
                        <div class="absolute top-0 right-0 w-20 h-20 bg-accent/5 rounded-bl-full"></div>
                        <div class="flex items-center mb-6">
                            <div
                                class="w-12 h-12 rounded-full bg-accent/10 flex items-center justify-center text-accent font-bold">
                                JD</div>
                            <div class="ml-4">
                                <p class="font-medium">Jane Doe</p>
                                <p class="text-sm text-gray-400">Beginner Trader</p>
                            </div>
                            <div class="ml-auto text-yellow-400">
                                <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i
                                    class="fas fa-star"></i><i class="fas fa-star"></i>
                            </div>
                        </div>
                        <p class="text-gray-300 italic">"CryptoPredict has been amazing for practicing. The
                            predictions help me understand market trends without risking real money."</p>
                    </div>
                    <div class="glass rounded-xl p-8 hover-scale border border-white/5 relative overflow-hidden">
                        <div class="absolute top-0 right-0 w-20 h-20 bg-accent/5 rounded-bl-full"></div>
                        <div class="flex items-center mb-6">
                            <div
                                class="w-12 h-12 rounded-full bg-accent/10 flex items-center justify-center text-accent font-bold">
                                AS</div>
                            <div class="ml-4">
                                <p class="font-medium">Alex Smith</p>
                                <p class="text-sm text-gray-400">Experienced Trader</p>
                            </div>
                            <div class="ml-auto text-yellow-400">
                                <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i
                                    class="fas fa-star"></i><i class="fas fa-star-half-alt"></i>
                            </div>
                        </div>
                        <p class="text-gray-300 italic">"Simple interface and powerful simulation tools. I really
                            appreciate the prediction accuracy, it's helped refine my strategies."</p>
                    </div>
                    <div class="glass rounded-xl p-8 hover-scale border border-white/5 relative overflow-hidden">
                        <div class="absolute top-0 right-0 w-20 h-20 bg-accent/5 rounded-bl-full"></div>
                        <div class="flex items-center mb-6">
                            <div
                                class="w-12 h-12 rounded-full bg-accent/10 flex items-center justify-center text-accent font-bold">
                                KD</div>
                            <div class="ml-4">
                                <p class="font-medium">Kevin Durant</p>
                                <p class="text-sm text-gray-400">Crypto Enthusiast</p>
                            </div>
                            <div class="ml-auto text-yellow-400">
                                <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i
                                    class="fas fa-star"></i><i class="fas fa-star"></i>
                            </div>
                        </div>
                        <p class="text-gray-300 italic">"The simulated portfolio feature is a game-changer for learning.
                            CryptoPredict is essential for anyone serious about understanding crypto trading."</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- FAQ -->
        <section class="py-20 relative">
            <div class="blur-bg top-1/4 right-1/4"></div>
            <div class="container mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <h2 class="text-3xl md:text-4xl font-bold mb-4">Frequently Asked Questions</h2>
                    <p class="text-xl text-gray-400 max-w-2xl mx-auto">Everything you need to know to get started with
                        CryptoPredict.</p>
                </div>
                <div class="max-w-3xl mx-auto">
                    <div
                        class="glass rounded-xl p-6 mb-4 border border-white/5 hover:border-accent/30 transition-colors">
                        <button class="faq-toggle flex justify-between items-center w-full text-left">
                            <h3 class="text-xl font-medium">How accurate are the predictions?</h3>
                            <i class="fas fa-plus text-accent transition-transform"></i>
                        </button>
                        <div class="faq-content mt-4 text-gray-400">
                            <p>Our predictions are based on advanced artificial intelligence algorithms that analyze
                                millions of data points, including historical prices, trading volumes, market sentiment,
                                and on-chain indicators. While AI enhances accuracy, crypto markets are volatile, and
                                predictions are for educational simulation purposes only.</p>
                        </div>
                    </div>
                    <div
                        class="glass rounded-xl p-6 mb-4 border border-white/5 hover:border-accent/30 transition-colors">
                        <button class="faq-toggle flex justify-between items-center w-full text-left">
                            <h3 class="text-xl font-medium">What is simulated investment?</h3>
                            <i class="fas fa-plus text-accent transition-transform"></i>
                        </button>
                        <div class="faq-content mt-4 text-gray-400">
                            <p>Simulated investment allows you to practice trading and portfolio management without
                                risking real capital. You use virtual funds to make trades based on our AI predictions
                                and market data, helping you learn and refine your strategies in a risk-free
                                environment.</p>
                        </div>
                    </div>
                    <div
                        class="glass rounded-xl p-6 mb-4 border border-white/5 hover:border-accent/30 transition-colors">
                        <button class="faq-toggle flex justify-between items-center w-full text-left">
                            <h3 class="text-xl font-medium">Can I use CryptoPredict for real investing?</h3>
                            <i class="fas fa-plus text-accent transition-transform"></i>
                        </button>
                        <div class="faq-content mt-4 text-gray-400">
                            <p>CryptoPredict is designed as a simulation and educational tool to help users learn about
                                crypto markets and trading strategies. While we strive for accuracy in our AI
                                predictions, they are not financial advice and should not be used for real-money
                                investment decisions. Always consult with a professional financial advisor before making
                                any real investments.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <?php include __DIR__ . '/footer.php'; ?>

    <!-- Scripts -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // FAQ Accordion
            const faqToggles = document.querySelectorAll('.faq-toggle');
            faqToggles.forEach(toggle => {
                toggle.addEventListener('click', function () {
                    const content = this.nextElementSibling;
                    const icon = this.querySelector('i');
                    faqToggles.forEach(otherToggle => {
                        if (otherToggle !== toggle) {
                            const otherContent = otherToggle.nextElementSibling;
                            const otherIcon = otherToggle.querySelector('i');
                            otherContent.classList.remove('active');
                            otherIcon.classList.remove('fa-minus');
                            otherIcon.classList.add('fa-plus');
                        }
                    });
                    content.classList.toggle('active');
                    if (content.classList.contains('active')) {
                        icon.classList.remove('fa-plus');
                        icon.classList.add('fa-minus');
                    } else {
                        icon.classList.remove('fa-minus');
                        icon.classList.add('fa-plus');
                    }
                });
            });

            // Animation on scroll
            const animateOnScroll = function () {
                const elements = document.querySelectorAll('.animate-fade-in, .animate-slide-up');
                elements.forEach(element => {
                    const elementTop = element.getBoundingClientRect().top;
                    const elementVisible = 150;
                    if (elementTop < window.innerHeight - elementVisible) {
                        element.style.opacity = '1';
                        element.style.transform = 'translateY(0)';
                    }
                });
            };
            window.addEventListener('scroll', animateOnScroll);
            animateOnScroll();
        });

        function updateCryptoData() {
            fetch('https://data-api.coindesk.com/asset/v2/metadata?assets=BTC,ETH,SOL,ADA,BNB,XRP,TRX,TON,USDT,AVAX&asset_lookup_priority=SYMBOL&groups=ID,BASIC,SUPPLY,PRICE,MKT_CAP,VOLUME,CHANGE,TOPLIST_RANK')
                .then(response => response.json())
                .then(data => {
                    console.log(data);
                    const cryptoData = data.Data || {};

                    // Convertir l'objet cryptoData en tableau et trier par market cap décroissant
                    const sortedCoins = Object.entries(cryptoData)
                        .sort((a, b) => {
                            const mktCapA = a[1].CIRCULATING_MKT_CAP_USD || 0;
                            const mktCapB = b[1].CIRCULATING_MKT_CAP_USD || 0;
                            return mktCapB - mktCapA; // Ordre décroissant
                        })
                        .map(entry => entry[0]); // Extraire les symboles triés

                    // Mettre à jour le ticker
                    const tickerContent = document.querySelector('.ticker-content');
                    if (tickerContent) {
                        tickerContent.innerHTML = sortedCoins.map(symbol => {
                            const crypto = cryptoData[symbol] || {};
                            const price = (crypto.PRICE_USD || 0).toFixed(2);
                            const change = (crypto.SPOT_MOVING_24_HOUR_CHANGE_PERCENTAGE_USD || 0).toFixed(1);
                            const colorClass = change >= 0 ? 'text-green-500' : 'text-red-500';
                            return `
                        <span class="inline-flex items-center mx-4">
                            <img src="${crypto.LOGO_URL}"
                                 alt="${symbol}" class="w-5 h-5 mr-1">
                            <span class="font-medium">${symbol}</span>
                            <span class="ml-1 ${colorClass}">$${price}</span>
                            <span class="ml-1 text-xs ${colorClass}">${change >= 0 ? '+' : ''}${change}%</span>
                        </span>
                    `;
                        }).join('');
                    }

                    // Mettre à jour le tableau
                    const tableBody = document.querySelector('table tbody');
                    if (tableBody) {
                        tableBody.innerHTML = sortedCoins.map((symbol, index) => {
                            const crypto = cryptoData[symbol] || {};
                            const price = (crypto.PRICE_USD || 0).toFixed(2);
                            const change = (crypto.SPOT_MOVING_24_HOUR_CHANGE_PERCENTAGE_USD || 0).toFixed(1);
                            const marketCap = ((crypto.CIRCULATING_MKT_CAP_USD || 0) / 1000000000).toFixed(2);
                            const changeColor = change >= 0 ? 'text-green-500' : 'text-red-500';
                            return `
                        <tr class="border-b border-white/5 hover:bg-white/5 transition-colors">
                            <td class="py-4 px-6">${index + 1}</td>
                            <td class="py-4 px-6">
                                <div class="flex items-center">
                                    <img src="${crypto.LOGO_URL}"
                                         alt="${crypto.NAME || symbol}" class="w-8 h-8 mr-3">
                                    <div>
                                        <p class="font-medium">${crypto.NAME || symbol}</p>
                                        <p class="text-sm text-gray-500">${symbol}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-6 text-right font-medium">$${price}</td>
                            <td class="py-4 px-6 text-right ${changeColor}">${change >= 0 ? '+' : ''}${change}%</td>
                            <td class="py-4 px-6 text-right">$${marketCap}B</td>
                        </tr>
                    `;
                        }).join('');
                    }
                })
                .catch(error => console.error('Error fetching crypto data:', error));
        }

        updateCryptoData();


    </script>
</body>

</html>