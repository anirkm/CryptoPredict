<?php
require_once __DIR__ . '/../header.php';
?>

<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#000000">
    <title>Users Profil</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>

    <script>
    // Configuration précoce pour éviter le flash
    if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
        document.documentElement.classList.add('dark')
    } else {
        document.documentElement.classList.remove('dark')
    }
    </script>

    <script>
    tailwind.config = {
        darkMode: 'class',
        theme: {
            fontFamily: {
                'sans': ['Inter', 'system-ui', 'sans-serif'],
                'mono': ['ui-monospace', 'SFMono-Regular', 'monospace'],
            },
            extend: {
                colors: {
                    dark: {
                        'bg': '#000000',
                        'surface': '#0A0A0A',
                        'surface-hover': '#101010',
                        'border': 'rgba(255,255,255,0.05)',
                        'text': 'rgba(255,255,255,0.92)',
                        'text-secondary': 'rgba(255,255,255,0.60)',
                    },
                    primary: {
                        DEFAULT: '#6D28D9',
                        hover: '#5B21B6',
                        light: '#8B5CF6',
                        dark: '#4C1D95',
                        10: 'rgba(109, 40, 217, 0.1)',
                        20: 'rgba(109, 40, 217, 0.2)',
                    },
                    success: {
                        DEFAULT: '#10B981',
                        10: 'rgba(16, 185, 129, 0.1)',
                    },
                    error: {
                        DEFAULT: '#EF4444',
                        10: 'rgba(239, 68, 68, 0.1)',
                    },
                    warning: {
                        DEFAULT: '#F59E0B',
                        10: 'rgba(245, 158, 11, 0.1)',
                    },
                    info: {
                        DEFAULT: '#3B82F6',
                        10: 'rgba(59, 130, 246, 0.1)',
                    },
                },
                animation: {
                    'fadeIn': 'fadeIn 0.4s ease forwards',
                    'shimmer': 'shimmer 1.5s infinite',
                },
                keyframes: {
                    fadeIn: {
                        '0%': { opacity: 0, transform: 'translateY(5px)' },
                        '100%': { opacity: 1, transform: 'translateY(0)' },
                    },
                    shimmer: {
                        '0%': { backgroundPosition: '-200% 0' },
                        '100%': { backgroundPosition: '200% 0' },
                    },
                },
                boxShadow: {
                    'glow': '0 0 25px rgba(109, 40, 217, 0.15)',
                    'card': '0 4px 20px rgba(0, 0, 0, 0.25)',
                    'popover': '0 8px 30px rgba(0, 0, 0, 0.3)',
                },
            }
        }
    }
    </script>

    <style>
    html {
        scrollbar-width: thin;
        scrollbar-color: rgba(109, 40, 217, 0.2) rgba(5, 5, 7, 0.2);
    }

    body {
        background-color: #000000;
        color: rgba(255, 255, 255, 0.95);
        font-feature-settings: "ss01", "ss02", "ss03";
        overflow-x: hidden;
        min-height: 100vh;
    }

    /* Styles personnalisés */
    .glass-card {
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
    }

    .card-hover-effect {
        transition: all 0.2s ease-out;
        will-change: transform, box-shadow;
    }
    
    .card-hover-effect:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
    }

    .gradient-text {
        background: linear-gradient(to right, rgba(255, 255, 255, 0.95), rgba(255, 255, 255, 0.7));
        -webkit-background-clip: text;
        background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .gradient-border {
        position: relative;
        z-index: 0;
    }

    .gradient-border::before {
        content: "";
        position: absolute;
        inset: 0;
        padding: 1px;
        border-radius: inherit;
        background: linear-gradient(to right, rgba(109, 40, 217, 0.5), rgba(139, 92, 246, 0.5));
        mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
        -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
        -webkit-mask-composite: xor;
        mask-composite: exclude;
        z-index: -1;
    }

    .shimmer {
        background: linear-gradient(
            90deg,
            rgba(255, 255, 255, 0.03) 0%,
            rgba(255, 255, 255, 0.08) 50%,
            rgba(255, 255, 255, 0.03) 100%
        );
        background-size: 200% 100%;
        animation: shimmer 1.5s infinite;
    }

    /* Barre de défilement custom */
    ::-webkit-scrollbar {
        width: 4px;
        height: 4px;
    }

    ::-webkit-scrollbar-track {
        background: rgba(5, 5, 7, 0.2);
        border-radius: 4px;
    }

    ::-webkit-scrollbar-thumb {
        background: rgba(109, 40, 217, 0.2);
        border-radius: 4px;
    }

    ::-webkit-scrollbar-thumb:hover {
        background: rgba(109, 40, 217, 0.3);
    }

    .animate-delay-100 {
        animation-delay: 0.1s;
    }
    .animate-delay-200 {
        animation-delay: 0.2s;
    }
    .animate-delay-300 {
        animation-delay: 0.3s;
    }
    .animate-delay-400 {
        animation-delay: 0.4s;
    }

    /* Styles des tableaux */
    .dashboard-table td {
        padding: 0.875rem 1rem;
    }

    .dashboard-table tr {
        transition: background-color 0.15s ease;
    }

    .dashboard-table tbody tr:hover {
        background-color: rgba(255, 255, 255, 0.03);
    }

    /* Icônes */
    .crypto-avatar {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        background: linear-gradient(to bottom right, rgba(109, 40, 217, 0.05), rgba(139, 92, 246, 0.05));
        border: 1px solid rgba(139, 92, 246, 0.1);
    }

    .custom-transition {
        transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
    }

    /* Mode sombre */
    .dark .dark\:bg-dark-bg {
        background-color: #000000;
    }
    .dark .dark\:bg-dark-surface {
        background-color: #0A0A0A;
    }
    .dark .dark\:text-dark-text {
        color: rgba(255, 255, 255, 0.92);
    }
    .dark .dark\:text-dark-text-secondary {
        color: rgba(255, 255, 255, 0.60);
    }
    .dark .dark\:border-dark-border {
        border-color: rgba(255, 255, 255, 0.05);
    }

    /* Tableau réactif */
    @media (max-width: 768px) {
        .responsive-table-container {
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }
        
        .responsive-table {
            min-width: 650px;
        }
    }
    </style>
</head>

<body class="dark:bg-dark-bg">
<div id="app" class="min-h-screen flex flex-col pb-10">
    <div class=" flex-grow mx-auto w-full max-w-6xl px-4 sm:px-6">
        <main class="py-8 space-y-8 md:py-12">
            <!-- En-tête du profil -->
            <section class="opacity-0 animate-fadeIn">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6">
                    <div class="flex items-center">
                        <div class="crypto-avatar w-16 h-16 mr-5">
                            <?php if ($user['avatar']): ?>
                                    <img src="<?= htmlspecialchars($user['avatar']) ?>" alt="Avatar"
                                        class="h-full w-full object-cover">
                            <?php else: ?>
                                    <span class="text-3xl font-medium text-primary"><?= strtoupper(substr($user['username'], 0, 1)) ?></span>
                            <?php endif; ?>
                        </div>
                        <div>
                            <h1 class="text-3xl md:text-4xl font-bold tracking-tight gradient-text">
                                <?= htmlspecialchars($user['username']) ?>
                            </h1>
                            <p class="dark:text-dark-text-secondary text-sm font-light mt-1"><?= htmlspecialchars($user['email']) ?></p>
                        </div>
                    </div>
                    <a href="/users/settings"
                        class="inline-flex items-center gap-2 bg-primary hover:bg-primary-hover transition-colors py-2.5 px-5 rounded-lg font-medium text-sm">
                        <i class="fas fa-user-edit"></i>
                        <span>edit the profile</span>
                    </a>
                </div>
            </section>

            <!-- Cartes de statistiques -->
            <section class="grid grid-cols-2 md:grid-cols-4 gap-4 opacity-0 animate-fadeIn animate-delay-100">
                <div class="dark:bg-dark-surface rounded-xl p-5 border dark:border-dark-border card-hover-effect">
                    <div class="flex items-center mb-2">
                        <div class="w-8 h-8 rounded-lg bg-primary-10 flex items-center justify-center mr-3">
                            <i class="fas fa-chart-line text-primary"></i>
                        </div>
                        <p class="dark:text-dark-text-secondary text-xs font-medium">Total trades</p>
                    </div>
                    <p class="text-2xl font-semibold"><?= $stats['total_trades'] ?? '0' ?></p>
                </div>
                
                <div class="dark:bg-dark-surface rounded-xl p-5 border dark:border-dark-border card-hover-effect">
                    <div class="flex items-center mb-2">
                        <div class="w-8 h-8 rounded-lg bg-<?= ($stats['net_profit'] >= 0 ? 'success' : 'error') ?>-10 flex items-center justify-center mr-3">
                            <i class="fas fa-euro-sign text-<?= ($stats['net_profit'] >= 0 ? 'success' : 'error') ?>"></i>
                        </div>
                        <p class="dark:text-dark-text-secondary text-xs font-medium">Net gain/loss</p>
                    </div>
                    <p class="text-2xl font-semibold <?= ($stats['net_profit'] >= 0 ? 'text-success' : 'text-error') ?>">
                        <?= number_format($stats['net_profit'] ?? 0, 2, ',', ' ') ?> €
                    </p>
                </div>
                
                <div class="dark:bg-dark-surface rounded-xl p-5 border dark:border-dark-border card-hover-effect">
                    <div class="flex items-center mb-2">
                        <div class="w-8 h-8 rounded-lg bg-info-10 flex items-center justify-center mr-3">
                            <i class="fas fa-clock text-info"></i>
                        </div>
                        <p class="dark:text-dark-text-secondary text-xs font-medium">last trade</p>
                    </div>
                    <p class="text-2xl font-semibold"><?= $stats['last_trade'] ?? 'N/A' ?></p>
                </div>
                
                <div class="dark:bg-dark-surface rounded-xl p-5 border dark:border-dark-border card-hover-effect">
                    <div class="flex items-center mb-2">
                        <div class="w-8 h-8 rounded-lg bg-success-10 flex items-center justify-center mr-3">
                            <i class="fas fa-trophy text-success"></i>
                        </div>
                        <p class="dark:text-dark-text-secondary text-xs font-medium">Success rate</p>
                    </div>
                    <p class="text-2xl font-semibold text-success"><?= $stats['success_rate'] ?? '0' ?>%</p>
                </div>
            </section>

            <!-- Message d'absence de trades -->
            <?php if (isset($no_trades_message) && $no_trades_message): ?>
                    <div class="dark:bg-dark-surface rounded-xl border dark:border-dark-border p-6 opacity-0 animate-fadeIn animate-delay-200">
                        <div class="flex items-center">
                            <div class="w-10 h-10 rounded-full bg-info-10 flex items-center justify-center mr-4">
                                <i class="fas fa-info-circle text-info"></i>
                            </div>
                            <p class="dark:text-dark-text"><?= $no_trades_message ?></p>
                        </div>
                    </div>
            <?php endif; ?>

            <!-- Section Profil et Trades récents -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Section Profil -->
                <section class="md:col-span-1 opacity-0 animate-fadeIn animate-delay-200">
                    <div class="dark:bg-dark-surface rounded-xl border dark:border-dark-border p-6 h-full card-hover-effect">
                        <h2 class="text-lg font-medium dark:text-dark-text mb-4 flex items-center">
                            <i class="fas fa-user-circle mr-2 text-primary opacity-80"></i>
                            About
                        </h2>
                        <p class="dark:text-dark-text-secondary leading-relaxed">
                            <?= htmlspecialchars($user['bio'] ?? 'Aucune bio définie.') ?>
                        </p>
                    </div>
                </section>

                <!-- Section Trades récents -->
                <section class="md:col-span-2 opacity-0 animate-fadeIn animate-delay-300">
                    <div class="dark:bg-dark-surface rounded-xl border dark:border-dark-border p-6 h-full card-hover-effect">
                        <div class="flex items-center justify-between mb-4">
                            <h2 class="text-lg font-medium dark:text-dark-text flex items-center">
                                <i class="fas fa-chart-line mr-2 text-primary opacity-80"></i>
                                Recent Trades
                            </h2>
                        </div>

                        <?php if (!empty($recent_trades)): ?>
                                <div class="responsive-table-container">
                                    <table class="w-full responsive-table dashboard-table">
                                        <thead>
                                            <tr class="border-b dark:border-dark-border">
                                                <th class="text-left py-3 px-4 text-xs dark:text-dark-text-secondary uppercase font-semibold">Date</th>
                                                <th class="text-left py-3 px-4 text-xs dark:text-dark-text-secondary uppercase font-semibold">Crypto</th>
                                                <th class="text-left py-3 px-4 text-xs dark:text-dark-text-secondary uppercase font-semibold">Type</th>
                                                <th class="text-right py-3 px-4 text-xs dark:text-dark-text-secondary uppercase font-semibold">Amount</th>
                                                <th class="text-right py-3 px-4 text-xs dark:text-dark-text-secondary uppercase font-semibold">Price</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach (array_slice($recent_trades, 0, 5) as $trade): ?>
                                                    <tr class="border-b dark:border-dark-border last:border-b-0">
                                                        <td class="text-xs dark:text-dark-text-secondary">
                                                            <?= date('d M Y H:i', strtotime($trade['created_at'])) ?>
                                                        </td>
                                                        <td>
                                                            <div class="flex items-center">
                                                                <?php if ($trade['image_url']): ?>
                                                                        <img src="<?= htmlspecialchars($trade['image_url']) ?>" alt="<?= htmlspecialchars($trade['mapped_instrument']) ?>" class="w-6 h-6 rounded-full mr-2 object-cover">
                                                                <?php else: ?>
                                                                        <div class="w-6 h-6 rounded-full mr-2 flex items-center justify-center bg-primary-10">
                                                                            <i class="fas fa-coins text-primary text-xs"></i>
                                                                        </div>
                                                                <?php endif; ?>
                                                                <span class="font-medium dark:text-dark-text text-sm"><?= htmlspecialchars($trade['mapped_instrument']) ?></span>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <span class="inline-flex items-center justify-center px-2 py-1 rounded-full text-xs font-medium <?= $trade['type'] == 'buy' ? 'bg-success-10 text-success' : 'bg-error-10 text-error' ?>">
                                                                <?= $trade['type'] == 'buy' ? 'Achat' : 'Vente' ?>
                                                            </span>
                                                        </td>
                                                        <td class="text-right font-mono text-sm">
                                                            <?= number_format($trade['amount'], 6) ?>
                                                        </td>
                                                        <td class="text-right font-mono text-sm">
                                                            <?= number_format($trade['price'], 2) ?> €
                                                        </td>
                                                    </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                        <?php else: ?>
                                <div class="flex flex-col items-center justify-center py-8">
                                    <div class="w-16 h-16 flex items-center justify-center rounded-full bg-primary-10 mb-4">
                                        <i class="fas fa-chart-line text-2xl text-primary opacity-70"></i>
                                    </div>
                                    <p class="dark:text-dark-text-secondary">No recent trade.</p>
                                </div>
                        <?php endif; ?>
                    </div>
                </section>
            </div>

            <!-- Section Cryptos favorites -->
            <section class="opacity-0 animate-fadeIn animate-delay-400">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg font-medium dark:text-dark-text flex items-center">
                        <i class="fas fa-star mr-2 text-primary opacity-80"></i>
                        Cryptos Favorites
                    </h2>
                </div>

                <?php if (!empty($favorite_cryptos)): ?>
                        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
                            <?php foreach ($favorite_cryptos as $crypto): ?>
                                    <div class="dark:bg-dark-surface rounded-xl border dark:border-dark-border p-5 card-hover-effect gradient-border">
                                        <div class="flex items-center">
                                            <div class="crypto-avatar mr-4">
                                                <?php if ($crypto['image_url']): ?>
                                                        <img src="<?= htmlspecialchars($crypto['image_url']) ?>" alt="<?= htmlspecialchars($crypto['mapped_instrument']) ?>" class="w-full h-full object-cover">
                                                <?php else: ?>
                                                        <i class="fas fa-coins text-primary"></i>
                                                <?php endif; ?>
                                            </div>
                                            <div>
                                                <h3 class="font-medium dark:text-dark-text"><?= htmlspecialchars($crypto['mapped_instrument']) ?></h3>
                                                <div class="flex items-center mt-1">
                                                    <span class="text-xs dark:text-dark-text-secondary inline-flex items-center">
                                                        <i class="fas fa-exchange-alt mr-1.5 text-primary-light"></i>
                                                        <?= $crypto['trade_count'] ?> trades
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                            <?php endforeach; ?>
                        </div>
                <?php else: ?>
                        <div class="dark:bg-dark-surface rounded-xl border dark:border-dark-border p-10">
                            <div class="flex flex-col items-center justify-center">
                                <div class="w-16 h-16 flex items-center justify-center rounded-full bg-primary-10 mb-4">
                                    <i class="fas fa-star text-2xl text-primary opacity-70"></i>
                                </div>
                                <p class="dark:text-dark-text-secondary">No favorite crypto.</p>
                                <p class="dark:text-dark-text-secondary text-sm mt-1">Make trades to see your favorite cryptos appear.</p>
                            </div>
                        </div>
                <?php endif; ?>
            </section>

            <!-- Section Historique des Trades -->
            <section class="opacity-0 animate-fadeIn animate-delay-400">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-4">
                    <h2 class="text-lg font-medium dark:text-dark-text flex items-center">
                        <i class="fas fa-history mr-2 text-primary opacity-80"></i>
                        Trade history
                    </h2>

                    <div class="inline-flex items-center">
                        <div class="bg-dark-surface rounded-lg border dark:border-dark-border flex overflow-hidden p-0.5">
                            <a href="?page=1" class="filter-button px-4 py-2 text-sm font-medium rounded-md custom-transition <?= !isset($pagination['type']) ? 'bg-primary text-white' : 'text-dark-text-secondary hover:bg-white/5' ?>">
                                All
                            </a>
                            <a href="?page=1&type=buy" class="filter-button px-4 py-2 text-sm font-medium rounded-md custom-transition <?= $pagination['type'] === 'buy' ? 'bg-primary text-white' : 'text-dark-text-secondary hover:bg-white/5' ?>">
                                Buy
                            </a>
                            <a href="?page=1&type=sell" class="filter-button px-4 py-2 text-sm font-medium rounded-md custom-transition <?= $pagination['type'] === 'sell' ? 'bg-primary text-white' : 'text-dark-text-secondary hover:bg-white/5' ?>">
                                Sell
                            </a>
                        </div>
                    </div>
                </div>

                <?php if (!empty($paginated_trades)): ?>
                        <div class="dark:bg-dark-surface rounded-xl border dark:border-dark-border mb-6 overflow-hidden">
                            <div class="responsive-table-container">
                                <table class="w-full responsive-table dashboard-table">
                                    <thead>
                                        <tr class="border-b dark:border-dark-border">
                                            <th class="text-left py-3 px-4 text-xs dark:text-dark-text-secondary uppercase font-semibold">Date</th>
                                            <th class="text-left py-3 px-4 text-xs dark:text-dark-text-secondary uppercase font-semibold">Crypto</th>
                                            <th class="text-left py-3 px-4 text-xs dark:text-dark-text-secondary uppercase font-semibold">Type</th>
                                            <th class="text-right py-3 px-4 text-xs dark:text-dark-text-secondary uppercase font-semibold">Amount</th>
                                            <th class="text-right py-3 px-4 text-xs dark:text-dark-text-secondary uppercase font-semibold">Price</th>
                                            <th class="text-right py-3 px-4 text-xs dark:text-dark-text-secondary uppercase font-semibold"></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($paginated_trades as $trade): ?>
                                                <tr class="border-b dark:border-dark-border last:border-b-0">
                                                    <td class="text-xs dark:text-dark-text-secondary">
                                                        <?= date('d M Y H:i', strtotime($trade['created_at'])) ?>
                                                    </td>
                                                    <td>
                                                        <div class="flex items-center">
                                                            <?php if ($trade['image_url']): ?>
                                                                    <img src="<?= htmlspecialchars($trade['image_url']) ?>" alt="<?= htmlspecialchars($trade['mapped_instrument']) ?>" class="w-6 h-6 rounded-full mr-2 object-cover">
                                                            <?php else: ?>
                                                                    <div class="w-6 h-6 rounded-full mr-2 flex items-center justify-center bg-primary-10">
                                                                        <i class="fas fa-coins text-primary text-xs"></i>
                                                                    </div>
                                                            <?php endif; ?>
                                                            <span class="font-medium dark:text-dark-text text-sm"><?= htmlspecialchars($trade['mapped_instrument']) ?></span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span class="inline-flex items-center justify-center px-2 py-1 rounded-full text-xs font-medium <?= $trade['type'] == 'buy' ? 'bg-success-10 text-success' : 'bg-error-10 text-error' ?>">
                                                            <?= $trade['type'] == 'buy' ? 'Achat' : 'Vente' ?>
                                                        </span>
                                                    </td>
                                                    <td class="text-right font-mono text-sm">
                                                        <?= number_format($trade['amount'], 6) ?>
                                                    </td>
                                                    <td class="text-right font-mono text-sm">
                                                        <?= number_format($trade['price'], 2) ?> €
                                                    </td>
                                                    <td class="text-right">
                                                        <button class="p-2 rounded-full hover:bg-white/5 text-dark-text-secondary hover:text-dark-text transition-colors trade-details-btn" data-trade-id="<?= $trade['id'] ?>">
                                                            <i class="fas fa-ellipsis-h"></i>
                                                        </button>
                                                    </td>
                                                </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Pagination -->
                        <?php if ($pagination['total_pages'] > 1): ?>
                                <div class="flex justify-center mt-6">
                                    <nav class="inline-flex rounded-md shadow-sm -space-x-px overflow-hidden" aria-label="Pagination">
                                        <?php
                                        $typeParam = isset($pagination['type']) ? "&type={$pagination['type']}" : "";
                                        $prevDisabled = $pagination['current_page'] <= 1;
                                        $nextDisabled = $pagination['current_page'] >= $pagination['total_pages'];
                                        ?>
                                
                                        <a href="?page=1<?= $typeParam ?>" 
                                           class="relative inline-flex items-center px-3 py-2 dark:bg-dark-surface border dark:border-dark-border text-sm font-medium dark:text-dark-text-secondary hover:bg-white/5 custom-transition <?= $prevDisabled ? 'opacity-50 cursor-not-allowed' : '' ?>"
                                           <?= $prevDisabled ? 'aria-disabled="true"' : '' ?>>
                                            <span class="sr-only">Début</span>
                                            <i class="fas fa-angle-double-left"></i>
                                        </a>
                                
                                        <a href="?page=<?= max(1, $pagination['current_page'] - 1) ?><?= $typeParam ?>" 
                                           class="relative inline-flex items-center px-3 py-2 dark:bg-dark-surface border dark:border-dark-border text-sm font-medium dark:text-dark-text-secondary hover:bg-white/5 custom-transition <?= $prevDisabled ? 'opacity-50 cursor-not-allowed' : '' ?>"
                                           <?= $prevDisabled ? 'aria-disabled="true"' : '' ?>>
                                            <span class="sr-only">previous</span>
                                            <i class="fas fa-angle-left"></i>
                                        </a>
                                
                                        <?php
                                        $startPage = max(1, $pagination['current_page'] - 2);
                                        $endPage = min($pagination['total_pages'], $startPage + 4);

                                        if ($endPage - $startPage < 4) {
                                            $startPage = max(1, $endPage - 4);
                                        }

                                        for ($i = $startPage; $i <= $endPage; $i++):
                                            ?>
                                                <a href="?page=<?= $i ?><?= $typeParam ?>" 
                                                   class="relative inline-flex items-center px-4 py-2 dark:bg-dark-surface border dark:border-dark-border text-sm font-medium <?= $i === $pagination['current_page'] ? 'bg-primary text-white' : 'dark:text-dark-text-secondary hover:bg-white/5' ?> custom-transition">
                                                    <?= $i ?>
                                                </a>
                                        <?php endfor; ?>
                                
                                        <a href="?page=<?= min($pagination['total_pages'], $pagination['current_page'] + 1) ?><?= $typeParam ?>" 
                                           class="relative inline-flex items-center px-3 py-2 dark:bg-dark-surface border dark:border-dark-border text-sm font-medium dark:text-dark-text-secondary hover:bg-white/5 custom-transition <?= $nextDisabled ? 'opacity-50 cursor-not-allowed' : '' ?>"
                                           <?= $nextDisabled ? 'aria-disabled="true"' : '' ?>>
                                            <span class="sr-only">next</span>
                                            <i class="fas fa-angle-right"></i>
                                        </a>
                                
                                        <a href="?page=<?= $pagination['total_pages'] ?><?= $typeParam ?>" 
                                           class="relative inline-flex items-center px-3 py-2 dark:bg-dark-surface border dark:border-dark-border text-sm font-medium dark:text-dark-text-secondary hover:bg-white/5 custom-transition <?= $nextDisabled ? 'opacity-50 cursor-not-allowed' : '' ?>"
                                           <?= $nextDisabled ? 'aria-disabled="true"' : '' ?>>
                                            <span class="sr-only">Fin</span>
                                            <i class="fas fa-angle-double-right"></i>
                                        </a>
                                    </nav>
                                </div>
                        <?php endif; ?>
                <?php else: ?>
                        <div class="dark:bg-dark-surface rounded-xl border dark:border-dark-border p-10">
                            <div class="flex flex-col items-center justify-center">
                                <div class="w-16 h-16 flex items-center justify-center rounded-full bg-primary-10 mb-4">
                                    <i class="fas fa-history text-2xl text-primary opacity-70"></i>
                                </div>
                                <p class="dark:text-dark-text-secondary">No trade found.</p>
                                <p class="dark:text-dark-text-secondary text-sm mt-1">Change your filters or make your first trade.</p>
                            </div>
                        </div>
                <?php endif; ?>
            </section>
        </main>
    </div>
    <!-- Trade Details Modal (Masqué par défaut) -->
    <div id="tradeDetailsModal" class="fixed inset-0 bg-black/80 backdrop-blur-sm flex items-center justify-center z-50 hidden">
        <div class="dark:bg-dark-surface max-w-md w-full rounded-xl p-6 border dark:border-dark-border shadow-popover animate-fadeIn">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-medium dark:text-dark-text">Trade details</h3>
                <button id="closeTradeModal" class="p-2 rounded-full hover:bg-white/5 dark:text-dark-text-secondary hover:dark:text-dark-text transition-colors">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div id="tradeDetailsContent" class="space-y-4">
                <div class="flex items-center justify-center py-6">
                    <div class="animate-spin rounded-full h-8 w-8 border-2 border-primary border-t-transparent"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // Empêcher le FOUC (Flash de contenu non stylisé)
    document.documentElement.classList.add('dark');
    document.body.classList.add('dark:bg-dark-bg');
    
    // Afficher les sections animées avec un léger délai pour une belle entrée
    setTimeout(() => {
        document.querySelectorAll('.animate-fadeIn').forEach(element => {
            element.style.opacity = '1';
        });
    }, 100);
    
    // Gérer l'animation lors du défilement
    const animateOnScroll = () => {
        const elements = document.querySelectorAll('.animate-fadeIn');
        elements.forEach(element => {
            const elementTop = element.getBoundingClientRect().top;
            const elementVisible = 150;
            if (elementTop < window.innerHeight - elementVisible) {
                element.style.opacity = '1';
            }
        });
    };

    window.addEventListener('scroll', animateOnScroll);
    animateOnScroll(); // Déclencher au chargement de la page
    
    // Fonctionnalité de la modale de détails du trade
    const modal = document.getElementById('tradeDetailsModal');
    const closeBtn = document.getElementById('closeTradeModal');
    const detailsContent = document.getElementById('tradeDetailsContent');
    const detailButtons = document.querySelectorAll('.trade-details-btn');
    
    detailButtons.forEach(button => {
        button.addEventListener('click', function() {
            const tradeId = this.getAttribute('data-trade-id');
            
            modal.classList.remove('hidden');
            detailsContent.innerHTML = `
                <div class="flex items-center justify-center py-6">
                    <div class="animate-spin rounded-full h-8 w-8 border-2 border-primary border-t-transparent"></div>
                </div>
            `;
            
            setTimeout(() => {
                detailsContent.innerHTML = `
                    <div class="space-y-4 py-2">
                        <div class="flex justify-between items-center border-b dark:border-dark-border pb-3">
                            <span class="dark:text-dark-text-secondary text-sm">ID:</span>
                            <span class="font-medium dark:text-dark-text">#${tradeId}</span>
                        </div>
                        <div class="flex justify-between items-center border-b dark:border-dark-border pb-3">
                            <span class="dark:text-dark-text-secondary text-sm">Date:</span>
                            <span class="font-medium dark:text-dark-text">28 Mar 2023 14:32</span>
                        </div>
                        <div class="flex justify-between items-center border-b dark:border-dark-border pb-3">
                            <span class="dark:text-dark-text-secondary text-sm">Crypto:</span>
                            <div class="flex items-center">
                                <img src="https://cryptologos.cc/logos/bitcoin-btc-logo.png" alt="Bitcoin" class="w-5 h-5 rounded-full mr-2 object-cover">
                                <span class="font-medium dark:text-dark-text">Bitcoin (BTC)</span>
                            </div>
                        </div>
                        <div class="flex justify-between items-center border-b dark:border-dark-border pb-3">
                            <span class="dark:text-dark-text-secondary text-sm">Type:</span>
                            <span class="inline-flex items-center justify-center px-2 py-1 rounded-full text-xs font-medium bg-success-10 text-success">
                                Achat
                            </span>
                        </div>
                        <div class="flex justify-between items-center border-b dark:border-dark-border pb-3">
                            <span class="dark:text-dark-text-secondary text-sm">Montant:</span>
                            <span class="font-medium font-mono dark:text-dark-text">0.125000 BTC</span>
                        </div>
                        <div class="flex justify-between items-center border-b dark:border-dark-border pb-3">
                            <span class="dark:text-dark-text-secondary text-sm">Prix unitaire:</span>
                            <span class="font-medium font-mono dark:text-dark-text">42,500.00 €</span>
                        </div>
                        <div class="flex justify-between items-center border-b dark:border-dark-border pb-3">
                            <span class="dark:text-dark-text-secondary text-sm">Total:</span>
                            <span class="font-medium font-mono dark:text-dark-text">5,312.50 €</span>
                        </div>
                    </div>
                `;
            }, 400);
        });
    });
    
    closeBtn.addEventListener('click', function() {
        modal.classList.add('hidden');
    });
    
    // Fermer la modale en cliquant à l'extérieur
    modal.addEventListener('click', function(e) {
        if (e.target === modal) {
            modal.classList.add('hidden');
        }
    });

    // Fermer la modale avec la touche Échap
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
            modal.classList.add('hidden');
        }
    });
});
</script>

<?php require_once __DIR__ . '/../footer.php'; ?>
</body>
</html>
