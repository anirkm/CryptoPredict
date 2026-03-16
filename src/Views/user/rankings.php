<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CryptoPredict · User Rankings</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap">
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
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        .rank-item {
            animation: slideIn 0.4s ease-out forwards;
            opacity: 0;
        }
        /* Styles des badges */
        .badge-gold {
            background: linear-gradient(135deg, #FFD700, #FFA500);
            color: #000;
        }
        .badge-silver {
            background: linear-gradient(135deg, #C0C0C0, #A9A9A9);
            color: #000;
        }
        .badge-bronze {
            background: linear-gradient(135deg, #CD7F32, #A05721);
            color: #fff;
        }
        
        @keyframes shine {
            0% {
                transform: scale(1);
                opacity: 1;
            }
            50% {
                transform: scale(1.1);
                opacity: 0.9;
            }
            100% {
                transform: scale(1);
                opacity: 1;
            }
        }
        .medal {
            display: inline-block;
            animation: shine 2s infinite;
        }
        #medal-1 { animation-delay: 0s; }
        #medal-2 { animation-delay: 0.3s; }
        #medal-3 { animation-delay: 0.6s; }

        @keyframes pulse {
            0%, 100% {
                box-shadow: 0 0 0 0 rgba(109, 40, 217, 0.4);
            }
            50% {
                box-shadow: 0 0 10px 3px rgba(109, 40, 217, 0.6);
            }
        }
        .your-rank {
            animation: pulse 2s infinite;
        }
        /* Suivi de progression */
        .progress-track {
            height: 4px;
            background: rgba(255, 255, 255, 0.1);
            width: 100%;
            border-radius: 2px;
            overflow: hidden;
            position: relative;
        }
        .progress-fill {
            height: 100%;
            background: #6D28D9;
            border-radius: 2px;
            transition: width 1s ease;
        }
        .trophy-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 24px;
            height: 24px;
            border-radius: 50%;
        }
        /* Avatar utilisateur */
        .user-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            object-fit: cover;
            background: rgba(255, 255, 255, 0.05);
        }
        .profile-avatar {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            object-fit: cover;
            background: rgba(255, 255, 255, 0.05);
        }
        /* Sélecteur d'onglet */
        .tab-active {
            background: rgba(109, 40, 217, 0.15);
            border-color: rgba(109, 40, 217, 0.3);
            color: #fff;
        }
    </style>
</head>

<body class="font-sans antialiased tracking-tight min-h-screen bg-app-bg text-app-text">
    <?php include __DIR__ . '/../header.php'; ?>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 md:py-12 space-y-8 md:space-y-10">

        <!-- En-tête de la page -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8 animate-fade-in">
            <div class="space-y-2 mb-6 md:mb-0">
                <h1 class="text-4xl md:text-5xl font-bold tracking-tight gradient-text">Trader Rankings</h1>
                <p class="text-app-text-secondary text-base font-light">Compare your trading performance with others.</p>
            </div>

            <!-- Sélecteur de type de vue -->
            <div class="flex items-center space-x-2 bg-app-card p-1 rounded-full">
                <a href="?view=roi" class="px-4 py-2 rounded-full text-sm font-medium <?= $viewType === 'roi' ? 'tab-active' : 'text-app-text-secondary hover:text-white' ?> transition-colors">
                    ROI Ranking
                </a>
                <a href="?view=profit" class="px-4 py-2 rounded-full text-sm font-medium <?= $viewType === 'profit' ? 'tab-active' : 'text-app-text-secondary hover:text-white' ?> transition-colors">
                    Profit Ranking
                </a>
            </div>
        </div>

        <?php if (isset($_SESSION['info'])): ?>
            <div class="bg-app-card border border-app-border rounded-xl p-4 mb-6 animate-fade-in">
                <div class="flex items-center">
                    <i class="fas fa-info-circle text-app-accent mr-3 text-lg"></i>
                    <p class="text-sm text-app-text-secondary"><?= $_SESSION['info']; ?></p>
                </div>
            </div>
            <?php unset($_SESSION['info']); ?>
        <?php endif; ?>

        <!-- Carte de votre classement -->
        <div class="card p-6 md:p-8 animate-fade-in">
            <h2 class="text-xl font-semibold text-white mb-6 flex items-center">
                <i class="fas fa-trophy text-app-accent mr-3"></i>
                Your Ranking
            </h2>

            <?php if ($hasRankingData): ?>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- Infos du profil -->
                    <div class="flex items-center">
                        <div class="mr-5">
                            <?php if ($user['avatar']): ?>
                                <img src="<?= htmlspecialchars($user['avatar']) ?>" alt="Avatar" class="profile-avatar">
                            <?php else: ?>
                                <div class="profile-avatar flex items-center justify-center bg-app-accent/10 text-app-accent text-3xl">
                                    <i class="fas fa-user"></i>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div>
                            <h3 class="text-xl font-semibold text-white"><?= htmlspecialchars($user['username']) ?></h3>
                            <p class="text-app-text-secondary">Member since <?= date('M Y', strtotime($user['created_at'])) ?></p>

                            <div class="mt-3 flex items-center">
                                <?php if ($viewType === 'roi'): ?>
                                    <?php if ($userRoiRanking && $userRoiRanking['classement'] <= 3): ?>
                                        <span class="trophy-icon badge-<?= $userRoiRanking['classement'] === 1 ? 'gold' : ($userRoiRanking['classement'] === 2 ? 'silver' : 'bronze') ?> mr-2">
                                            <i class="fas fa-trophy"></i>
                                        </span>
                                    <?php endif; ?>
                                    <span class="your-rank bg-app-accent/10 text-app-accent px-3 py-1 rounded-full text-sm font-medium">
                                        Rank #<?= $userRoiRanking ? number_format($userRoiRanking['classement']) : 'N/A' ?>
                                    </span>
                                <?php else: ?>
                                    <?php if ($userProfitRanking && $userProfitRanking['classement'] <= 3): ?>
                                        <span class="trophy-icon badge-<?= $userProfitRanking['classement'] === 1 ? 'gold' : ($userProfitRanking['classement'] === 2 ? 'silver' : 'bronze') ?> mr-2">
                                            <i class="fas fa-trophy"></i>
                                        </span>
                                    <?php endif; ?>
                                    <span class="your-rank bg-app-accent/10 text-app-accent px-3 py-1 rounded-full text-sm font-medium">
                                        Rank #<?= $userProfitRanking ? number_format($userProfitRanking['classement']) : 'N/A' ?>
                                    </span>
                                <?php endif; ?>
                                <span class="ml-2 text-app-text-secondary text-sm">
                                    Top <?= $viewType === 'roi' ?
                                        ($userRoiRanking ? $userRoiRanking['percentile'] : 'N/A') :
                                        ($userProfitRanking ? $userProfitRanking['percentile'] : 'N/A') ?>%
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Stats -->
                    <div class="flex flex-col justify-center">
                        <div class="grid grid-cols-2 gap-4">
                            <div class="bg-app-card/50 rounded-lg p-4">
                                <div class="text-app-text-secondary text-xs mb-1">
                                    <?= $viewType === 'roi' ? 'Your ROI' : 'Your Net Profit' ?>
                                </div>
                                <div class="text-2xl font-bold flex items-center">
                                    <?php if ($viewType === 'roi'): ?>
                                        <?php
                                            $roiValue = $userRoiRanking ? $userRoiRanking['roi'] : 0;
                                            $roiClass = $roiValue >= 0 ? 'text-app-green' : 'text-app-red';
                                        ?>
                                        <span class="<?= $roiClass ?>">
                                            <?= $userRoiRanking ? number_format($userRoiRanking['roi'], 2) : 'N/A' ?>%
                                        </span>
                                    <?php else: ?>
                                        <?php
                                            $profitValue = $userProfitRanking ? $userProfitRanking['net_profit'] : 0;
                                            $profitClass = $profitValue >= 0 ? 'text-app-green' : 'text-app-red';
                                        ?>
                                        <span class="<?= $profitClass ?>">
                                            $<?= $userProfitRanking ? number_format($userProfitRanking['net_profit'], 2) : 'N/A' ?>
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="bg-app-card/50 rounded-lg p-4">
                                <div class="text-app-text-secondary text-xs mb-1">
                                    Outperforming
                                </div>
                                <div class="text-2xl font-bold">
                                    <?php if ($viewType === 'roi' && $userRoiRanking): ?>
                                        <?= number_format(100 - $userRoiRanking['percentile'], 1) ?>%
                                    <?php elseif ($viewType === 'profit' && $userProfitRanking): ?>
                                        <?= number_format(100 - $userProfitRanking['percentile'], 1) ?>%
                                    <?php else: ?>
                                        N/A
                                    <?php endif; ?>
                                </div>
                                <div class="mt-2">
                                    <div class="progress-track">
                                        <?php
                                            $percentile = 0;
                                            if ($viewType === 'roi' && $userRoiRanking) {
                                                $percentile = 100 - $userRoiRanking['percentile'];
                                            } elseif ($viewType === 'profit' && $userProfitRanking) {
                                                $percentile = 100 - $userProfitRanking['percentile'];
                                            }
                                        ?>
                                        <div class="progress-fill" style="width: <?= $percentile ?>%"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4 mt-4">
                            <div class="bg-app-card/50 rounded-lg p-4">
                                <div class="text-app-text-secondary text-xs mb-1">
                                    Total Cost
                                </div>
                                <div class="text-lg font-bold">
                                    $<?= $viewType === 'roi' ?
                                        ($userRoiRanking ? number_format($userRoiRanking['total_cost'], 2) : 'N/A') :
                                        ($userProfitRanking ? number_format($userProfitRanking['total_cost'], 2) : 'N/A') ?>
                                </div>
                            </div>

                            <div class="bg-app-card/50 rounded-lg p-4">
                                <div class="text-app-text-secondary text-xs mb-1">
                                    Total Return
                                </div>
                                <div class="text-lg font-bold">
                                    $<?= $viewType === 'roi' ?
                                        ($userRoiRanking ? number_format($userRoiRanking['total_return'], 2) : 'N/A') :
                                        ($userProfitRanking ? number_format($userProfitRanking['total_return'], 2) : 'N/A') ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <div class="flex flex-col items-center justify-center py-8">
                    <div class="w-16 h-16 rounded-full bg-app-card-hover flex items-center justify-center mb-4">
                        <i class="fas fa-chart-line text-app-text-secondary text-xl"></i>
                    </div>
                    <h3 class="text-lg font-medium mb-2">No ranking data yet</h3>
                    <p class="text-app-text-secondary max-w-md text-center mb-5">
                        Start trading to earn your place in the rankings! Your performance will be tracked and compared with other traders.
                    </p>
                    <a href="/users/trades/add" class="px-5 py-2 bg-app-accent hover:bg-app-accent-hover text-white rounded-lg flex items-center transition-all">
                        <i class="fas fa-plus mr-2"></i>
                        Create your first trade
                    </a>
                </div>
            <?php endif; ?>
        </div>

        <!-- Aperçu du classement -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Tableau de classement -->
            <div class="lg:col-span-2 card animate-fade-in delay-100">
                <div class="p-6 border-b border-app-border">
                    <h2 class="text-lg font-semibold text-white flex items-center">
                        <i class="fas fa-medal text-app-yellow mr-3"></i>
                        <?= $viewType === 'roi' ? 'ROI Leaderboard' : 'Profit Leaderboard' ?>
                    </h2>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="border-b border-app-border">
                                <th class="py-4 px-6 text-left text-xs font-medium text-app-text-secondary uppercase tracking-wider">Rank</th>
                                <th class="py-4 px-6 text-left text-xs font-medium text-app-text-secondary uppercase tracking-wider">Trader</th>
                                <th class="py-4 px-6 text-right text-xs font-medium text-app-text-secondary uppercase tracking-wider">
                                    <?= $viewType === 'roi' ? 'ROI' : 'Net Profit' ?>
                                </th>
                                <th class="py-4 px-6 text-right text-xs font-medium text-app-text-secondary uppercase tracking-wider">
                                    Total Volume
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($topUsers as $index => $rankUser): ?>
                                <?php
                                    $isCurrentUser = $rankUser['user_id'] == $_SESSION['user_id'];
                                    $delay = $index * 0.05;
                                ?>
                                <tr class="border-b border-app-border <?= $isCurrentUser ? 'bg-app-accent/10' : '' ?> hover:bg-app-card-hover transition-colors rank-item" style="animation-delay: <?= $delay ?>s;">
                                    <td class="py-4 px-6 whitespace-nowrap">
                                        <?php if ($rankUser['classement'] <= 3): ?>
                                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-full
                                                <?= $rankUser['classement'] === 1 ? 'badge-gold' : ($rankUser['classement'] === 2 ? 'badge-silver' : 'badge-bronze') ?>
                                            ">
                                                <span id="medal-<?= $rankUser['classement'] ?>" class="medal">
                                                    <?= $rankUser['classement'] ?>
                                                </span>
                                            </span>
                                        <?php else: ?>
                                            <span class="text-app-text"><?= $rankUser['classement'] ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="py-4 px-6 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <?php if ($rankUser['avatar']): ?>
                                                <img src="<?= htmlspecialchars($rankUser['avatar']) ?>" alt="Avatar" class="user-avatar mr-3">
                                            <?php else: ?>
                                                <div class="user-avatar flex items-center justify-center bg-app-accent/10 text-app-accent mr-3">
                                                    <i class="fas fa-user"></i>
                                                </div>
                                            <?php endif; ?>
                                            <span class="<?= $isCurrentUser ? 'font-semibold text-white' : '' ?>"><?= htmlspecialchars($rankUser['username']) ?></span>
                                            <?php if ($isCurrentUser): ?>
                                                <span class="ml-2 text-xs text-app-accent">(You)</span>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td class="py-4 px-6 text-right whitespace-nowrap">
                                        <?php if ($viewType === 'roi'): ?>
                                            <?php $roiClass = $rankUser['roi'] >= 0 ? 'text-app-green' : 'text-app-red'; ?>
                                            <span class="<?= $roiClass ?> font-semibold"><?= number_format($rankUser['roi'], 2) ?>%</span>
                                        <?php else: ?>
                                            <?php $profitClass = $rankUser['net_profit'] >= 0 ? 'text-app-green' : 'text-app-red'; ?>
                                            <span class="<?= $profitClass ?> font-semibold">$<?= number_format($rankUser['net_profit'], 2) ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="py-4 px-6 text-right whitespace-nowrap">
                                        $<?= number_format($rankUser['total_cost'] + $rankUser['total_return'], 2) ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>

                            <?php if (empty($topUsers)): ?>
                                <tr>
                                    <td colspan="4" class="py-8 text-center text-app-text-secondary">No ranking data available yet</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Graphique de distribution -->
            <div class="card p-6 animate-fade-in delay-200">
                <h2 class="text-lg font-semibold text-white flex items-center mb-6">
                    <i class="fas fa-chart-pie text-app-accent mr-3"></i>
                    <?= $viewType === 'roi' ? 'ROI Distribution' : 'Profit Distribution' ?>
                </h2>

                <div id="distribution-chart" class="h-80"></div>

                <div class="mt-6">
                    <div class="grid grid-cols-2 gap-4">
                        <div class="bg-app-card/50 rounded-lg p-4">
                            <div class="text-app-text-secondary text-xs mb-1">
                                Traders Ranked
                            </div>
                            <div class="text-lg font-semibold">
                                <?= number_format($stats['total_users']) ?>
                            </div>
                        </div>

                        <div class="bg-app-card/50 rounded-lg p-4">
                            <div class="text-app-text-secondary text-xs mb-1">
                                <?= $viewType === 'roi' ? 'Average ROI' : 'Average Profit' ?>
                            </div>
                            <div class="text-lg font-semibold">
                                <?php if ($viewType === 'roi'): ?>
                                    <?= number_format($stats['avg_roi'], 2) ?>%
                                <?php else: ?>
                                    $<?= number_format($stats['avg_profit'], 2) ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 p-4 rounded-lg bg-app-card/50">
                        <div class="text-app-text-secondary text-xs mb-1">
                            <?= $viewType === 'roi' ? 'Highest ROI Achieved' : 'Highest Profit Achieved' ?>
                        </div>
                        <div class="text-lg font-bold flex items-center">
                            <?php if ($viewType === 'roi'): ?>
                                <span class="text-app-green"><?= number_format($stats['max_roi'], 2) ?>%</span>
                            <?php else: ?>
                                <span class="text-app-green">$<?= number_format($stats['max_profit'], 2) ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Conseils pour améliorer votre classement -->
        <div class="card p-6 md:p-8 animate-fade-in delay-300">
            <h2 class="text-lg font-semibold text-white mb-6 flex items-center">
                <i class="fas fa-lightbulb text-app-yellow mr-3"></i>
                Tips to Improve Your Ranking
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-app-card/50 rounded-xl p-5 hover:bg-app-card-hover transition-all">
                    <div class="w-10 h-10 rounded-full bg-app-green/10 flex items-center justify-center mb-4">
                        <i class="fas fa-chart-line text-app-green"></i>
                    </div>
                    <h3 class="text-white font-medium mb-2">Use Technical Analysis</h3>
                    <p class="text-app-text-secondary text-sm">
                        Study charts and indicators to identify profitable trading opportunities and improve your win rate.
                    </p>
                </div>

                <div class="bg-app-card/50 rounded-xl p-5 hover:bg-app-card-hover transition-all">
                    <div class="w-10 h-10 rounded-full bg-app-blue/10 flex items-center justify-center mb-4">
                        <i class="fas fa-shield-alt text-app-blue"></i>
                    </div>
                    <h3 class="text-white font-medium mb-2">Manage Risk Effectively</h3>
                    <p class="text-app-text-secondary text-sm">
                        Set proper stop-losses and take-profits to protect your capital and maximize returns.
                    </p>
                </div>

                <div class="bg-app-card/50 rounded-xl p-5 hover:bg-app-card-hover transition-all">
                    <div class="w-10 h-10 rounded-full bg-app-accent/10 flex items-center justify-center mb-4">
                        <i class="fas fa-brain text-app-accent"></i>
                    </div>
                    <h3 class="text-white font-medium mb-2">Develop a Strategy</h3>
                    <p class="text-app-text-secondary text-sm">
                        Create and follow a consistent trading strategy instead of making emotional decisions.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <?php include __DIR__ . '/../footer.php'; ?>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Graphique de distribution
            const distributionOptions = {
                series: [{
                    name: 'Traders',
                    data: <?= $distribution['counts'] ?>
                }],
                chart: {
                    type: 'bar',
                    height: 320,
                    fontFamily: '"Plus Jakarta Sans", sans-serif',
                    toolbar: {
                        show: false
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
                },
                colors: ['#6D28D9'],
                plotOptions: {
                    bar: {
                        borderRadius: 6,
                        distributed: true,
                        columnWidth: '70%',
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
                            show: true
                        }
                    }
                },
                xaxis: {
                    categories: <?= $distribution['categories'] ?>,
                    labels: {
                        style: {
                            colors: 'rgba(255, 255, 255, 0.7)',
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
                            colors: 'rgba(255, 255, 255, 0.7)',
                            fontFamily: '"Plus Jakarta Sans", sans-serif',
                        },
                        formatter: function(value) {
                            return Math.round(value);
                        }
                    }
                },
                tooltip: {
                    theme: 'dark',
                    y: {
                        formatter: function(value) {
                            return value + ' traders';
                        }
                    },
                    style: {
                        fontFamily: '"Plus Jakarta Sans", sans-serif',
                    }
                }
            };

            if (document.getElementById('distribution-chart')) {
                const distributionChart = new ApexCharts(document.getElementById('distribution-chart'), distributionOptions);
                distributionChart.render();
            }

            // Ajouter une animation aux éléments lorsqu'ils deviennent visibles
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