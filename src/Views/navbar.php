<!-- Navbar Modernisée -->
<header
    class="fixed top-0 left-0 right-0 z-50 bg-black/70 backdrop-blur-md border-b border-white/10 transition-all duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <!-- Logo / Brand -->
            <a href="/admin/dashboard" class="flex items-center space-x-2 group">
                <div
                    class="h-10 w-10 rounded-full bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center shadow-md group-hover:shadow-lg transition-shadow duration-300">
                    <svg class="h-6 w-6 text-white" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 2L2 7L12 12L22 7L12 2Z" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M2 17L12 22L22 17" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" />
                        <path d="M2 12L12 17L22 12" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" />
                    </svg>
                </div>
                <span class="hidden md:block text-white font-semibold text-xl">CryptoAdmin</span>
            </a>

            <!-- Navigation principale - Desktop -->
            <nav class="hidden md:flex space-x-6">
                <a href="/users/dashboard"
                    class="relative text-gray-300 hover:text-white transition-colors duration-200 nav-item">
                    <span>Dashboard</span>
                    <span
                        class="absolute left-1/2 bottom-0 w-0 h-0.5 bg-blue-500 rounded transition-all duration-300 transform -translate-x-1/2"></span>
                </a>
                <a href="/users/trades"
                    class="relative text-gray-300 hover:text-white transition-colors duration-200 nav-item">
                    <span>Trades</span>
                    <span
                        class="absolute left-1/2 bottom-0 w-0 h-0.5 bg-blue-500 rounded transition-all duration-300 transform -translate-x-1/2"></span>
                </a>
                <a href="/users/cryptolist"
                    class="relative text-gray-300 hover:text-white transition-colors duration-200 nav-item">
                    <span>Crypto</span>
                    <span
                        class="absolute left-1/2 bottom-0 w-0 h-0.5 bg-blue-500 rounded transition-all duration-300 transform -translate-x-1/2"></span>
                </a>
                <a href="/users/classement"
                    class="relative text-gray-300 hover:text-white transition-colors duration-200 nav-item">
                    <span>classement</span>
                    <span
                        class="absolute left-1/2 bottom-0 w-0 h-0.5 bg-blue-500 rounded transition-all duration-300 transform -translate-x-1/2"></span>
                </a>
            </nav>

            <!-- Actions & Menu utilisateur -->
            <div class="flex items-center space-x-4">
                <!-- Bouton de recherche -->
                <button
                    class="p-2 rounded-full text-gray-400 hover:text-white hover:bg-white/10 transition-colors duration-200">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </button>

                <!-- Notifications -->
                <button
                    class="relative p-2 rounded-full text-gray-400 hover:text-white hover:bg-white/10 transition-colors duration-200">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                    </svg>
                    <span class="absolute top-1 right-1 h-2 w-2 bg-blue-500 rounded-full shadow-md"></span>
                </button>

                <!-- Menu utilisateur -->
                <div class="relative group">
                    <button class="flex items-center focus:outline-none">
                        <div
                            class="h-9 w-9 rounded-full bg-gradient-to-br from-blue-500 to-indigo-600 p-0.5 shadow-md group-hover:shadow-lg transition-shadow duration-300">
                            <div
                                class="h-full w-full rounded-full overflow-hidden bg-black/30 flex items-center justify-center">
                                <svg class="h-5 w-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                            </div>
                        </div>
                    </button>
                    <!-- Dropdown -->
                    <div
                        class="absolute right-0 mt-2 w-56 rounded-xl bg-black/90 backdrop-blur-md border border-white/10 opacity-0 group-hover:opacity-100 transition-opacity duration-200 pointer-events-none group-hover:pointer-events-auto">
                        <div class="px-4 py-3 border-b border-white/10">
                            <p class="text-sm text-white font-medium">Admin</p>
                            <p class="text-xs text-gray-400 truncate">admin@example.com</p>
                        </div>
                        <a href="/profile"
                            class="flex items-center px-4 py-2 text-sm text-gray-300 hover:bg-white/10 hover:text-white transition-colors duration-200">
                            <svg class="h-5 w-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                            Profil
                        </a>
                        <a href="/users/settings"
                            class="flex items-center px-4 py-2 text-sm text-gray-300 hover:bg-white/10 hover:text-white transition-colors duration-200">
                            <svg class="h-5 w-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c-.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            Paramètres
                        </a>
                        <div class="border-t border-white/10"></div>
                        <a href="/logout"
                            class="flex items-center px-4 py-2 text-sm text-red-400 hover:bg-red-500/10 hover:text-red-300 transition-colors duration-200">
                            <svg class="h-5 w-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                            Déconnexion
                        </a>
                    </div>
                </div>

                <!-- Hamburger mobile -->
                <div class="md:hidden">
                    <button id="mobile-menu-button"
                        class="p-2 rounded-full text-gray-400 hover:text-white hover:bg-white/10 transition-colors duration-200 focus:outline-none">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Menu Mobile -->
    <div id="mobile-menu" class="hidden md:hidden bg-black/90 backdrop-blur-md border-t border-white/10">
        <nav class="px-4 py-3 space-y-1">
            <a href="/admin/dashboard"
                class="block text-gray-300 hover:text-white hover:bg-white/10 rounded-lg transition-colors duration-200">Dashboard</a>
            <a href="/admin/users"
                class="block text-gray-300 hover:text-white hover:bg-white/10 rounded-lg transition-colors duration-200">Utilisateurs</a>
            <a href="/admin/trades"
                class="block text-gray-300 hover:text-white hover:bg-white/10 rounded-lg transition-colors duration-200">Trades</a>
            <a href="/admin/settings"
                class="block text-gray-300 hover:text-white hover:bg-white/10 rounded-lg transition-colors duration-200">Paramètres</a>
        </nav>
    </div>
</header>

<!-- Espace pour le contenu -->
<div class="h-16"></div>

<!-- Script pour le menu mobile -->
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const mobileMenuButton = document.getElementById('mobile-menu-button');
        const mobileMenu = document.getElementById('mobile-menu');

        mobileMenuButton.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });

        // Animation indicateur sur les liens de navigation (Desktop)
        document.querySelectorAll('.nav-item').forEach(item => {
            item.addEventListener('mouseenter', () => {
                const indicator = item.querySelector('span');
                indicator.style.width = '50%';
            });
            item.addEventListener('mouseleave', () => {
                const indicator = item.querySelector('span');
                indicator.style.width = '0';
            });
        });

        // Détection de la page active
        const currentPath = window.location.pathname;
        document.querySelectorAll('a[href]').forEach(link => {
            if (currentPath === link.getAttribute('href') ||
                (link.getAttribute('href') !== '/' && currentPath.startsWith(link.getAttribute('href')))) {
                link.classList.add('text-white', 'font-medium');
            }
        });
    });
</script>