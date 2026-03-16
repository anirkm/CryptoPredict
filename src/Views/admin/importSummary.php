<!DOCTYPE html>
<html lang="fr" class="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CryptoPredict · Import Results</title>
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

        .delay-100 {
            animation-delay: 0.1s;
        }

        .delay-200 {
            animation-delay: 0.2s;
        }

        .delay-300 {
            animation-delay: 0.3s;
        }

        /* Animation de prévisualisation de fichier */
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

        /* Pillules */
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

        .pill-success {
            background-color: rgba(16, 185, 129, 0.1);
            color: #10B981;
        }

        .pill-failed {
            background-color: rgba(239, 68, 68, 0.1);
            color: #EF4444;
        }

        /* Animations du tableau de bord */
        .animate-slide-in {
            animation: slideIn 0.6s ease-out;
        }

        /* Effet de survol du tableau de bord */
        .hover-lift {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .hover-lift:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.7);
        }
    </style>
</head>

<body class="font-sans antialiased tracking-tight min-h-screen bg-app-bg text-app-text flex flex-col">
    <div class="flex-1">
        <?php require_once __DIR__ . '/../header.php'; ?>

        <!-- Section Héros -->
        <div class="relative overflow-hidden mb-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8">
                <div class="text-center sm:text-left animate-fade-in">
                    <h1 class="text-5xl md:text-6xl font-bold tracking-tight gradient-text mb-2">Import Results</h1>
                    <p class="text-app-text-secondary text-lg font-light max-w-2xl flex items-center">
                        <span class="mr-2">Processed on</span>
                        <span class="text-white"><?php echo date('F j, Y \a\t g:i A', $stats['timestamp']); ?></span>
                    </p>
                </div>
            </div>
            <div class="absolute -top-24 -right-24 w-96 h-96 bg-app-accent/5 rounded-full filter blur-3xl"></div>
            <div class="absolute -bottom-32 -left-32 w-96 h-96 bg-app-accent/5 rounded-full filter blur-3xl"></div>
        </div>

        <!-- Cartes récapitulatives des statistiques -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 pb-16">
            <!-- Stats Summary Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10 animate-fade-in">
                <!-- Total des éléments -->
                <div class="card p-6 hover-lift">
                    <h2 class="text-app-text-secondary text-sm uppercase tracking-wider font-medium mb-2">Total Items</h2>
                    <div class="flex items-end justify-between">
                        <div class="text-3xl font-bold"><?php echo $stats['total_items']; ?></div>
                        <div class="flex space-x-1">
                            <div class="h-6 w-1 rounded-full bg-app-blue" style="opacity: 0.3;"></div>
                            <div class="h-8 w-1 rounded-full bg-app-blue" style="opacity: 0.5;"></div>
                            <div class="h-10 w-1 rounded-full bg-app-blue" style="opacity: 0.7;"></div>
                            <div class="h-12 w-1 rounded-full bg-app-blue"></div>
                        </div>
                    </div>
                </div>

                <!-- Taux de réussite -->
                <div class="card p-6 hover-lift">
                    <h2 class="text-app-text-secondary text-sm uppercase tracking-wider font-medium mb-2">Success Rate</h2>
                    <div class="flex items-end justify-between">
                        <div class="text-3xl font-bold"><?php echo $stats['total_items'] > 0 ? round(($stats['total_success'] / $stats['total_items']) * 100) : 0; ?>%</div>
                        <div class="text-right">
                            <div class="flex items-center text-app-green">
                                <span class="mr-1"><?php echo $stats['total_success']; ?></span>
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <div class="flex items-center text-app-red">
                                <span class="mr-1"><?php echo $stats['total_failed']; ?></span>
                                <i class="fas fa-times-circle"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Utilisateurs -->
                <div class="card p-6 hover-lift">
                    <h2 class="text-app-text-secondary text-sm uppercase tracking-wider font-medium mb-2">Users</h2>
                    <div class="flex items-end justify-between">
                        <div class="text-3xl font-bold"><?php echo $stats['users_total']; ?></div>
                        <div class="text-right">
                            <div class="flex items-center text-app-green">
                                <span class="mr-1"><?php echo $stats['users_success']; ?></span>
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <div class="flex items-center text-app-red">
                                <span class="mr-1"><?php echo $stats['users_failed']; ?></span>
                                <i class="fas fa-times-circle"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Transactions -->
                <div class="card p-6 hover-lift">
                    <h2 class="text-app-text-secondary text-sm uppercase tracking-wider font-medium mb-2">Trades</h2>
                    <div class="flex items-end justify-between">
                        <div class="text-3xl font-bold"><?php echo $stats['trades_total']; ?></div>
                        <div class="text-right">
                            <div class="flex items-center text-app-green">
                                <span class="mr-1"><?php echo $stats['trades_success']; ?></span>
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <div class="flex items-center text-app-red">
                                <span class="mr-1"><?php echo $stats['trades_failed']; ?></span>
                                <i class="fas fa-times-circle"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Graphiques -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-10">
                <div class="card p-6 animate-fade-in delay-100">
                    <h3 class="text-lg font-medium mb-4">Import Results Overview</h3>
                    <div id="overview-chart" class="h-64"></div>
                </div>

                <div class="card p-6 animate-fade-in delay-100">
                    <h3 class="text-lg font-medium mb-4">Data Type Breakdown</h3>
                    <div id="types-chart" class="h-64"></div>
                </div>
            </div>

            <!-- Navigation par onglets -->
            <div class="flex flex-col sm:flex-row mb-6 animate-fade-in delay-200 overflow-x-auto">
                <button id="tab-success" class="py-3 px-5 font-medium border-b-2 border-app-accent text-white">
                    Successful Imports
                </button>
                <button id="tab-failed" class="py-3 px-5 font-medium border-b-2 border-transparent text-app-text-secondary hover:text-white">
                    Failed Imports
                </button>
            </div>

            <!-- Contenu de l'onglet Succès -->
            <div id="content-success" class="animate-fade-in delay-300">
                <?php if ($stats['total_success'] > 0): ?>
                    <!-- Utilisateurs Succès -->
                    <?php if (count($summary['users']['success']) > 0): ?>
                        <div class="card mb-8 overflow-hidden">
                            <div class="p-6 border-b border-app-border">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center">
                                        <div class="w-10 h-10 rounded-full bg-app-blue/10 flex items-center justify-center mr-3">
                                            <i class="fas fa-user text-app-blue"></i>
                                        </div>
                                        <h3 class="text-lg font-medium">Imported Users</h3>
                                    </div>
                                    <span class="pill pill-users"><?php echo count($summary['users']['success']); ?></span>
                                </div>
                            </div>
                            <div class="overflow-x-auto">
                                <table class="w-full">
                                    <thead>
                                        <tr class="border-b border-app-border">
                                            <th class="text-xs text-app-text-secondary uppercase tracking-wider py-3 px-6 text-left font-medium">ID</th>
                                            <th class="text-xs text-app-text-secondary uppercase tracking-wider py-3 px-6 text-left font-medium">Username</th>
                                            <th class="text-xs text-app-text-secondary uppercase tracking-wider py-3 px-6 text-left font-medium">Email</th>
                                            <th class="text-xs text-app-text-secondary uppercase tracking-wider py-3 px-6 text-left font-medium">Created At</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-app-border">
                                        <?php foreach ($summary['users']['success'] as $index => $user): ?>
                                            <tr class="transition-colors hover:bg-app-card-hover">
                                                <td class="py-4 px-6"><?php echo htmlspecialchars($user['id'] ?? 'N/A'); ?></td>
                                                <td class="py-4 px-6"><?php echo htmlspecialchars($user['username'] ?? 'N/A'); ?></td>
                                                <td class="py-4 px-6"><?php echo htmlspecialchars($user['email'] ?? 'N/A'); ?></td>
                                                <td class="py-4 px-6"><?php echo htmlspecialchars($user['created_at'] ?? 'N/A'); ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Transactions Succès -->
                    <?php if (count($summary['trades']['success']) > 0): ?>
                        <div class="card mb-8 overflow-hidden">
                            <div class="p-6 border-b border-app-border">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center">
                                        <div class="w-10 h-10 rounded-full bg-app-green/10 flex items-center justify-center mr-3">
                                            <i class="fas fa-exchange-alt text-app-green"></i>
                                        </div>
                                        <h3 class="text-lg font-medium">Imported Trades</h3>
                                    </div>
                                    <span class="pill pill-trades"><?php echo count($summary['trades']['success']); ?></span>
                                </div>
                            </div>
                            <div class="overflow-x-auto">
                                <table class="w-full">
                                    <thead>
                                        <tr class="border-b border-app-border">
                                            <th class="text-xs text-app-text-secondary uppercase tracking-wider py-3 px-6 text-left font-medium">ID</th>
                                            <th class="text-xs text-app-text-secondary uppercase tracking-wider py-3 px-6 text-left font-medium">User ID</th>
                                            <th class="text-xs text-app-text-secondary uppercase tracking-wider py-3 px-6 text-left font-medium">Crypto ID</th>
                                            <th class="text-xs text-app-text-secondary uppercase tracking-wider py-3 px-6 text-left font-medium">Type</th>
                                            <th class="text-xs text-app-text-secondary uppercase tracking-wider py-3 px-6 text-left font-medium">Amount</th>
                                            <th class="text-xs text-app-text-secondary uppercase tracking-wider py-3 px-6 text-left font-medium">Price</th>
                                            <th class="text-xs text-app-text-secondary uppercase tracking-wider py-3 px-6 text-left font-medium">Created At</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-app-border">
                                        <?php foreach ($summary['trades']['success'] as $index => $trade): ?>
                                            <tr class="transition-colors hover:bg-app-card-hover">
                                                <td class="py-4 px-6"><?php echo htmlspecialchars($trade['id'] ?? 'N/A'); ?></td>
                                                <td class="py-4 px-6"><?php echo htmlspecialchars($trade['user_id'] ?? 'N/A'); ?></td>
                                                <td class="py-4 px-6"><?php echo htmlspecialchars($trade['crypto_id'] ?? 'N/A'); ?></td>
                                                <td class="py-4 px-6">
                                                    <span class="px-2 py-1 text-xs rounded-full <?php echo ($trade['type'] === 'buy' ? 'bg-app-green/10 text-app-green' : 'bg-app-red/10 text-app-red'); ?>">
                                                        <?php echo htmlspecialchars($trade['type'] ?? 'N/A'); ?>
                                                    </span>
                                                </td>
                                                <td class="py-4 px-6"><?php echo isset($trade['amount']) ? number_format($trade['amount'], 8) : 'N/A'; ?></td>
                                                <td class="py-4 px-6"><?php echo isset($trade['price']) ? '$' . number_format($trade['price'], 2) : 'N/A'; ?></td>
                                                <td class="py-4 px-6"><?php echo htmlspecialchars($trade['created_at'] ?? 'N/A'); ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php else: ?>
                    <div class="card p-10 text-center animate-fade-in">
                        <div class="inline-flex items-center justify-center h-16 w-16 rounded-full bg-app-border mb-4">
                            <i class="fas fa-info-circle text-app-text-secondary text-xl"></i>
                        </div>
                        <h3 class="text-xl font-medium mb-2">No successful imports</h3>
                        <p class="text-app-text-secondary">None of the items in your import file were successfully processed.</p>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Contenu de l'onglet Échecs -->
            <div id="content-failed" class="animate-fade-in delay-300 hidden">
                <?php if ($stats['total_failed'] > 0): ?>
                    <!-- Utilisateurs Échecs -->
                    <?php if (count($summary['users']['failed']) > 0): ?>
                        <div class="card mb-8 overflow-hidden">
                            <div class="p-6 border-b border-app-border">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center">
                                        <div class="w-10 h-10 rounded-full bg-app-red/10 flex items-center justify-center mr-3">
                                            <i class="fas fa-user-times text-app-red"></i>
                                        </div>
                                        <h3 class="text-lg font-medium">Failed User Imports</h3>
                                    </div>
                                    <span class="pill pill-failed"><?php echo count($summary['users']['failed']); ?></span>
                                </div>
                            </div>
                            <div class="overflow-x-auto">
                                <table class="w-full">
                                    <thead>
                                        <tr class="border-b border-app-border">
                                            <th class="text-xs text-app-text-secondary uppercase tracking-wider py-3 px-6 text-left font-medium">Username</th>
                                            <th class="text-xs text-app-text-secondary uppercase tracking-wider py-3 px-6 text-left font-medium">Email</th>
                                            <th class="text-xs text-app-text-secondary uppercase tracking-wider py-3 px-6 text-left font-medium">Reason</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-app-border">
                                        <?php foreach ($summary['users']['failed'] as $index => $item): ?>
                                            <tr class="transition-colors hover:bg-app-card-hover">
                                                <td class="py-4 px-6"><?php echo htmlspecialchars($item['data']['username'] ?? 'N/A'); ?></td>
                                                <td class="py-4 px-6"><?php echo htmlspecialchars($item['data']['email'] ?? 'N/A'); ?></td>
                                                <td class="py-4 px-6 text-app-red"><?php echo htmlspecialchars($item['reason']); ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Transactions Échecs -->
                    <?php if (count($summary['trades']['failed']) > 0): ?>
                        <div class="card mb-8 overflow-hidden">
                            <div class="p-6 border-b border-app-border">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center">
                                        <div class="w-10 h-10 rounded-full bg-app-red/10 flex items-center justify-center mr-3">
                                            <i class="fas fa-exchange-alt text-app-red"></i>
                                        </div>
                                        <h3 class="text-lg font-medium">Failed Trade Imports</h3>
                                    </div>
                                    <span class="pill pill-failed"><?php echo count($summary['trades']['failed']); ?></span>
                                </div>
                            </div>
                            <div class="overflow-x-auto">
                                <table class="w-full">
                                    <thead>
                                        <tr class="border-b border-app-border">
                                            <th class="text-xs text-app-text-secondary uppercase tracking-wider py-3 px-6 text-left font-medium">User ID</th>
                                            <th class="text-xs text-app-text-secondary uppercase tracking-wider py-3 px-6 text-left font-medium">Crypto ID</th>
                                            <th class="text-xs text-app-text-secondary uppercase tracking-wider py-3 px-6 text-left font-medium">Type</th>
                                            <th class="text-xs text-app-text-secondary uppercase tracking-wider py-3 px-6 text-left font-medium">Amount</th>
                                            <th class="text-xs text-app-text-secondary uppercase tracking-wider py-3 px-6 text-left font-medium">Price</th>
                                            <th class="text-xs text-app-text-secondary uppercase tracking-wider py-3 px-6 text-left font-medium">Reason</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-app-border">
                                        <?php foreach ($summary['trades']['failed'] as $index => $item): ?>
                                            <tr class="transition-colors hover:bg-app-card-hover">
                                                <td class="py-4 px-6"><?php echo htmlspecialchars($item['data']['user_id'] ?? 'N/A'); ?></td>
                                                <td class="py-4 px-6"><?php echo htmlspecialchars($item['data']['crypto_id'] ?? 'N/A'); ?></td>
                                                <td class="py-4 px-6">
                                                    <?php if (isset($item['data']['type'])): ?>
                                                        <span class="px-2 py-1 text-xs rounded-full <?php echo ($item['data']['type'] === 'buy' ? 'bg-app-green/10 text-app-green' : ($item['data']['type'] === 'sell' ? 'bg-app-red/10 text-app-red' : 'bg-app-yellow/10 text-app-yellow')); ?>">
                                                            <?php echo htmlspecialchars($item['data']['type']); ?>
                                                        </span>
                                                    <?php else: ?>
                                                        N/A
                                                    <?php endif; ?>
                                                </td>
                                                <td class="py-4 px-6"><?php echo isset($item['data']['amount']) ? number_format($item['data']['amount'], 8) : 'N/A'; ?></td>
                                                <td class="py-4 px-6"><?php echo isset($item['data']['price']) ? '$' . number_format($item['data']['price'], 2) : 'N/A'; ?></td>
                                                <td class="py-4 px-6 text-app-red"><?php echo htmlspecialchars($item['reason']); ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php else: ?>
                    <div class="card p-10 text-center animate-fade-in">
                        <div class="inline-flex items-center justify-center h-16 w-16 rounded-full bg-app-green/10 mb-4">
                            <i class="fas fa-check-circle text-app-green text-xl"></i>
                        </div>
                        <h3 class="text-xl font-medium mb-2">All imports were successful</h3>
                        <p class="text-app-text-secondary">Every item in your import file was processed successfully.</p>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Boutons d'action -->
            <div class="flex justify-center mt-10 animate-fade-in delay-300">
                <a href="/admin/import" class="btn px-6 py-3 border border-app-border rounded-xl text-app-text-secondary hover:text-white transition-colors mr-4">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Back to Import
                </a>
                <a href="/admin/dashboard" class="btn px-6 py-3 bg-app-accent hover:bg-app-accent-hover text-white rounded-xl transition-colors shadow-glow">
                    <i class="fas fa-tachometer-alt mr-2"></i>
                    Go to Dashboard
                </a>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Switch d'onglet
            const tabSuccess = document.getElementById('tab-success');
            const tabFailed = document.getElementById('tab-failed');
            const contentSuccess = document.getElementById('content-success');
            const contentFailed = document.getElementById('content-failed');

            tabSuccess.addEventListener('click', function() {
                // Mise à jour des styles d'onglet
                tabSuccess.classList.add('border-app-accent', 'text-white');
                tabSuccess.classList.remove('border-transparent', 'text-app-text-secondary');
                tabFailed.classList.remove('border-app-accent', 'text-white');
                tabFailed.classList.add('border-transparent', 'text-app-text-secondary');

                // Afficher/masquer le contenu
                contentSuccess.classList.remove('hidden');
                contentFailed.classList.add('hidden');
            });

            tabFailed.addEventListener('click', function() {
                // Mise à jour des styles d'onglet
                tabFailed.classList.add('border-app-accent', 'text-white');
                tabFailed.classList.remove('border-transparent', 'text-app-text-secondary');
                tabSuccess.classList.remove('border-app-accent', 'text-white');
                tabSuccess.classList.add('border-transparent', 'text-app-text-secondary');

                // Afficher/masquer le contenu
                contentFailed.classList.remove('hidden');
                contentSuccess.classList.add('hidden');
            });

            // Graphiques
            const overviewChartOptions = {
                series: [{
                    name: 'Successful',
                    data: [<?php echo $stats['users_success']; ?>, <?php echo $stats['trades_success']; ?>]
                }, {
                    name: 'Failed',
                    data: [<?php echo $stats['users_failed']; ?>, <?php echo $stats['trades_failed']; ?>]
                }],
                chart: {
                    type: 'bar',
                    height: 250,
                    stacked: true,
                    toolbar: {
                        show: false
                    },
                    background: 'transparent',
                    fontFamily: '"Plus Jakarta Sans", sans-serif',
                },
                plotOptions: {
                    bar: {
                        horizontal: false,
                        columnWidth: '40%',
                        borderRadius: 5,
                    },
                },
                colors: ['#10B981', '#EF4444'],
                dataLabels: {
                    enabled: false
                },
                xaxis: {
                    categories: ['Users', 'Trades'],
                    labels: {
                        style: {
                            colors: 'rgba(255, 255, 255, 0.5)'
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
                            colors: 'rgba(255, 255, 255, 0.5)'
                        }
                    }
                },
                legend: {
                    position: 'top',
                    horizontalAlign: 'right',
                    labels: {
                        colors: 'rgba(255, 255, 255, 0.7)'
                    }
                },
                grid: {
                    borderColor: 'rgba(255, 255, 255, 0.05)',
                    strokeDashArray: 5,
                },
                tooltip: {
                    theme: 'dark'
                },
                states: {
                    hover: {
                        filter: {
                            type: 'darken',
                            value: 0.9,
                        }
                    }
                },
            };

            const typesChartOptions = {
                series: [
                    <?php echo $stats['users_success']; ?>,
                    <?php echo $stats['users_failed']; ?>,
                    <?php echo $stats['trades_success']; ?>,
                    <?php echo $stats['trades_failed']; ?>
                ],
                chart: {
                    type: 'donut',
                    height: 250,
                    background: 'transparent',
                    fontFamily: '"Plus Jakarta Sans", sans-serif',
                    toolbar: {
                        show: false
                    }
                },
                labels: ['Users (Success)', 'Users (Failed)', 'Trades (Success)', 'Trades (Failed)'],
                colors: ['#3B82F6', '#6366F1', '#10B981', '#EF4444'],
                legend: {
                    position: 'bottom',
                    labels: {
                        colors: 'rgba(255, 255, 255, 0.7)'
                    }
                },
                dataLabels: {
                    enabled: false
                },
                plotOptions: {
                    pie: {
                        donut: {
                            size: '50%'
                        }
                    }
                },
                states: {
                    hover: {
                        filter: {
                            type: 'darken',
                            value: 0.9,
                        }
                    }
                },
                tooltip: {
                    theme: 'dark'
                }
            };

            const overviewChart = new ApexCharts(document.querySelector("#overview-chart"), overviewChartOptions);
            const typesChart = new ApexCharts(document.querySelector("#types-chart"), typesChartOptions);

            overviewChart.render();
            typesChart.render();
        });
    </script>
</body>
</html>