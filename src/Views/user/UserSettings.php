<!DOCTYPE html>
<html lang="en" class="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Settings</title>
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
            line-height: 1.6;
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

        /* Animation d'entrée */
        .animate-slide-in {
            animation: slideIn 0.6s ease-out;
        }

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


        .hover-lift {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .hover-lift:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.5);
        }

        /* Effet néon */
        .neon-border {
            box-shadow: 0 0 10px rgba(109, 40, 217, 0.5); 
        }

        /* Bascule de l'interrupteur */
        .toggle-checkbox:checked {
            right: 0;
            border-color: #6D28D9; 
        }

        .toggle-checkbox:checked+.toggle-label {
            background-color: #6D28D9; 
        }

        /* Animation des onglets */
        .tab-content {
            display: none;
            opacity: 0;
            transition: opacity 0.3s ease-in-out;
        }

        .tab-content.active {
            display: block;
            opacity: 1;
        }

        html {
            scroll-behavior: smooth;
        }
    </style>
</head>

<body class="font-sans antialiased tracking-tight min-h-screen bg-app-bg text-app-text">

    <?php require_once __DIR__ . '/../header.php'; ?>

    <div class="p-6 md:p-8 pt-14 md:pt-14">
        <div class="max-w-5xl mx-auto">
            <header class="mb-8">
                <div class="flex items-center gap-4 mb-6">
                    <a href="/users/dashboard" class="text-app-text-secondary hover:text-app-text transition-colors">
                        <i class="fas fa-arrow-left text-xl"></i>
                    </a>
                    <h1 class="text-3xl md:text-4xl font-bold tracking-tight gradient-text animate-slide-in">
                        Settings
                    </h1>
                </div>
                <p class="text-lg text-app-text-secondary animate-slide-in animate-delay-100">
                    Manage your account and preferences
                </p>
            </header>

            <?php if (isset($_SESSION['message'])): ?>
                <div class="bg-green-900/90 text-green-100 p-6 mb-8 rounded-2xl shadow-xl animate-fade-in neon-border card">
                    <p class="flex items-center">
                        <i class="fas fa-check-circle mr-3 text-xl"></i>
                        <?= $_SESSION['message'] ?>
                    </p>
                    <?php unset($_SESSION['message']); ?>
                </div>
            <?php endif; ?>

            <?php if (isset($_SESSION['error'])): ?>
                <div class="bg-red-900/90 text-red-100 p-6 mb-8 rounded-2xl shadow-xl animate-fade-in neon-border card">
                    <p class="flex items-center">
                        <i class="fas fa-exclamation-circle mr-3 text-xl"></i>
                        <?= $_SESSION['error'] ?>
                    </p>
                    <?php unset($_SESSION['error']); ?>
                </div>
            <?php endif; ?>

            <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
                <!-- Navigation de la barre latérale -->
                <div class="lg:col-span-1">
                    <div class="card shadow-xl rounded-2xl p-6 sticky top-8 animate-fade-in animate-delay-200">
                        <nav class="space-y-1">
                            <button onclick="showTab('profile')"
                                class="tab-button w-full flex items-center px-4 py-3 text-left rounded-xl transition-colors hover:bg-app-card-hover focus:outline-none focus:ring-2 focus:ring-app-accent focus:ring-opacity-50 active-tab">
                                <i class="fas fa-user-circle w-6 text-center mr-3 text-app-text-secondary"></i>
                                <span class="text-app-text">Profile</span>
                            </button>
                            <button onclick="showTab('security')"
                                class="tab-button w-full flex items-center px-4 py-3 text-left rounded-xl transition-colors hover:bg-app-card-hover focus:outline-none focus:ring-2 focus:ring-app-accent focus:ring-opacity-50"
                                data-tab="security">
                                <i class="fas fa-shield-alt w-6 text-center mr-3 text-app-text-secondary"></i>
                                <span class="text-app-text">Security</span>
                            </button>
                            <button onclick="showTab('api')"
                                class="tab-button w-full flex items-center px-4 py-3 text-left rounded-xl transition-colors hover:bg-app-card-hover focus:outline-none focus:ring-2 focus:ring-app-accent focus:ring-opacity-50"
                                data-tab="api">
                                <i class="fas fa-key w-6 text-center mr-3 text-app-text-secondary"></i>
                                <span class="text-app-text">API Keys</span>
                            </button>
                            <button onclick="showTab('activity')"
                                class="tab-button w-full flex items-center px-4 py-3 text-left rounded-xl transition-colors hover:bg-app-card-hover focus:outline-none focus:ring-2 focus:ring-app-accent focus:ring-opacity-50"
                                data-tab="activity">
                                <i class="fas fa-history w-6 text-center mr-3 text-app-text-secondary"></i>
                                <span class="text-app-text">Login History</span>
                            </button>
                        </nav>
                        <div class="mt-8 pt-6 border-t border-app-border">
                            <a href="/logout"
                                class="w-full flex items-center px-4 py-3 text-left rounded-xl text-red-400 transition-colors hover:bg-red-900/30 hover:text-red-300">
                                <i class="fas fa-sign-out-alt w-6 text-center mr-3"></i>
                                <span class="text-app-text">Logout</span>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Contenu principal -->
                <div class="lg:col-span-3">
                    <!-- Onglet Profil -->
                    <div id="profile-tab" class="tab-content active animate-fade-in animate-delay-300">
                        <section class="card shadow-2xl rounded-2xl p-8 mb-8 animate-fade-in neon-border">
                            <h2 class="text-2xl font-bold text-app-text mb-6 flex items-center">
                                <i class="fas fa-user-circle mr-3 text-app-accent"></i>
                                Profile Information
                            </h2>
                            <form action="/settings/profile/update" method="POST" class="space-y-6">
                                <div class="flex flex-col md:flex-row gap-6">
                                    <div class="w-full md:w-1/2">
                                        <label for="email" class="block text-sm font-medium text-app-text-secondary mb-2">Email
                                            Address</label>
                                        <input type="email" id="email" name="email"
                                            value="<?= htmlspecialchars($user['email']) ?>"
                                            class="w-full bg-app-card-hover border border-app-border rounded-xl px-4 py-3 text-app-text focus:outline-none focus:ring-2 focus:ring-app-accent focus:border-transparent transition-all">
                                    </div>
                                    <div class="w-full md:w-1/2">
                                        <label for="username" class="block text-sm font-medium text-app-text-secondary mb-2">Username</label>
                                        <input type="text" id="username" name="username"
                                            value="<?= htmlspecialchars($user['username'] ?? '') ?>"
                                            class="w-full bg-app-card-hover border border-app-border rounded-xl px-4 py-3 text-app-text focus:outline-none focus:ring-2 focus:ring-app-accent focus:border-transparent transition-all">
                                    </div>
                                </div>

                                <div>
                                    <label for="bio" class="block text-sm font-medium text-app-text-secondary mb-2">Bio</label>
                                    <textarea id="bio" name="bio" rows="4"
                                        class="w-full bg-app-card-hover border border-app-border rounded-xl px-4 py-3 text-app-text focus:outline-none focus:ring-2 focus:ring-app-accent focus:border-transparent transition-all"><?= htmlspecialchars($user['bio'] ?? '') ?></textarea>
                                </div>

                                <div class="flex justify-end">
                                    <button type="submit"
                                        class="bg-app-accent hover:bg-app-accent-hover text-white font-medium py-3 px-6 rounded-xl hover-lift transition focus:outline-none focus:ring-2 focus:ring-app-accent focus:ring-opacity-50">
                                        <i class="fas fa-save mr-2"></i> Save Changes
                                    </button>
                                </div>
                            </form>
                        </section>

                        <section class="card shadow-2xl rounded-2xl p-8 mb-8 animate-fade-in neon-border">
                            <h2 class="text-2xl font-bold text-app-text mb-6 flex items-center">
                                <i class="fas fa-image mr-3 text-app-accent"></i>
                                Profile Picture
                            </h2>
                            <div class="flex flex-col md:flex-row items-center gap-8">
                                <div class="relative group">
                                    <div
                                        class="w-32 h-32 rounded-full bg-gray-800 flex items-center justify-center overflow-hidden border-4 border-app-border">
                                        <?php if (isset($user['avatar']) && !empty($user['avatar'])): ?>
                                            <img src="<?= htmlspecialchars($user['avatar']) ?>" alt="Avatar"
                                                class="w-full h-full object-cover">
                                        <?php else: ?>
                                            <i class="fas fa-user text-5xl text-gray-600"></i>
                                        <?php endif; ?>
                                    </div>
                                    <div
                                        class="absolute inset-0 bg-black bg-opacity-50 rounded-full flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity cursor-pointer">
                                        <i class="fas fa-camera text-white text-xl"></i>
                                    </div>
                                </div>
                                <div class="flex-1">
                                    <form action="/settings/avatar/update" method="POST" enctype="multipart/form-data"
                                        class="space-y-4">
                                        <div class="flex flex-col">
                                            <label for="avatar" class="block text-sm font-medium text-app-text-secondary mb-2">Change
                                                your profile picture</label>
                                            <input type="file" id="avatar" name="avatar" accept="image/*"
                                                class="w-full bg-app-card-hover border border-app-border rounded-xl px-4 py-3 text-app-text focus:outline-none focus:ring-2 focus:ring-app-accent focus:border-transparent transition-all">
                                            <p class="text-xs text-app-text-secondary mt-2">Accepted formats: JPG, PNG. Max size:
                                                2MB</p>
                                        </div>
                                        <div class="flex justify-end">
                                            <button type="submit"
                                                class="bg-app-accent hover:bg-app-accent-hover text-white font-medium py-2 px-4 rounded-xl hover-lift transition focus:outline-none focus:ring-2 focus:ring-app-accent focus:ring-opacity-50">
                                                <i class="fas fa-upload mr-2"></i> Upload
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </section>

                        <section class="card shadow-2xl rounded-2xl p-8 animate-fade-in neon-border">
                            <h2 class="text-2xl font-bold text-app-text mb-6 flex items-center">
                                <i class="fas fa-trash-alt mr-3 text-red-500"></i>
                                Delete Account
                            </h2>
                            <div class="bg-red-900/20 border border-red-800/50 rounded-xl p-6 mb-6">
                                <p class="text-red-300 mb-4">
                                    <i class="fas fa-exclamation-triangle mr-2"></i>
                                    Warning: Deleting your account is irreversible. All your data will be permanently
                                    erased.
                                </p>
                                <ul class="list-disc list-inside text-red-300/80 text-sm space-y-1">
                                    <li>Your personal information</li>
                                    <li>Your trade history</li>
                                    <li>Your API keys</li>
                                    <li>Your preferences and settings</li>
                                </ul>
                            </div>
                            <div class="flex justify-end">
                                <button type="button" onclick="confirmDeleteAccount()"
                                    class="bg-red-600 hover:bg-red-700 text-white font-medium py-3 px-6 rounded-xl hover-lift transition focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-opacity-50">
                                    <i class="fas fa-trash-alt mr-2"></i> Delete My Account
                                </button>
                            </div>
                        </section>
                    </div>

                    <!-- Onglet Sécurité -->
                    <div id="security-tab" class="tab-content">
                        <section class="card shadow-2xl rounded-2xl p-8 mb-8 animate-fade-in neon-border">
                            <h2 class="text-2xl font-bold text-app-text mb-6 flex items-center">
                                <i class="fas fa-lock mr-3 text-app-accent"></i>
                                Change Password
                            </h2>
                            <form action="/settings/password/update" method="POST" class="space-y-6" id="password-form">
                                <div>
                                    <label for="current_password" class="block text-sm font-medium text-app-text-secondary mb-2">Current
                                        Password</label>
                                    <input type="password" id="current_password" name="current_password"
                                        class="w-full bg-app-card-hover border border-app-border rounded-xl px-4 py-3 text-app-text focus:outline-none focus:ring-2 focus:ring-app-accent focus:border-transparent transition-all">
                                </div>

                                <div>
                                    <label for="new_password" class="block text-sm font-medium text-app-text-secondary mb-2">New
                                        Password</label>
                                    <input type="password" id="new_password" name="new_password"
                                        class="w-full bg-app-card-hover border border-app-border rounded-xl px-4 py-3 text-app-text focus:outline-none focus:ring-2 focus:ring-app-accent focus:border-transparent transition-all">
                                </div>

                                <div>
                                    <label for="confirm_password"
                                        class="block text-sm font-medium text-app-text-secondary mb-2">Confirm New Password</label>
                                    <input type="password" id="confirm_password" name="confirm_password"
                                        class="w-full bg-app-card-hover border border-app-border rounded-xl px-4 py-3 text-app-text focus:outline-none focus:ring-2 focus:ring-app-accent focus:border-transparent transition-all">
                                </div>

                                <div class="bg-app-card-hover rounded-xl p-4">
                                    <h3 class="font-medium text-app-text mb-2">Password Requirements</h3>
                                    <ul class="space-y-1 text-sm text-app-text-secondary">
                                        <li id="length-check" class="flex items-center">
                                            <i class="fas fa-circle text-xs mr-2 text-gray-600"></i>
                                            At least 8 characters
                                        </li>
                                        <li id="uppercase-check" class="flex items-center">
                                            <i class="fas fa-circle text-xs mr-2 text-gray-600"></i>
                                            At least one uppercase letter
                                        </li>
                                        <li id="lowercase-check" class="flex items-center">
                                            <i class="fas fa-circle text-xs mr-2 text-gray-600"></i>
                                            At least one lowercase letter
                                        </li>
                                        <li id="number-check" class="flex items-center">
                                            <i class="fas fa-circle text-xs mr-2 text-gray-600"></i>
                                            At least one number
                                        </li>
                                        <li id="special-check" class="flex items-center">
                                            <i class="fas fa-circle text-xs mr-2 text-gray-600"></i>
                                            At least one special character
                                        </li>
                                    </ul>
                                </div>

                                <div class="flex justify-end">
                                    <button type="submit"
                                        class="bg-app-accent hover:bg-app-accent-hover text-white font-medium py-3 px-6 rounded-xl hover-lift transition focus:outline-none focus:ring-2 focus:ring-app-accent focus:ring-opacity-50">
                                        <i class="fas fa-save mr-2"></i> Update Password
                                    </button>
                                </div>
                            </form>
                        </section>

                        <section class="card shadow-2xl rounded-2xl p-8 animate-fade-in neon-border">
                            <h2 class="text-2xl font-bold text-app-text mb-6 flex items-center">
                                <i class="fas fa-globe mr-3 text-app-accent"></i>
                                Active Sessions
                            </h2>
                            <div class="space-y-4">
                                <div
                                    class="bg-app-card-hover border border-app-accent-secondary/30 rounded-xl p-4 flex items-center justify-between">
                                    <div class="flex items-center">
                                        <div class="bg-app-accent-secondary/20 p-2 rounded-full mr-4">
                                            <i class="fas fa-laptop text-app-accent-secondary"></i>
                                        </div>
                                        <div>
                                            <p class="font-medium text-app-text">Current Session</p>
                                            <p class="text-sm text-app-text-secondary">
                                                <span
                                                    class="mr-2"><?= $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown Browser' ?></span>
                                                <span class="text-gray-500">•</span>
                                                <span class="ml-2"><?= $_SERVER['REMOTE_ADDR'] ?? 'Unknown IP' ?></span>
                                            </p>
                                        </div>
                                    </div>
                                    <span class="px-3 py-1 bg-green-900/30 text-app-green text-xs rounded-full">Active</span>
                                </div>

                                <?php foreach (($login_history ?? []) as $session): ?>
                                    <div class="bg-app-card-hover rounded-xl p-4 flex items-center justify-between">
                                        <div class="flex items-center">
                                            <div class="bg-gray-700 p-2 rounded-full mr-4">
                                                <i class="fas fa-desktop text-gray-400"></i>
                                            </div>
                                            <div>
                                                <p class="font-medium text-app-text">
                                                    <?= $session['device'] ?? 'Unknown Device' ?>
                                                </p>
                                                <p class="text-sm text-app-text-secondary">
                                                    <span class="mr-2"><?= $session['ip_address'] ?></span>
                                                    <span class="text-gray-500">•</span>
                                                    <span
                                                        class="ml-2"><?= date('d/m/Y H:i', strtotime($session['timestamp'])) ?></span>
                                                </p>
                                            </div>
                                        </div>
                                        <form action="/settings/sessions/revoke" method="POST" class="inline">
                                            <input type="hidden" name="session_id" value="<?= $session['id'] ?>">
                                        </form>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </section>
                    </div>

                    <!-- Onglet Clés API -->
                    <div id="api-tab" class="tab-content">
                        <section class="card shadow-2xl rounded-2xl p-8 mb-8 animate-fade-in neon-border">
                            <div class="flex justify-between items-center mb-6">
                                <h2 class="text-2xl font-bold text-app-text flex items-center">
                                    <i class="fas fa-key mr-3 text-app-accent"></i>
                                    API Keys
                                </h2>
                                <button type="button" onclick="showNewApiKeyForm()"
                                    class="bg-app-accent hover:bg-app-accent-hover text-white font-medium py-2 px-4 rounded-xl hover-lift transition focus:outline-none focus:ring-2 focus:ring-app-accent focus:ring-opacity-50">
                                    <i class="fas fa-plus mr-2"></i> New Key
                                </button>
                            </div>

                            <div id="new-api-key-form"
                                class="hidden bg-app-card-hover rounded-xl p-6 mb-6 border border-app-accent-secondary/30">
                                <h3 class="font-medium text-app-text mb-4">Generate a new API Key</h3>
                                <form action="/settings/api-keys/create" method="POST" class="space-y-4">
                                    <div>
                                        <label for="key_name" class="block text-sm font-medium text-app-text-secondary mb-2">Key Name</label>
                                        <input type="text" id="key_name" name="key_name" placeholder="ex: Trading Bot"
                                            class="w-full bg-app-bg border border-app-border rounded-xl px-4 py-3 text-app-text focus:outline-none focus:ring-2 focus:ring-app-accent focus:border-transparent transition-all">
                                    </div>
                                    <div>
                                        <label for="key_permissions"
                                            class="block text-sm font-medium text-app-text-secondary mb-2">Permissions</label>
                                        <div class="space-y-2">
                                            <label class="flex items-center">
                                                <input type="checkbox" name="permissions[]" value="read"
                                                    class="form-checkbox h-5 w-5 text-app-accent rounded border-app-border bg-app-bg focus:ring-app-accent">
                                                <span class="ml-2 text-app-text-secondary">Read (view data)</span>
                                            </label>
                                            <label class="flex items-center">
                                                <input type="checkbox" name="permissions[]" value="trade"
                                                    class="form-checkbox h-5 w-5 text-app-accent rounded border-app-border bg-app-bg focus:ring-app-accent">
                                                <span class="ml-2 text-app-text-secondary">Trade (buy/sell)</span>
                                            </label>
                                            <label class="flex items-center">
                                                <input type="checkbox" name="permissions[]" value="withdraw"
                                                    class="form-checkbox h-5 w-5 text-app-accent rounded border-app-border bg-app-bg focus:ring-app-accent">
                                                <span class="ml-2 text-app-text-secondary">Withdraw (transfer funds)</span>
                                            </label>
                                        </div>
                                    </div>
                                    <div class="flex justify-end gap-3">
                                        <button type="button" onclick="hideNewApiKeyForm()"
                                            class="bg-gray-700 hover:bg-gray-600 text-white font-medium py-2 px-4 rounded-xl transition focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-opacity-50">
                                            Cancel
                                        </button>
                                        <button type="submit"
                                            class="bg-app-accent hover:bg-app-accent-hover text-white font-medium py-2 px-4 rounded-xl hover-lift transition focus:outline-none focus:ring-2 focus:ring-app-accent focus:ring-opacity-50">
                                            Generate
                                        </button>
                                    </div>
                                </form>
                            </div>

                            <div id="new-api-key-result"
                                class="hidden bg-app-card-hover rounded-xl p-6 mb-6 border border-app-green/30">
                                <div class="flex items-center justify-between mb-4">
                                    <h3 class="font-medium text-app-text">Your new API Key</h3>
                                    <button type="button" onclick="hideApiKeyResult()"
                                        class="text-app-text-secondary hover:text-app-text">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                                <div class="bg-app-card-hover rounded-lg p-4 mb-4">
                                    <p class="text-app-text-secondary text-sm mb-1">API Key (will be shown only once):</p>
                                    <div class="flex items-center">
                                        <input type="text" id="api_key_value" value="<?= $_SESSION['new_api_key'] ?? '' ?>"
                                            readonly
                                            class="bg-transparent border-0 text-app-accent font-mono flex-1 focus:outline-none">
                                        <button type="button" onclick="copyApiKey()"
                                            class="ml-2 text-app-text-secondary hover:text-app-text">
                                            <i class="fas fa-copy"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="bg-yellow-900/20 border border-app-yellow/50 rounded-lg p-4">
                                    <p class="text-app-yellow text-sm flex items-start">
                                        <i class="fas fa-exclamation-triangle mt-1 mr-2"></i>
                                        <span>This key will be displayed only once. Please copy and store it in a safe
                                            place. For security reasons, we cannot display it again.</span>
                                    </p>
                                </div>
                            </div>

                            <?php if (empty($api_keys ?? [])): ?>
                                <div class="bg-app-card-hover rounded-xl p-8 text-center">
                                    <i class="fas fa-key text-gray-600 text-5xl mb-4"></i>
                                    <p class="text-app-text-secondary mb-4">You don't have any API keys yet</p>
                                    <button type="button" onclick="showNewApiKeyForm()"
                                        class="bg-app-accent hover:bg-app-accent-hover text-white font-medium py-2 px-4 rounded-xl hover-lift transition focus:outline-none focus:ring-2 focus:ring-app-accent focus:ring-opacity-50">
                                        <i class="fas fa-plus mr-2"></i> Create Key
                                    </button>
                                </div>
                            <?php else: ?>
                                <div class="overflow-x-auto">
                                    <table class="w-full text-left text-sm">
                                        <thead>
                                            <tr class="bg-app-card-hover">
                                                <th class="px-6 py-4 font-semibold text-app-text-secondary">Name</th>
                                                <th class="px-6 py-4 font-semibold text-app-text-secondary">Prefix</th>
                                                <th class="px-6 py-4 font-semibold text-app-text-secondary">Permissions</th>
                                                <th class="px-6 py-4 font-semibold text-app-text-secondary">Created At</th>
                                                <th class="px-6 py-4 font-semibold text-app-text-secondary">Status</th>
                                                <th class="px-6 py-4 font-semibold text-app-text-secondary">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($api_keys as $key): ?>
                                                <tr class="hover:bg-app-card-hover transition duration-200">
                                                    <td class="border-t border-app-border px-6 py-4">
                                                        <?= htmlspecialchars($key['name'] ?? 'API Key') ?>
                                                    </td>
                                                    <td class="border-t border-app-border px-6 py-4 font-mono">
                                                        <?= substr($key['api_key'], 0, 8) ?>...
                                                    </td>
                                                    <td class="border-t border-app-border px-6 py-4">
                                                        <?php
                                                        $permissions = json_decode($key['permissions'] ?? '["read"]', true);
                                                        foreach ($permissions as $perm):
                                                            ?>
                                                            <span
                                                                class="inline-block px-2 py-1 bg-gray-800 text-app-text-secondary text-xs rounded mr-1 mb-1">
                                                                <?= $perm ?>
                                                            </span>
                                                        <?php endforeach; ?>
                                                    </td>
                                                    <td class="border-t border-app-border px-6 py-4">
                                                        <?= date('d/m/Y H:i', strtotime($key['created_at'])) ?>
                                                    </td>
                                                    <td class="border-t border-app-border px-6 py-4">
                                                        <span
                                                            class="px-3 py-1 rounded-full text-xs font-medium <?= $key['is_active'] ? 'bg-green-900/30 text-app-green' : 'bg-red-900/30 text-app-red' ?>">
                                                            <?= $key['is_active'] ? 'Active' : 'Inactive' ?>
                                                        </span>
                                                    </td>
                                                    <td class="border-t border-app-border px-6 py-4">
                                                        <div class="flex space-x-2">
                                                            <form action="/settings/api-keys/toggle" method="POST" class="inline">
                                                                <input type="hidden" name="key_id" value="<?= $key['id'] ?>">
                                                                <input type="hidden" name="status"
                                                                    value="<?= $key['is_active'] ? '0' : '1' ?>">
                                                                <button type="submit"
                                                                    class="text-app-text-secondary hover:text-app-text transition-colors"
                                                                    title="<?= $key['is_active'] ? 'Deactivate' : 'Activate' ?>">
                                                                    <i
                                                                        class="fas <?= $key['is_active'] ? 'fa-toggle-on text-app-accent-secondary' : 'fa-toggle-off' ?>"></i>
                                                                </button>
                                                            </form>
                                                            <form action="/settings/api-keys/delete" method="POST" class="inline"
                                                                onsubmit="return confirm('Are you sure you want to delete this API key?');">
                                                                <input type="hidden" name="key_id" value="<?= $key['id'] ?>">
                                                                <button type="submit"
                                                                    class="text-red-400 hover:text-red-300 transition-colors"
                                                                    title="Delete">
                                                                    <i class="fas fa-trash-alt"></i>
                                                                </button>
                                                            </form>
                                                        </div>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php endif; ?>
                        </section>

                        <section class="card shadow-2xl rounded-2xl p-8 animate-fade-in neon-border">
                            <h2 class="text-2xl font-bold text-app-text mb-6 flex items-center">
                                <i class="fas fa-info-circle mr-3 text-app-accent"></i>
                                API Information
                            </h2>
                            <div class="space-y-4">
                                <div class="bg-app-card-hover rounded-xl p-6">
                                    <h3 class="font-medium text-app-text mb-2">Using API Keys</h3>
                                    <p class="text-app-text-secondary mb-4">
                                        API keys allow you to access our API to automate your trades or integrate our
                                        services into your applications.
                                    </p>
                                    <div class="bg-app-card-hover rounded-lg p-4 mb-4">
                                        <p class="text-app-text-secondary text-sm mb-2">Request Example:</p>
                                        <pre class="bg-gray-950 p-3 rounded text-app-accent font-mono text-sm overflow-x-auto">
