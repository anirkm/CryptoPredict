<header
    class="fixed top-0 left-0 right-0 z-50 bg-[#050507]/90 backdrop-blur-xl border-b border-white/[0.03] transition-all duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <!-- Logo / Marque -->
            <a href="/" class="flex items-center space-x-2 group">
                <div
                    class="h-10 w-10 rounded-full bg-gradient-to-br from-[#6D28D9] to-[#8B5CF6] flex items-center justify-center shadow-lg shadow-[#6D28D9]/20 group-hover:shadow-[#6D28D9]/30 transition-all duration-300">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                    </svg>
                </div>
                <span class="hidden md:block text-white font-semibold text-xl tracking-tight">CryptoPredict</span>
            </a>

            <!-- Navigation principale - PC -->
            <nav class="hidden md:flex space-x-8">
                <?php if ($user): ?>
                    <?php if ($user['is_admin']): ?>
                        <a href="/admin/dashboard"
                            class="relative text-white/80 hover:text-white transition-colors duration-300 nav-item py-1 text-sm font-medium">
                            <span>Admin Dashboard</span>
                            <span
                                class="absolute left-0 right-0 bottom-0 h-[2px] bg-gradient-to-r from-[#6D28D9] to-[#8B5CF6] rounded-full scale-x-0 origin-left transition-transform duration-300"></span>
                        </a>
                        <a href="/admin/import"
                            class="relative text-white/80 hover:text-white transition-colors duration-300 nav-item py-1 text-sm font-medium">
                            <span>Import Data</span>
                            <span
                                class="absolute left-0 right-0 bottom-0 h-[2px] bg-gradient-to-r from-[#6D28D9] to-[#8B5CF6] rounded-full scale-x-0 origin-left transition-transform duration-300"></span>
                        </a>
                    <?php else: ?>
                        <a href="/users/dashboard"
                            class="relative text-white/80 hover:text-white transition-colors duration-300 nav-item py-1 text-sm font-medium">
                            <span>Dashboard</span>
                            <span
                                class="absolute left-0 right-0 bottom-0 h-[2px] bg-gradient-to-r from-[#6D28D9] to-[#8B5CF6] rounded-full scale-x-0 origin-left transition-transform duration-300"></span>
                        </a>
                        <a href="/users/trades"
                            class="relative text-white/60 hover:text-white transition-colors duration-300 nav-item py-1 text-sm font-medium">
                            <span>Trades</span>
                            <span
                                class="absolute left-0 right-0 bottom-0 h-[2px] bg-gradient-to-r from-[#6D28D9] to-[#8B5CF6] rounded-full scale-x-0 origin-left transition-transform duration-300"></span>
                        </a>
                        <a href="/users/crypto"
                            class="relative text-white/60 hover:text-white transition-colors duration-300 nav-item py-1 text-sm font-medium">
                            <span>Crypto And Predictions</span>
                            <span
                                class="absolute left-0 right-0 bottom-0 h-[2px] bg-gradient-to-r from-[#6D28D9] to-[#8B5CF6] rounded-full scale-x-0 origin-left transition-transform duration-300"></span>
                        </a>
                        <a href="/users/rankings"
                            class="relative text-white/60 hover:text-white transition-colors duration-300 nav-item py-1 text-sm font-medium">
                            <span>Ranking</span>
                            <span
                                class="absolute left-0 right-0 bottom-0 h-[2px] bg-gradient-to-r from-[#6D28D9] to-[#8B5CF6] rounded-full scale-x-0 origin-left transition-transform duration-300"></span>
                        </a>
                    <?php endif; ?>
                <?php else: ?>
                    <a href="/"
                        class="relative text-white/80 hover:text-white transition-colors duration-300 nav-item py-1 text-sm font-medium">
                        <span>Home</span>
                        <span
                            class="absolute left-0 right-0 bottom-0 h-[2px] bg-gradient-to-r from-[#6D28D9] to-[#8B5CF6] rounded-full scale-x-0 origin-left transition-transform duration-300"></span>
                    </a>
                    <a href="/login"
                        class="relative text-white/60 hover:text-white transition-colors duration-300 nav-item py-1 text-sm font-medium">
                        <span>Login</span>
                        <span
                            class="absolute left-0 right-0 bottom-0 h-[2px] bg-gradient-to-r from-[#6D28D9] to-[#8B5CF6] rounded-full scale-x-0 origin-left transition-transform duration-300"></span>
                    </a>
                    <a href="/register"
                        class="relative text-white/60 hover:text-white transition-colors duration-300 nav-item py-1 text-sm font-medium">
                        <span>Register</span>
                        <span
                            class="absolute left-0 right-0 bottom-0 h-[2px] bg-gradient-to-r from-[#6D28D9] to-[#8B5CF6] rounded-full scale-x-0 origin-left transition-transform duration-300"></span>
                    </a>
                <?php endif; ?>
            </nav>

            <!-- Actions & Menu utilisateur -->
            <div class="flex items-center space-x-5">
                <!-- Menu utilisateur ou Lien de connexion -->
                <?php if ($user): ?>
                    <div class="relative group">
                        <button class="flex items-center focus:outline-none">
                            <div
                                class="h-9 w-9 rounded-full bg-gradient-to-br from-[#6D28D9] to-[#8B5CF6] p-0.5 shadow-lg shadow-[#6D28D9]/20 group-hover:shadow-[#6D28D9]/30 transition-all duration-300">
                                <div
                                    class="h-full w-full rounded-full overflow-hidden bg-[#0D0D11] flex items-center justify-center">
                                    <span
                                        class="text-white font-medium text-sm"><?= strtoupper(substr($user['username'], 0, 1)) ?></span>
                                </div>
                            </div>
                        </button>
                        <!-- Menu déroulant -->

                        <?php if ($user['is_admin']): ?>
                            <div
                                class="absolute right-0 mt-2 w-56 rounded-xl bg-[#0D0D11]/95 backdrop-blur-xl border border-white/[0.03] shadow-xl shadow-black/50 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 transform origin-top-right scale-95 group-hover:scale-100 z-50">
                                <a href="/logout"
                                    class="flex items-center px-4 py-2.5 text-sm text-red-400/80 hover:bg-red-500/5 hover:text-red-400 transition-colors duration-200">
                                    <svg class="h-4 w-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                    </svg>
                                    Logout
                                </a>
                            </div>
                        <?php else: ?>
                            <div
                                class="absolute right-0 mt-2 w-56 rounded-xl bg-[#0D0D11]/95 backdrop-blur-xl border border-white/[0.03] shadow-xl shadow-black/50 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 transform origin-top-right scale-95 group-hover:scale-100 z-50">
                                <div class="px-4 py-3 border-b border-white/[0.03]">
                                    <p class="text-sm text-white font-medium"><?= htmlspecialchars($user['username']) ?></p>
                                    <p class="text-xs text-white/40 truncate"><?= $user['is_admin'] ? 'Admin' : 'User' ?></p>
                                </div>
                                <a href="/users/profile"
                                    class="flex items-center px-4 py-2.5 text-sm text-white/70 hover:bg-white/[0.03] hover:text-white transition-colors duration-200">
                                    <svg class="h-4 w-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                    Profile
                                </a>
                                <a href="/users/settings"
                                    class="flex items-center px-4 py-2.5 text-sm text-white/70 hover:bg-white/[0.03] hover:text-white transition-colors duration-200">
                                    <svg class="h-4 w-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065 2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    Settings
                                </a>
                                <div class="border-t border-white/[0.03]"></div>
                                <a href="/logout"
                                    class="flex items-center px-4 py-2.5 text-sm text-red-400/80 hover:bg-red-500/5 hover:text-red-400 transition-colors duration-200">
                                    <svg class="h-4 w-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                    </svg>
                                    Logout
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <a href="/login" class="text-white/80 hover:text-white transition-colors duration-300">Login</a>
                <?php endif; ?>

                <!-- Hamburger Mobile -->
                <div class="md:hidden">
                    <button id="mobile-menu-button"
                        class="p-1.5 rounded-full text-white/60 hover:text-white hover:bg-white/[0.03] transition-colors duration-300 focus:outline-none">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Menu Mobile -->
    <div id="mobile-menu"
        class="hidden md:hidden bg-[#0D0D11]/95 backdrop-blur-xl border-t border-white/[0.03] shadow-xl shadow-black/20">
        <nav class="px-4 py-3 space-y-1">
            <?php if ($user): ?>
                <?php if ($user['is_admin']): ?>
                    <a href="/admin/dashboard"
                        class="block px-3 py-2 text-white/80 hover:text-white hover:bg-white/[0.03] rounded-lg transition-colors duration-200 text-sm font-medium">Admin
                        Dashboard</a>
                    <a href="/admin/import"
                        class="block px-3 py-2 text-white/80 hover:text-white hover:bg-white/[0.03] rounded-lg transition-colors duration-200 text-sm font-medium">Import
                        Data</a>
                <?php else: ?>
                    <a href="/users/dashboard"
                        class="block px-3 py-2 text-white/80 hover:text-white hover:bg-white/[0.03] rounded-lg transition-colors duration-200 text-sm font-medium">Dashboard</a>
                    <a href="/users/trades"
                        class="block px-3 py-2 text-white/80 hover:text-white hover:bg-white/[0.03] rounded-lg transition-colors duration-200 text-sm font-medium">Trades</a>
                    <a href="/users/crypto"
                        class="block px-3 py-2 text-white/80 hover:text-white hover:bg-white/[0.03] rounded-lg transition-colors duration-200 text-sm font-medium">Crypto And Predictions</a>
                    <a href="/users/rankings"
                        class="block px-3 py-2 text-white/80 hover:text-white hover:bg-white/[0.03] rounded-lg transition-colors duration-200 text-sm font-medium">Ranking</a>
                <?php endif; ?>
            <?php else: ?>
                <!-- liens non connectés -->
                <a href="/"
                    class="block px-3 py-2 text-white/80 hover:text-white hover:bg-white/[0.03] rounded-lg transition-colors duration-200 text-sm font-medium">Home</a>
                <a href="/login"
                    class="block px-3 py-2 text-white/80 hover:text-white hover:bg-white/[0.03] rounded-lg transition-colors duration-200 text-sm font-medium">Login</a>
                <a href="/register"
                    class="block px-3 py-2 text-white/80 hover:text-white hover:bg-white/[0.03] rounded-lg transition-colors duration-200 text-sm font-medium">Register</a>
            <?php endif; ?>
        </nav>
        <?php if ($user): ?>
            <div class="border-t border-white/[0.03] px-4 py-3">
                <?php if ($user['is_admin']): ?>
                    <a href="/admin/dashboard"
                        class="block px-3 py-2 text-white/80 hover:text-white hover:bg-white/[0.03] rounded-lg transition-colors duration-200 text-sm font-medium">Admin
                        Dashboard</a>
                    <a href="/admin/import"
                        class="block px-3 py-2 text-white/80 hover:text-white hover:bg-white/[0.03] rounded-lg transition-colors duration-200 text-sm font-medium">Import
                        Data</a>
                <?php else: ?>
                    <a href="/users/profile"
                        class="flex items-center px-3 py-2 text-white/60 hover:text-white hover:bg-white/[0.03] rounded-lg transition-colors duration-200 text-sm">
                        <svg class="h-4 w-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        Profile
                    </a>
                    <a href="/users/settings"
                        class="flex items-center px-3 py-2 text-white/60 hover:text-white hover:bg-white/[0.03] rounded-lg transition-colors duration-200 text-sm">
                        <svg class="h-4 w-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065 2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        Settings
                    </a>
                    <a href="/logout"
                        class="flex items-center px-3 py-2 text-red-400/80 hover:text-red-400 hover:bg-red-500/5 rounded-lg transition-colors duration-200 text-sm">
                        <svg class="h-4 w-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                        Logout
                    </a>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="border-t border-white/[0.03] px-4 py-3">
                <a href="/login"
                    class="flex items-center px-3 py-2 text-white/60 hover:text-white hover:bg-white/[0.03] rounded-lg transition-colors duration-200 text-sm">Login</a>
                <a href="/register"
                    class="flex items-center px-3 py-2 text-white/60 hover:text-white hover:bg-white/[0.03] rounded-lg transition-colors duration-200 text-sm">Register</a>
            </div>
        <?php endif; ?>
    </div>
