<!DOCTYPE html>
<html lang="fr" class="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CryptoPredict · User Details</title>
    <script src="https://cdn.tailwindcss.com"></script>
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

        /* Styles de la fenêtre modale */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.7);
            z-index: 1000;
            overflow: auto;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .modal.active {
            display: flex;
            opacity: 1;
        }

        .modal-content {
            background: #0A0A0A;
            margin: auto;
            padding: 20px;
            border-radius: 16px;
            max-width: 500px;
            width: 100%;
            transform: translateY(20px);
            transition: transform 0.3s ease;
            border: 1px solid rgba(255, 255, 255, 0.04);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.5);
        }

        .modal.active .modal-content {
            transform: translateY(0);
        }
    </style>
</head>

<body class="font-sans antialiased tracking-tight min-h-screen bg-app-bg text-app-text">

    <?php require_once __DIR__ . '/../header.php'; ?>

    <div class="p-6 md:p-8 pt-24 md:pt-12">
        <div class="max-w-7xl mx-auto">
            <div class="flex items-center gap-4 mb-6">
                <a href="/admin/dashboard" class="text-app-text-secondary hover:text-app-text transition-colors">
                    <i class="fas fa-arrow-left text-xl"></i>
                </a>
                <h1 class="text-3xl md:text-4xl font-bold tracking-tight gradient-text">User Details</h1>
            </div>
            <p class="text-app-text-secondary mb-8">Manage user information and activity</p>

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

            <!-- Carte de profil utilisateur -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="card p-6 animate-fade-in">
                    <div class="flex flex-col items-center">
                        <div class="w-24 h-24 rounded-full bg-app-accent/10 flex items-center justify-center mb-4">
                            <?php if (!empty($targetUser['avatar'])): ?>
                                <img src="<?= $targetUser['avatar'] ?>"
                                    alt="<?= htmlspecialchars($targetUser['username'] ?: $targetUser['email']) ?>"
                                    class="w-24 h-24 rounded-full object-cover">
                            <?php else: ?>
                                <span class="text-3xl font-bold text-app-accent">
                                    <?= strtoupper(substr($targetUser['username'] ?: $targetUser['email'], 0, 2)) ?>
                                </span>
                            <?php endif; ?>
                        </div>
                        <h2 class="text-xl font-bold"><?= htmlspecialchars($targetUser['username'] ?: 'No Username') ?>
                        </h2>
                        <p class="text-app-text-secondary"><?= htmlspecialchars($targetUser['email']) ?></p>

                        <div class="flex gap-2 mt-4">
                            <span
                                class="px-2 py-1 rounded-full text-xs <?= $targetUser['is_admin'] ? 'bg-app-accent/20 text-app-accent' : 'bg-app-border text-app-text-secondary' ?>">
                                <?= $targetUser['is_admin'] ? 'Admin' : 'User' ?>
                            </span>
                            <span
                                class="px-2 py-1 rounded-full text-xs <?= $targetUser['is_locked'] ? 'bg-app-red/20 text-app-red' : 'bg-app-green/20 text-app-green' ?>">
                                <?= $targetUser['is_locked'] ? 'Locked' : 'Active' ?>
                            </span>
                        </div>

                        <div class="w-full mt-6 pt-6 border-t border-app-border">
                            <div class="flex justify-between items-center mb-3">
                                <span class="text-app-text-secondary text-sm">Member Since</span>
                                <span><?= date('d/m/Y', strtotime($targetUser['created_at'])) ?></span>
                            </div>
                            <div class="flex justify-between items-center mb-3">
                                <span class="text-app-text-secondary text-sm">User ID</span>
                                <span><?= $targetUser['id'] ?></span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-app-text-secondary text-sm">Failed Attempts</span>
                                <span><?= $targetUser['failed_attempts'] ?></span>
                            </div>
                        </div>

                        <?php if (!empty($targetUser['bio'])): ?>
                            <div class="w-full mt-6 pt-6 border-t border-app-border">
                                <h3 class="text-sm font-medium mb-2">Bio</h3>
                                <p class="text-app-text-secondary text-sm"><?= htmlspecialchars($targetUser['bio']) ?></p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Carte de gestion de compte -->
                <div class="card p-6 md:col-span-2 animate-fade-in animate-delay-100">
                    <h2 class="text-xl font-bold mb-6">Account Management</h2>

                    <div class="space-y-4">
                        <!-- Account Status -->
                        <div class="p-4 bg-app-card-hover rounded-lg">
                            <div class="flex justify-between items-center">
                                <div>
                                    <h3 class="font-medium">Account Status</h3>
                                    <p class="text-sm text-app-text-secondary mt-1">
                                        <?= $targetUser['is_locked']
                                            ? 'This account is currently locked and cannot be accessed by the user.'
                                            : 'This account is active and can be accessed by the user.' ?>
                                    </p>
                                </div>
                                <?php if ($targetUser['is_locked']): ?>
                                    <form action="/admin/unban" method="POST">
                                        <input type="hidden" name="user_id" value="<?= $targetUser['id'] ?>">
                                        <button type="submit"
                                            class="px-4 py-2 bg-app-green/10 text-app-green rounded-lg hover:bg-app-green/20 transition-colors">
                                            <i class="fas fa-unlock mr-2"></i>Unlock Account
                                        </button>
                                    </form>
                                <?php else: ?>
                                    <form action="/admin/ban" method="POST">
                                        <input type="hidden" name="user_id" value="<?= $targetUser['id'] ?>">
                                        <button type="submit"
                                            class="px-4 py-2 bg-app-red/10 text-app-red rounded-lg hover:bg-app-red/20 transition-colors">
                                            <i class="fas fa-lock mr-2"></i>Lock Account
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Admin Privileges -->
                        <div class="p-4 bg-app-card-hover rounded-lg">
                            <div class="flex justify-between items-center">
                                <div>
                                    <h3 class="font-medium">Admin Privileges</h3>
                                    <p class="text-sm text-app-text-secondary mt-1">
                                        <?= $targetUser['is_admin']
                                            ? 'This user has administrative privileges.'
                                            : 'This user does not have administrative privileges.' ?>
                                    </p>
                                </div>
                                <form action="/admin/toggle-admin" method="POST">
                                    <input type="hidden" name="user_id" value="<?= $targetUser['id'] ?>">
                                    <button type="submit"
                                        class="px-4 py-2 bg-app-accent/10 text-app-accent rounded-lg hover:bg-app-accent/20 transition-colors">
                                        <i class="fas fa-shield-alt mr-2"></i>
                                        <?= $targetUser['is_admin'] ? 'Remove Admin' : 'Make Admin' ?>
                                    </button>
                                </form>
                            </div>
                        </div>

                        <!-- Réinitialiser le mot de passe -->
                        <div class="p-4 bg-app-card-hover rounded-lg">
                            <div class="flex justify-between items-center">
                                <div>
                                    <h3 class="font-medium">Password Management</h3>
                                    <p class="text-sm text-app-text-secondary mt-1">
                                        Reset the user's password to a new value.
                                    </p>
                                </div>
                                <button id="reset-password-btn"
                                    class="px-4 py-2 bg-app-accent/10 text-app-accent rounded-lg hover:bg-app-accent/20 transition-colors">
                                    <i class="fas fa-key mr-2"></i>Reset Password
                                </button>
                            </div>
                        </div>

                        <!-- Réinitialiser les tentatives échouées -->
                        <?php if ($targetUser['failed_attempts'] > 0): ?>
                            <div class="p-4 bg-app-card-hover rounded-lg">
                                <div class="flex justify-between items-center">
                                    <div>
                                        <h3 class="font-medium">Failed Login Attempts</h3>
                                        <p class="text-sm text-app-text-secondary mt-1">
                                            This user has <?= $targetUser['failed_attempts'] ?> failed login attempts.
                                        </p>
                                    </div>
                                    <form action="/admin/reset-attempts" method="POST">
                                        <input type="hidden" name="user_id" value="<?= $targetUser['id'] ?>">
                                        <button type="submit"
                                            class="px-4 py-2 bg-app-accent/10 text-app-accent rounded-lg hover:bg-app-accent/20 transition-colors">
                                            <i class="fas fa-redo-alt mr-2"></i>Reset Attempts
                                        </button>
                                    </form>
                                </div>
                            </div>
                        <?php endif; ?>

                        <!-- Voir les transactions -->
                        <div class="p-4 bg-app-card-hover rounded-lg">
                            <div class="flex justify-between items-center">
                                <div>
                                    <h3 class="font-medium">User Trades</h3>
                                    <p class="text-sm text-app-text-secondary mt-1">
                                        View all trading activity for this user.
                                    </p>
                                </div>
                                <a href="/admin/user/<?= $targetUser['id'] ?>/trades"
                                    class="px-4 py-2 bg-app-accent/10 text-app-accent rounded-lg hover:bg-app-accent/20 transition-colors">
                                    <i class="fas fa-chart-line mr-2"></i>View Trades
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Statistiques de l'utilisateur -->
            <div class="card p-6 mb-8 animate-fade-in">
                <h2 class="text-xl font-bold mb-6">User Statistics</h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    <?php
                    // Get last login
                    $lastLogin = 'Never';
                    if (!empty($loginHistory)) {
                        $lastLogin = date('d/m/Y H:i', strtotime($loginHistory[0]['timestamp']));
                    }
                    ?>

                    <!-- Total des transactions -->
                    <div class="p-4 bg-app-card-hover rounded-lg">
                        <div class="flex items-center gap-3 mb-2">
                            <div class="w-10 h-10 rounded-full bg-app-accent/10 flex items-center justify-center">
                                <i class="fas fa-chart-bar text-app-accent"></i>
                            </div>
                            <span class="text-app-text-secondary">Total Trades</span>
                        </div>
                        <div class="text-2xl font-bold"><?= $totalTrades ?></div>
                    </div>

                    <!-- Transactions réussies -->
                    <div class="p-4 bg-app-card-hover rounded-lg">
                        <div class="flex items-center gap-3 mb-2">
                            <div class="w-10 h-10 rounded-full bg-app-green/10 flex items-center justify-center">
                                <i class="fas fa-check text-app-green"></i>
                            </div>
                            <span class="text-app-text-secondary">Successful Trades</span>
                        </div>
                        <div class="text-2xl font-bold"><?= $successfulTrades ?></div>
                    </div>

                    <!-- Bénéfice net -->
                    <div class="p-4 bg-app-card-hover rounded-lg">
                        <div class="flex items-center gap-3 mb-2">
                            <div class="w-10 h-10 rounded-full bg-app-blue/10 flex items-center justify-center">
                                <i class="fas fa-dollar-sign text-app-blue"></i>
                            </div>
                            <span class="text-app-text-secondary">Net Profit</span>
                        </div>
                        <div class="text-2xl font-bold <?= $netProfit >= 0 ? 'text-app-green' : 'text-app-red' ?>">
                            $<?= number_format(abs($netProfit), 2) ?>
                            <?= $netProfit >= 0 ? '' : ' (Loss)' ?>
                        </div>
                    </div>

                    <!-- Dernière connexion -->
                    <div class="p-4 bg-app-card-hover rounded-lg">
                        <div class="flex items-center gap-3 mb-2">
                            <div class="w-10 h-10 rounded-full bg-app-yellow/10 flex items-center justify-center">
                                <i class="fas fa-clock text-app-yellow"></i>
                            </div>
                            <span class="text-app-text-secondary">Last Login</span>
                        </div>
                        <div class="text-lg font-bold"><?= $lastLogin ?></div>
                    </div>
                </div>
            </div>

            <!-- Onglets pour l'historique de connexion et les clés API -->
            <div class="mb-8">
                <div class="flex space-x-4 mb-6">
                    <button id="tab-login-history"
                        class="tab-button active px-4 py-2 rounded-lg text-app-accent bg-app-accent/10">
                        <i class="fas fa-history mr-2"></i>Login History
                    </button>
                    <button id="tab-api-keys"
                        class="tab-button px-4 py-2 rounded-lg text-app-text-secondary hover:text-app-accent hover:bg-app-accent/10 transition-colors">
                        <i class="fas fa-key mr-2"></i>API Keys
                    </button>
                    <button id="tab-recent-trades"
                        class="tab-button px-4 py-2 rounded-lg text-app-text-secondary hover:text-app-accent hover:bg-app-accent/10 transition-colors">
                        <i class="fas fa-chart-line mr-2"></i>Recent Trades
                    </button>
                </div>

                <!-- Contenu de l'onglet Historique de connexion -->
                <div id="login-history-content" class="tab-content card p-6 animate-fade-in">
                    <h2 class="text-xl font-bold mb-6">Login History</h2>

                    <?php if (empty($loginHistory)): ?>
                        <div class="text-center py-8 text-app-text-secondary">
                            <i class="fas fa-history text-4xl mb-4 opacity-30"></i>
                            <p>No login history found for this user.</p>
                        </div>
                    <?php else: ?>
                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead>
                                    <tr class="border-b border-app-border">
                                        <th class="text-left py-3 px-4 text-app-text-secondary font-medium">Date/Time</th>
                                        <th class="text-left py-3 px-4 text-app-text-secondary font-medium">IP Address</th>
                                        <th class="text-left py-3 px-4 text-app-text-secondary font-medium">Device</th>
                                        <th class="text-left py-3 px-4 text-app-text-secondary font-medium">Browser</th>
                                        <th class="text-left py-3 px-4 text-app-text-secondary font-medium">Location</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($loginHistory as $login): ?>
                                        <tr class="border-b border-app-border hover:bg-app-card-hover transition-colors">
                                            <td class="py-3 px-4"><?= date('d/m/Y H:i', strtotime($login['timestamp'])) ?></td>
                                            <td class="py-3 px-4"><?= $login['ip_address'] ?></td>
                                            <td class="py-3 px-4"><?= $login['device'] ?: 'Unknown' ?></td>
                                            <td class="py-3 px-4"><?= $login['browser'] ?: 'Unknown' ?></td>
                                            <td class="py-3 px-4"><?= $login['location'] ?: 'Unknown' ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Contenu de l'onglet Clés API -->
                <div id="api-keys-content" class="tab-content card p-6 animate-fade-in hidden">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-xl font-bold">API Keys</h2>
                        <button id="create-api-key-btn"
                            class="px-4 py-2 bg-app-accent hover:bg-app-accent-hover text-white rounded-lg transition-colors">
                            <i class="fas fa-plus mr-2"></i>Create API Key
                        </button>
                    </div>

                    <?php if (empty($apiKeys)): ?>
                        <div class="text-center py-8 text-app-text-secondary">
                            <i class="fas fa-key text-4xl mb-4 opacity-30"></i>
                            <p>No API keys found for this user.</p>
                        </div>
                    <?php else: ?>
                        <div class="space-y-4">
                            <?php foreach ($apiKeys as $key): ?>
                                <div class="p-4 bg-app-card-hover rounded-lg">
                                    <div class="flex justify-between items-start">
                                        <div>
                                            <h3 class="font-medium"><?= htmlspecialchars($key['name'] ?: 'API Key') ?></h3>
                                            <div class="flex flex-wrap gap-x-4 gap-y-1 mt-1 text-sm text-app-text-secondary">
                                                <span>Created: <?= date('d/m/Y', strtotime($key['created_at'])) ?></span>
                                                <?php
                                                $permissions = json_decode($key['permissions'], true);
                                                if (is_array($permissions)):
                                                    ?>
                                                    <span>Permissions: <?= implode(', ', $permissions) ?></span>
                                                <?php endif; ?>
                                            </div>
                                            <div class="mt-2">
                                                <span
                                                    class="px-2 py-1 rounded-full text-xs <?= $key['is_active'] ? 'bg-app-green/20 text-app-green' : 'bg-app-red/20 text-app-red' ?>">
                                                    <?= $key['is_active'] ? 'Active' : 'Inactive' ?>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="flex space-x-2">
                                            <?php if ($key['is_active']): ?>
                                                <form action="/admin/deactivate-api-key" method="POST">
                                                    <input type="hidden" name="key_id" value="<?= $key['id'] ?>">
                                                    <button type="submit"
                                                        class="px-3 py-1 bg-app-red/10 text-app-red rounded-lg hover:bg-app-red/20 transition-colors">
                                                        <i class="fas fa-ban"></i>
                                                    </button>
                                                </form>
                                            <?php else: ?>
                                                <form action="/admin/activate-api-key" method="POST">
                                                    <input type="hidden" name="key_id" value="<?= $key['id'] ?>">
                                                    <button type="submit"
                                                        class="px-3 py-1 bg-app-green/10 text-app-green rounded-lg hover:bg-app-green/20 transition-colors">
                                                        <i class="fas fa-check"></i>
                                                    </button>
                                                </form>
                                            <?php endif; ?>
                                            <form action="/admin/delete-api-key" method="POST"
                                                onsubmit="return confirm('Are you sure you want to delete this API key?');">
                                                <input type="hidden" name="key_id" value="<?= $key['id'] ?>">
                                                <button type="submit"
                                                    class="px-3 py-1 bg-app-red/10 text-app-red rounded-lg hover:bg-app-red/20 transition-colors">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <?php if (isset($_SESSION['new_api_key'])): ?>
                        <div
                            class="mt-6 p-4 bg-app-green/10 border border-app-green/20 rounded-lg text-app-green animate-fade-in">
                            <div class="flex items-start">
                                <i class="fas fa-info-circle mt-0.5 mr-3"></i>
                                <div>
                                    <p class="font-medium">New API Key Created</p>
                                    <p class="mt-2">Make sure to copy this key now. You won't be able to see it again!</p>
                                    <div class="mt-2 p-3 bg-black rounded-lg font-mono text-sm break-all">
                                        <?= $_SESSION['new_api_key'] ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php unset($_SESSION['new_api_key']); ?>
                    <?php endif; ?>
                </div>

                <!-- Contenu de l'onglet Transactions récentes -->
                <div id="recent-trades-content" class="tab-content card p-6 animate-fade-in hidden">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-xl font-bold">Recent Trades</h2>
                        <a href="/admin/user/<?= $targetUser['id'] ?>/trades"
                            class="px-4 py-2 bg-app-accent/10 text-app-accent rounded-lg hover:bg-app-accent/20 transition-colors">
                            <i class="fas fa-external-link-alt mr-2"></i>View All
                        </a>
                    </div>

                    <?php if (empty($trades)): ?>
                        <div class="text-center py-8 text-app-text-secondary">
                            <i class="fas fa-chart-line text-4xl mb-4 opacity-30"></i>
                            <p>No trades found for this user.</p>
                        </div>
                    <?php else: ?>
                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead>
                                    <tr class="border-b border-app-border">
                                        <th class="text-left py-3 px-4 text-app-text-secondary font-medium">Crypto</th>
                                        <th class="text-left py-3 px-4 text-app-text-secondary font-medium">Type</th>
                                        <th class="text-left py-3 px-4 text-app-text-secondary font-medium">Amount</th>
                                        <th class="text-left py-3 px-4 text-app-text-secondary font-medium">Price</th>
                                        <th class="text-left py-3 px-4 text-app-text-secondary font-medium">Total</th>
                                        <th class="text-left py-3 px-4 text-app-text-secondary font-medium">Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($trades as $trade): ?>
                                        <tr class="border-b border-app-border hover:bg-app-card-hover transition-colors">
                                            <td class="py-3 px-4">
                                                <?= $trade['mapped_instrument'] ?? $trade['base_quote'] ?? 'Unknown' ?>
                                            </td>
                                            <td class="py-3 px-4">
                                                <span
                                                    class="px-2 py-1 rounded-full text-xs <?= $trade['type'] === 'buy' ? 'bg-app-green/20 text-app-green' : 'bg-app-red/20 text-app-red' ?>">
                                                    <?= ucfirst($trade['type']) ?>
                                                </span>
                                            </td>
                                            <td class="py-3 px-4"><?= number_format($trade['amount'], 8) ?></td>
                                            <td class="py-3 px-4">$<?= number_format($trade['price'], 2) ?></td>
                                            <td class="py-3 px-4">$<?= number_format($trade['amount'] * $trade['price'], 2) ?>
                                            </td>
                                            <td class="py-3 px-4 text-app-text-secondary">
                                                <?= date('d/m/Y H:i', strtotime($trade['created_at'] ?? $trade['timestamp'])) ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Fenêtre modale de réinitialisation du mot de passe -->
    <div id="reset-password-modal" class="modal">
        <div class="modal-content">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-bold">Reset User Password</h3>
                <button id="close-modal" class="text-app-text-secondary hover:text-app-text">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <p class="text-app-text-secondary mb-6">
                This will reset the password for user <?= htmlspecialchars($targetUser['email']) ?>.
                A new random password will be generated.
            </p>
            <form action="/admin/reset-password" method="POST">
                <input type="hidden" name="user_id" value="<?= $targetUser['id'] ?>">
                <div class="flex justify-end space-x-4">
                    <button type="button" id="cancel-reset"
                        class="px-4 py-2 border border-app-border rounded-lg text-app-text-secondary hover:text-app-text transition-colors">
                        Cancel
                    </button>
                    <button type="submit"
                        class="px-4 py-2 bg-app-accent hover:bg-app-accent-hover text-white rounded-lg transition-colors">
                        Reset Password
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Fenêtre modale de création de clé API -->
    <div id="create-api-key-modal" class="modal">
        <div class="modal-content">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-bold">Create API Key</h3>
                <button id="close-api-modal" class="text-app-text-secondary hover:text-app-text">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <p class="text-app-text-secondary mb-6">
                Create a new API key for user <?= htmlspecialchars($targetUser['email']) ?>.
            </p>
            <form action="/admin/create-api-key" method="POST">
                <input type="hidden" name="user_id" value="<?= $targetUser['id'] ?>">

                <div class="mb-4">
                    <label for="key_name" class="block text-sm font-medium text-app-text mb-2">Key Name</label>
                    <input type="text" id="key_name" name="key_name"
                        class="w-full bg-app-bg border border-app-border rounded-lg px-4 py-2 text-app-text focus:outline-none focus:ring-2 focus:ring-app-accent/50"
                        placeholder="My API Key">
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-medium text-app-text mb-2">Permissions</label>
                    <div class="space-y-2">
                        <label class="flex items-center">
                            <input type="checkbox" name="permissions[]" value="read" checked
                                class="mr-2 rounded bg-app-bg border-app-border text-app-accent focus:ring-app-accent/50">
                            <span>Read (View data)</span>
                        </label>
                        <label class="flex items-center">
                            <input type="checkbox" name="permissions[]" value="trade"
                                class="mr-2 rounded bg-app-bg border-app-border text-app-accent focus:ring-app-accent/50">
                            <span>Trade (Create and manage trades)</span>
                        </label>
                        <label class="flex items-center">
                            <input type="checkbox" name="permissions[]" value="account"
                                class="mr-2 rounded bg-app-bg border-app-border text-app-accent focus:ring-app-accent/50">
                            <span>Account (Manage account settings)</span>
                        </label>
                    </div>
                </div>

                <div class="flex justify-end space-x-4">
                    <button type="button" id="cancel-api-key"
                        class="px-4 py-2 border border-app-border rounded-lg text-app-text-secondary hover:text-app-text transition-colors">
                        Cancel
                    </button>
                    <button type="submit"
                        class="px-4 py-2 bg-app-accent hover:bg-app-accent-hover text-white rounded-lg transition-colors">
                        Create API Key
                    </button>
                </div>
            </form>
        </div>
    </div>

    <?php require_once __DIR__ . '/../footer.php'; ?>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Switch d'onglet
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

                    // Masquer tous les contenus des onglets
                    tabContents.forEach(content => {
                        content.classList.add('hidden');
                    });

                    // Afficher le contenu de l'onglet correspondant
                    const contentId = button.id.replace('tab-', '') + '-content';
                    document.getElementById(contentId).classList.remove('hidden');
                });
            });

            // Fenêtre modale de réinitialisation du mot de passe
            const resetPasswordModal = document.getElementById('reset-password-modal');
            const resetPasswordBtn = document.getElementById('reset-password-btn');
            const closeModal = document.getElementById('close-modal');
            const cancelReset = document.getElementById('cancel-reset');

            resetPasswordBtn.addEventListener('click', () => {
                resetPasswordModal.classList.add('active');
            });

            closeModal.addEventListener('click', () => {
                resetPasswordModal.classList.remove('active');
            });

            cancelReset.addEventListener('click', () => {
                resetPasswordModal.classList.remove('active');
            });

            // Fenêtre modale de création de clé API
            const createApiKeyModal = document.getElementById('create-api-key-modal');
            const createApiKeyBtn = document.getElementById('create-api-key-btn');
            const closeApiModal = document.getElementById('close-api-modal');
            const cancelApiKey = document.getElementById('cancel-api-key');

            createApiKeyBtn.addEventListener('click', () => {
                createApiKeyModal.classList.add('active');
            });

            closeApiModal.addEventListener('click', () => {
                createApiKeyModal.classList.remove('active');
            });

            cancelApiKey.addEventListener('click', () => {
                createApiKeyModal.classList.remove('active');
            });

            // Fermer les modales en cliquant à l'extérieur
            window.addEventListener('click', (e) => {
                if (e.target === resetPasswordModal) {
                    resetPasswordModal.classList.remove('active');
                }
                if (e.target === createApiKeyModal) {
                    createApiKeyModal.classList.remove('active');
                }
            });
        });
    </script>
</body>

</html>