curl -X GET "https://http://62.72.18.63:11003/v1/account/balance" \
-H "Authorization: Bearer YOUR_API_KEY" \
-H "Content-Type: application/json"</pre>
                                    </div>
                                    <a href="http://62.72.18.63:11044/api-docs"
                                        class="text-app-accent hover:text-app-accent-hover transition-colors flex items-center">
                                        <span>View full documentation</span>
                                        <i class="fas fa-arrow-right ml-2"></i>
                                    </a>
                                </div>

                                <div class="bg-app-card-hover rounded-xl p-6">
                                    <h3 class="font-medium text-app-text mb-2">API Key Security</h3>
                                    <ul class="list-disc list-inside text-app-text-secondary space-y-2">
                                        <li>Never share your API keys with others</li>
                                        <li>Limit the permissions of your keys to the strict minimum necessary</li>
                                        <li>Regularly monitor the activity of your API keys</li>
                                        <li>Disable or delete keys you no longer use</li>
                                    </ul>
                                </div>
                            </div>
                        </section>
                    </div>


                    <!-- Onglet Activité -->
                    <div id="activity-tab" class="tab-content">
                        <section class="card shadow-2xl rounded-2xl p-8 mb-8 animate-fade-in neon-border">
                            <h2 class="text-2xl font-bold text-app-text mb-6 flex items-center">
                                <i class="fas fa-history mr-3 text-app-accent"></i>
                                Login History
                            </h2>

                            <?php if (empty($login_history ?? [])): ?>
                                <div class="bg-app-card-hover rounded-xl p-8 text-center">
                                    <i class="fas fa-history text-gray-600 text-5xl mb-4"></i>
                                    <p class="text-app-text-secondary">No login history available</p>
                                </div>
                            <?php else: ?>
                                <div class="space-y-4">
                                    <?php foreach (($login_history ?? []) as $index => $login): ?>
                                        <div
                                            class="bg-app-card-hover rounded-xl p-4 flex items-center justify-between <?= $index === 0 ? 'border border-app-accent-secondary/30' : '' ?>">
                                            <div class="flex items-center">
                                                <div
                                                    class="<?= $index === 0 ? 'bg-app-accent-secondary/20' : 'bg-gray-700' ?> p-2 rounded-full mr-4">
                                                    <i
                                                        class="fas <?= $index === 0 ? 'fa-laptop text-app-accent-secondary' : 'fa-desktop text-gray-400' ?>"></i>
                                                </div>
                                                <div>
                                                    <div class="flex items-center">
                                                        <p class="font-medium text-app-text">
                                                            <?= $login['device'] ?? 'Unknown Device' ?>
                                                        </p>
                                                        <?php if ($index === 0): ?>
                                                            <span
                                                                class="ml-2 px-2 py-0.5 bg-app-accent-secondary/20 text-app-accent-secondary text-xs rounded-full">Current</span>
                                                        <?php endif; ?>
                                                    </div>
                                                    <p class="text-sm text-app-text-secondary">
                                                        <span class="mr-2"><?= $login['ip_address'] ?></span>
                                                        <span class="text-gray-500">•</span>
                                                        <span
                                                            class="ml-2"><?= date('d/m/Y H:i', strtotime($login['timestamp'])) ?></span>
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="text-right">
                                                <p class="text-sm text-app-text-secondary">
                                                    <?= $login['location'] ?? 'Unknown Location' ?>
                                                </p>
                                                <p class="text-xs text-app-text-secondary"><?= $login['browser'] ?? 'Unknown Browser' ?>
                                                </p>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </section>


                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de confirmation de suppression de compte -->
    <div id="delete-account-modal"
        class="fixed inset-0 bg-black bg-opacity-70 flex items-center justify-center z-50 hidden">
        <div class="card rounded-2xl p-8 max-w-md w-full mx-4 animate-fade-in">
            <h3 class="text-xl font-bold text-app-text mb-4">Confirm Account Deletion</h3>
            <p class="text-app-text-secondary mb-6">
                This action is irreversible. All your data will be permanently deleted.
                Please enter your password to confirm.
            </p>
            <form action="/settings/account/delete" method="POST" class="space-y-4">
                <div>
                    <label for="confirm_password" class="block text-sm font-medium text-app-text-secondary mb-2">Password</label>
                    <input type="password" id="confirm_password" name="confirm_password"
                        class="w-full bg-app-card-hover border border-app-border rounded-xl px-4 py-3 text-app-text focus:outline-none focus:ring-2 focus:ring-app-accent focus:border-transparent transition-all">
                </div>
                <div class="flex justify-end gap-3 mt-6">
                    <button type="button" onclick="hideDeleteAccountModal()"
                        class="bg-gray-700 hover:bg-gray-600 text-white font-medium py-2 px-4 rounded-xl transition focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-opacity-50">
                        Cancel
                    </button>
                    <button type="submit"
                        class="bg-red-600 hover:bg-red-700 text-white font-medium py-2 px-4 rounded-xl hover-lift transition focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-opacity-50">
                        Permanently Delete
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Navigation par onglets
        function showTab(tabId) {
            // Masquer tous les onglets
            document.querySelectorAll('.tab-content').forEach(tab => {
                tab.classList.remove('active');
            });

            // Afficher l'onglet sélectionné
            document.getElementById(tabId + '-tab').classList.add('active');

            // Mettre à jour le bouton d'onglet actif
            document.querySelectorAll('.tab-button').forEach(button => {
                button.classList.remove('bg-app-card-hover', 'text-app-accent');
                button.querySelector('i').classList.remove('text-app-accent');
                button.querySelector('span').classList.remove('text-app-text');
            });

            const activeButton = document.querySelector(`[data-tab="${tabId}"]`);
            activeButton.classList.add('bg-app-card-hover');
            activeButton.querySelector('i').classList.add('text-app-accent');
            activeButton.querySelector('span').classList.add('text-app-text');


            // Enregistrer la préférence dans localStorage
            localStorage.setItem('activeSettingsTab', tabId);
        }

        // Bascule du formulaire de clé API
        function showNewApiKeyForm() {
            document.getElementById('new-api-key-form').classList.remove('hidden');
            document.getElementById('new-api-key-result').classList.add('hidden');
        }

        function hideNewApiKeyForm() {
            document.getElementById('new-api-key-form').classList.add('hidden');
        }

        function showApiKeyResult() {
            document.getElementById('new-api-key-form').classList.add('hidden');
            document.getElementById('new-api-key-result').classList.remove('hidden');
        }

        function hideApiKeyResult() {
            document.getElementById('new-api-key-result').classList.add('hidden');
        }

        function copyApiKey() {
            const apiKeyInput = document.getElementById('api_key_value');
            apiKeyInput.select();
            document.execCommand('copy');

            // Afficher la notification de copie
            const button = event.currentTarget;
            const originalHTML = button.innerHTML;
            button.innerHTML = '<i class="fas fa-check"></i>';
            setTimeout(() => {
                button.innerHTML = originalHTML;
            }, 2000);
        }

        // Modal de suppression de compte
        function confirmDeleteAccount() {
            document.getElementById('delete-account-modal').classList.remove('hidden');
        }

        function hideDeleteAccountModal() {
            document.getElementById('delete-account-modal').classList.add('hidden');
        }

        // Validation du mot de passe
        const passwordInput = document.getElementById('new_password');
        if (passwordInput) {
            passwordInput.addEventListener('input', validatePassword);
        }

        function validatePassword() {
            const password = passwordInput.value;

            // Vérification de la longueur
            const lengthCheck = document.getElementById('length-check');
            if (password.length >= 8) {
                lengthCheck.classList.add('text-app-green');
                lengthCheck.querySelector('i').classList.replace('fa-circle', 'fa-check-circle');
                lengthCheck.querySelector('i').classList.add('text-app-green');
            } else {
                lengthCheck.classList.remove('text-app-green');
                lengthCheck.querySelector('i').classList.replace('fa-check-circle', 'fa-circle');
                lengthCheck.querySelector('i').classList.remove('text-app-green');
            }

            // Vérification des majuscules
            const uppercaseCheck = document.getElementById('uppercase-check');
            if (/[A-Z]/.test(password)) {
                uppercaseCheck.classList.add('text-app-green');
                uppercaseCheck.querySelector('i').classList.replace('fa-circle', 'fa-check-circle');
                uppercaseCheck.querySelector('i').classList.add('text-app-green');
            } else {
                uppercaseCheck.classList.remove('text-app-green');
                uppercaseCheck.querySelector('i').classList.replace('fa-check-circle', 'fa-circle');
                uppercaseCheck.querySelector('i').classList.remove('text-app-green');
            }

            // Vérification des minuscules
            const lowercaseCheck = document.getElementById('lowercase-check');
            if (/[a-z]/.test(password)) {
                lowercaseCheck.classList.add('text-app-green');
                lowercaseCheck.querySelector('i').classList.replace('fa-circle', 'fa-check-circle');
                lowercaseCheck.querySelector('i').classList.add('text-app-green');
            } else {
                lowercaseCheck.classList.remove('text-app-green');
                lowercaseCheck.querySelector('i').classList.replace('fa-check-circle', 'fa-circle');
                lowercaseCheck.querySelector('i').classList.remove('text-app-green');
            }

            // Vérification des chiffres
            const numberCheck = document.getElementById('number-check');
            if (/[0-9]/.test(password)) {
                numberCheck.classList.add('text-app-green');
                numberCheck.querySelector('i').classList.replace('fa-circle', 'fa-check-circle');
                numberCheck.querySelector('i').classList.add('text-app-green');
            } else {
                numberCheck.classList.remove('text-app-green');
                numberCheck.querySelector('i').classList.replace('fa-check-circle', 'fa-circle');
                numberCheck.querySelector('i').classList.remove('text-app-green');
            }

            // Vérification des caractères spéciaux
            const specialCheck = document.getElementById('special-check');
            if (/[^A-Za-z0-9]/.test(password)) {
                specialCheck.classList.add('text-app-green');
                specialCheck.querySelector('i').classList.replace('fa-circle', 'fa-check-circle');
                specialCheck.querySelector('i').classList.add('text-app-green');
            } else {
                specialCheck.classList.remove('text-app-green');
                specialCheck.querySelector('i').classList.replace('fa-check-circle', 'fa-circle');
                specialCheck.querySelector('i').classList.remove('text-app-green');
            }
        }

        // Charger la préférence d'onglet enregistrée
        document.addEventListener('DOMContentLoaded', () => {
            const savedTab = localStorage.getItem('activeSettingsTab');
            if (savedTab) {
                showTab(savedTab);
            } else {
                showTab('profile');
            }

            // Animation au défilement
            const sections = document.querySelectorAll('section');

            const observer = new IntersectionObserver(entries => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('animate-fade-in');
                    }
                });
            }, { threshold: 0.1 });

            sections.forEach(section => {
                observer.observe(section);
            });

            // Afficher le résultat de la clé API s'il y a une nouvelle clé API
            <?php if (isset($_SESSION['new_api_key'])): ?>
                showApiKeyResult();
                <?php unset($_SESSION['new_api_key']); ?>
            <?php endif; ?>
        });
    </script>
</body>

</html>