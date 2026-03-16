<!DOCTYPE html>
<html lang="fr" class="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CryptoPredict · Admin Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                fontFamily: {
                    'sans': ['"Inter"', 'system-ui', 'sans-serif'],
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
    <?php require_once __DIR__ . '/../header.php'; ?>

    <div class="p-6 md:p-8 pt-14 md:pt-14">
        <div class="max-w-7xl mx-auto">
            <!-- En-tête -->
            <header class="mb-8">
                <h1 class="text-3xl md:text-4xl font-bold tracking-tight gradient-text">Admin Dashboard</h1>
                <p class="text-app-text-secondary mt-2">Manage users, monitor activity, and analyze platform performance
                </p>
            </header>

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

            <!-- Cartes de statistiques -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <!-- Nombre total d'utilisateurs -->
                <div class="card p-6 hover-lift animate-fade-in">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-app-text-secondary text-sm font-medium">Total Users</h3>
                        <div class="w-10 h-10 rounded-full bg-app-accent/10 flex items-center justify-center">
                            <i class="fas fa-users text-app-accent"></i>
                        </div>
                    </div>
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-2xl font-bold"><?= count($users) ?></p>
                            <p class="text-xs text-app-text-secondary mt-1">
                                +<?= $newUsersCount ?> this month
                            </p>
                        </div>
                        <div
                            class="<?= $userGrowthPercentage >= 0 ? 'text-app-green' : 'text-app-red' ?> flex items-center">
                            <i class="fas fa-arrow-<?= $userGrowthPercentage >= 0 ? 'up' : 'down' ?> mr-1"></i>
                            <span><?= abs($userGrowthPercentage) ?>%</span>
                        </div>
                    </div>
                </div>

                <!-- Sessions actives -->
                <div class="card p-6 hover-lift animate-fade-in animate-delay-100">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-app-text-secondary text-sm font-medium">Active Sessions</h3>
                        <div class="w-10 h-10 rounded-full bg-app-accent/10 flex items-center justify-center">
                            <i class="fas fa-clock text-app-accent"></i>
                        </div>
                    </div>
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-2xl font-bold"><?= $activeUsersCount ?></p>
                            <p class="text-xs text-app-text-secondary mt-1">Active today</p>
                        </div>
                        <div class="text-app-green flex items-center">
                            <i class="fas fa-arrow-up mr-1"></i>
                            <span>8</span>
                        </div>
                    </div>
                </div>

                <!-- Transactions récentes -->
                <div class="card p-6 hover-lift animate-fade-in animate-delay-200">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-app-text-secondary text-sm font-medium">Recent Trades</h3>
                        <div class="w-10 h-10 rounded-full bg-app-accent/10 flex items-center justify-center">
                            <i class="fas fa-chart-line text-app-accent"></i>
                        </div>
                    </div>
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-2xl font-bold"><?= $recentTradesCount ?></p>
                            <p class="text-xs text-app-text-secondary mt-1">In the last 24 hours</p>
                        </div>
                        <div class="text-app-green flex items-center">
                            <i class="fas fa-arrow-up mr-1"></i>
                            <span>5</span>
                        </div>
                    </div>
                </div>

                <!-- Revenus -->
                <div class="card p-6 hover-lift animate-fade-in animate-delay-300">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-app-text-secondary text-sm font-medium">Total Trade Volume</h3>
                        <div class="w-10 h-10 rounded-full bg-app-accent/10 flex items-center justify-center">
                            <i class="fas fa-dollar-sign text-app-accent"></i>
                        </div>
                    </div>
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-2xl font-bold">$<?= number_format($totalTradeVolume, 2) ?></p>
                            <p class="text-xs text-app-text-secondary mt-1">All time</p>
                        </div>
                        <div
                            class="<?= $volumeGrowthPercentage >= 0 ? 'text-app-green' : 'text-app-red' ?> flex items-center">
                            <i class="fas fa-arrow-<?= $volumeGrowthPercentage >= 0 ? 'up' : 'down' ?> mr-1"></i>
                            <span><?= abs($volumeGrowthPercentage) ?>%</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Section des graphiques -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                <!-- Graphique d'activité des utilisateurs -->
                <div class="card p-6 hover-lift animate-fade-in">
                    <h3 class="text-lg font-semibold mb-4">User Activity</h3>
                    <div class="h-80">
                        <canvas id="userActivityChart"></canvas>
                    </div>
                </div>

                <!-- Graphique du volume des transactions -->
                <div class="card p-6 hover-lift animate-fade-in animate-delay-100">
                    <h3 class="text-lg font-semibold mb-4">Trade Volume</h3>
                    <div class="h-80">
                        <canvas id="tradeVolumeChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Section des onglets -->
            <div class="card p-6 animate-fade-in">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6">
                    <div class="flex space-x-4 mb-4 md:mb-0">
                        <button id="tab-users"
                            class="tab-button active px-4 py-2 rounded-lg text-app-accent bg-app-accent/10">
                            <i class="fas fa-users mr-2"></i>Users
                        </button>
                        <button id="tab-login-history"
                            class="tab-button px-4 py-2 rounded-lg text-app-text-secondary hover:text-app-accent hover:bg-app-accent/10 transition-colors">
                            <i class="fas fa-history mr-2"></i>Login History
                        </button>
                    </div>
                    <div class="flex items-center">
                        <div class="relative">
                            <input type="text" id="search-input" placeholder="Search..."
                                class="bg-app-card border border-app-border rounded-lg pl-10 pr-4 py-2 text-app-text focus:outline-none focus:ring-2 focus:ring-app-accent/50 w-full md:w-64">
                            <i
                                class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-app-text-secondary"></i>
                        </div>
                    </div>
                </div>

                <!-- Contenu de l'onglet utilisateurs -->
                <div id="users-content" class="tab-content">
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="border-b border-app-border">
                                    <th class="text-left py-3 px-4 text-app-text-secondary font-medium">ID</th>
                                    <th class="text-left py-3 px-4 text-app-text-secondary font-medium">Email</th>
                                    <th class="text-left py-3 px-4 text-app-text-secondary font-medium">Role</th>
                                    <th class="text-left py-3 px-4 text-app-text-secondary font-medium">Status</th>
                                    <th class="text-left py-3 px-4 text-app-text-secondary font-medium">Created</th>
                                    <th class="text-left py-3 px-4 text-app-text-secondary font-medium">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="users-table-body">
                                <?php foreach ($users as $user): ?>
                                    <tr
                                        class="border-b border-app-border hover:bg-app-card-hover transition-colors user-row">
                                        <td class="py-3 px-4"><?= $user['id'] ?></td>
                                        <td class="py-3 px-4">
                                            <a href="/admin/user/<?= $user['id'] ?>"
                                                class="text-app-accent hover:text-app-accent-hover transition-colors">
                                                <?= htmlspecialchars($user['email']) ?>
                                            </a>
                                        </td>
                                        <td class="py-3 px-4">
                                            <span
                                                class="px-2 py-1 rounded-full text-xs <?= $user['is_admin'] ? 'bg-app-accent/20 text-app-accent' : 'bg-app-border text-app-text-secondary' ?>">
                                                <?= $user['is_admin'] ? 'Admin' : 'User' ?>
                                            </span>
                                        </td>
                                        <td class="py-3 px-4">
                                            <span
                                                class="px-2 py-1 rounded-full text-xs <?= $user['is_locked'] ? 'bg-app-red/20 text-app-red' : 'bg-app-green/20 text-app-green' ?>">
                                                <?= $user['is_locked'] ? 'Locked' : 'Active' ?>
                                            </span>
                                        </td>
                                        <td class="py-3 px-4 text-app-text-secondary">
                                            <?= date('d/m/Y', strtotime($user['created_at'])) ?>
                                        </td>
                                        <td class="py-3 px-4">
                                            <div class="flex space-x-2">
                                                <a href="/admin/user/<?= $user['id'] ?>"
                                                    class="px-3 py-1 bg-app-accent/10 text-app-accent rounded-lg hover:bg-app-accent/20 transition-colors">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <?php if ($user['is_locked']): ?>
                                                    <form action="/admin/unban" method="POST" class="inline">
                                                        <input type="hidden" name="user_id" value="<?= $user['id'] ?>">
                                                        <button type="submit"
                                                            class="px-3 py-1 bg-app-green/10 text-app-green rounded-lg hover:bg-app-green/20 transition-colors">
                                                            <i class="fas fa-unlock"></i>
                                                        </button>
                                                    </form>
                                                <?php else: ?>
                                                    <form action="/admin/ban" method="POST" class="inline">
                                                        <input type="hidden" name="user_id" value="<?= $user['id'] ?>">
                                                        <button type="submit"
                                                            class="px-3 py-1 bg-app-red/10 text-app-red rounded-lg hover:bg-app-red/20 transition-colors">
                                                            <i class="fas fa-lock"></i>
                                                        </button>
                                                    </form>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Contenu de l'onglet historique de connexion -->
                <div id="login-history-content" class="tab-content hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="border-b border-app-border">
                                    <th class="text-left py-3 px-4 text-app-text-secondary font-medium">User</th>
                                    <th class="text-left py-3 px-4 text-app-text-secondary font-medium">Date/Time</th>
                                    <th class="text-left py-3 px-4 text-app-text-secondary font-medium">IP Address</th>
                                    <th class="text-left py-3 px-4 text-app-text-secondary font-medium">Device</th>
                                    <th class="text-left py-3 px-4 text-app-text-secondary font-medium">Location</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($loginHistory as $login): ?>
                                    <tr class="border-b border-app-border hover:bg-app-card-hover transition-colors">
                                        <td class="py-3 px-4">
                                            <a href="/admin/user/<?= $login['user_id'] ?>"
                                                class="text-app-accent hover:text-app-accent-hover transition-colors">
                                                <?= htmlspecialchars($login['email']) ?>
                                            </a>
                                        </td>
                                        <td class="py-3 px-4 text-app-text-secondary">
                                            <?= date('d/m/Y H:i', strtotime($login['timestamp'])) ?>
                                        </td>
                                        <td class="py-3 px-4"><?= $login['ip_address'] ?></td>
                                        <td class="py-3 px-4"><?= $login['device'] ?: 'Unknown' ?></td>
                                        <td class="py-3 px-4"><?= $login['location'] ?: 'Unknown' ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php require_once __DIR__ . '/../footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Changement d'onglets
            const tabButtons = document.querySelectorAll('.tab-button');
            const tabContents = document.querySelectorAll('.tab-content');

            tabButtons.forEach(button => {
                button.addEventListener('click', () => {
                    // Supprimer la classe active de tous les boutons
                    tabButtons.forEach(btn => {
                        btn.classList.remove('active', 'text-app-accent', 'bg-app-accent/10');
                        btn.classList.add('text-app-text-secondary');
                    });

                    // Ajouter la classe active au bouton cliqué
                    button.classList.add('active', 'text-app-accent', 'bg-app-accent/10');
                    button.classList.remove('text-app-text-secondary');

                    // Cacher tous les contenus des onglets
                    tabContents.forEach(content => {
                        content.classList.add('hidden');
                    });

                    // Afficher le contenu correspondant à l'onglet
                    const contentId = button.id.replace('tab-', '') + '-content';
                    document.getElementById(contentId).classList.remove('hidden');
                });
            });

            // Fonctionnalité de recherche
            const searchInput = document.getElementById('search-input');
            const userRows = document.querySelectorAll('.user-row');

            searchInput.addEventListener('input', function () {
                const searchTerm = this.value.toLowerCase();

                userRows.forEach(row => {
                    const email = row.querySelector('td:nth-child(2)').textContent.toLowerCase();
                    if (email.includes(searchTerm)) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            });

            // Graphique d'activité des utilisateurs
            const userActivityCtx = document.getElementById('userActivityChart').getContext('2d');
            const userActivityData = <?= $userActivityData ?>;

            new Chart(userActivityCtx, {
                type: 'line',
                data: {
                    labels: userActivityData.map(item => item.date),
                    datasets: [{
                        label: 'Active Users',
                        data: userActivityData.map(item => item.active_users),
                        borderColor: '#6D28D9',
                        backgroundColor: 'rgba(109, 40, 217, 0.1)',
                        tension: 0.3,
                        fill: true,
                        pointBackgroundColor: '#6D28D9',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            backgroundColor: 'rgba(0, 0, 0, 0.7)',
                            padding: 10,
                            titleFont: {
                                size: 14
                            },
                            bodyFont: {
                                size: 13
                            },
                            displayColors: false
                        }
                    },
                    scales: {
                        x: {
                            grid: {
                                display: false,
                                color: 'rgba(255, 255, 255, 0.1)'
                            },
                            ticks: {
                                color: 'rgba(255, 255, 255, 0.7)'
                            }
                        },
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: 'rgba(255, 255, 255, 0.1)'
                            },
                            ticks: {
                                color: 'rgba(255, 255, 255, 0.7)'
                            }
                        }
                    }
                }
            });

            const tradeVolumeCtx = document.getElementById('tradeVolumeChart').getContext('2d');
            const tradeVolumeData = <?= $tradeVolumeData ?>;

            new Chart(tradeVolumeCtx, {
                type: 'bar',
                data: {
                    labels: tradeVolumeData.map(item => item.date),
                    datasets: [{
                        label: 'Trade Volume ($)',
                        data: tradeVolumeData.map(item => item.volume),
                        backgroundColor: 'rgba(109, 40, 217, 0.8)',
                        borderRadius: 6,
                        barThickness: 20
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            backgroundColor: 'rgba(0, 0, 0, 0.7)',
                            padding: 10,
                            titleFont: {
                                size: 14
                            },
                            bodyFont: {
                                size: 13
                            },
                            displayColors: false,
                            callbacks: {
                                label: function (context) {
                                    return `$${context.parsed.y.toLocaleString()}`;
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            grid: {
                                display: false,
                                color: 'rgba(255, 255, 255, 0.1)'
                            },
                            ticks: {
                                color: 'rgba(255, 255, 255, 0.7)'
                            }
                        },
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: 'rgba(255, 255, 255, 0.1)'
                            },
                            ticks: {
                                color: 'rgba(255, 255, 255, 0.7)',
                                callback: function (value) {
                                    return '$' + value.toLocaleString();
                                }
                            }
                        }
                    }
                }
            });
        });
    </script>
</body>

</html>