</header>

<!-- Espace pour le contenu -->
<div class="h-16"></div>

<!-- Script pour le menu mobile et les animations -->
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const mobileMenuButton = document.getElementById('mobile-menu-button');
        const mobileMenu = document.getElementById('mobile-menu');

        mobileMenuButton.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });

        // Animation pour les indicateurs de liens de navigation (Bureau)
        document.querySelectorAll('.nav-item').forEach(item => {
            item.addEventListener('mouseenter', () => {
                const indicator = item.querySelector('span:last-child');
                indicator.style.transform = 'scaleX(1)';
            });
            item.addEventListener('mouseleave', () => {
                const indicator = item.querySelector('span:last-child');
                indicator.style.transform = 'scaleX(0)';
            });
        });

        // Mise en évidence de la page active
        const currentPath = window.location.pathname;
        document.querySelectorAll('a[href]').forEach(link => {
            if (currentPath === link.getAttribute('href') || (link.getAttribute('href') !== '/' && currentPath.startsWith(link.getAttribute('href')))) {
                link.classList.add('text-white', 'font-medium');
                if (link.classList.contains('nav-item')) {
                    const indicator = link.querySelector('span:last-child');
                    if (indicator) {
                        indicator.style.transform = 'scaleX(1)';
                    }
                }
            }
        });

        // Effet de défilement de l'en-tête
        const header = document.querySelector('header');
        let lastScrollTop = 0;

        window.addEventListener('scroll', () => {
            const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
            if (scrollTop > 10) {
                header.classList.add('shadow-lg', 'shadow-black/20');
                header.style.backdropFilter = 'blur(16px)';
            } else {
                header.classList.remove('shadow-lg', 'shadow-black/20');
                header.style.backdropFilter = 'blur(12px)';
            }
            lastScrollTop = scrollTop;
        });
    });
</script>