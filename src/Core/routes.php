<?php
return [
    '/' => ['controller' => 'IndexController', 'action' => 'index'],
    '/login' => ['controller' => 'AuthController', 'action' => 'login'],
    '/do-login' => ['controller' => 'AuthController', 'action' => 'doLogin'],
    '/register' => ['controller' => 'AuthController', 'action' => 'register'],
    '/do-register' => ['controller' => 'AuthController', 'action' => 'doRegister'],
    '/logout' => ['controller' => 'AuthController', 'action' => 'logout'],

    '/forgot-password' => ['controller' => 'AuthController', 'action' => 'forgotPassword'],
    '/send-reset-link' => ['controller' => 'AuthController', 'action' => 'sendResetLink'],
    '/reset-password/([^/]+)' => ['controller' => 'AuthController', 'action' => 'resetPassword'],
    '/do-reset-password/([^/]+)' => ['controller' => 'AuthController', 'action' => 'doResetPassword'],

    '/users' => ['controller' => 'UserController', 'action' => 'listUsers', 'middleware' => 'user'],
    '/users/dashboard' => ['controller' => 'UserController', 'action' => 'dashboardUser', 'middleware' => 'user'],
    '/users/settings' => ['controller' => 'UserController', 'action' => 'settingsUser', 'middleware' => 'user'],
    '/users/profile' => ['controller' => 'UserController', 'action' => 'profileUser', 'middleware' => 'user'],

    // Trades Routes
    '/users/trades' => ['controller' => 'UserTradesController', 'action' => 'listTrades', 'middleware' => 'user'],
    '/users/trades/add' => ['controller' => 'UserTradesController', 'action' => 'addTrade', 'middleware' => 'user'],
    '/users/trades/edit/(\d+)' => ['controller' => 'UserTradesController', 'action' => 'handleEditTrade', 'middleware' => 'user'],
    '/users/trades/delete/(\d+)' => ['controller' => 'UserTradesController', 'action' => 'deleteTrade', 'middleware' => 'user'],


    // Routes pour la liste des cryptos
    '/users/crypto' => ['controller' => 'CryptoController', 'action' => 'listCrypto', 'middleware' => 'user'],
    '/users/crypto/detail' => ['controller' => 'CryptoController', 'action' => 'detailCrypto', 'middleware' => 'user'],

    // Routes pour les classements
    '/users/rankings' => ['controller' => 'RankingController', 'action' => 'listRankings', 'middleware' => 'user'],


    // Routes pour le user settings
    '/settings/profile/update' => ['controller' => 'UserController', 'action' => 'updateProfile', 'middleware' => 'user'],
    '/settings/avatar/update' => ['controller' => 'UserController', 'action' => 'updateAvatar', 'middleware' => 'user'],
    '/settings/password/update' => ['controller' => 'UserController', 'action' => 'updatePassword', 'middleware' => 'user'],
    '/settings/api-keys/create' => ['controller' => 'UserController', 'action' => 'createApiKey', 'middleware' => 'user'],
    '/settings/api-keys/toggle' => ['controller' => 'UserController', 'action' => 'toggleApiKey', 'middleware' => 'user'],
    '/settings/api-keys/delete' => ['controller' => 'UserController', 'action' => 'deleteApiKey', 'middleware' => 'user'],
    '/settings/notifications/update' => ['controller' => 'UserController', 'action' => 'updateNotifications', 'middleware' => 'user'],
    '/settings/display/update' => ['controller' => 'UserController', 'action' => 'updateDisplayPreferences', 'middleware' => 'user'],
    '/settings/account/delete' => ['controller' => 'UserController', 'action' => 'deleteAccount', 'middleware' => 'user'],
    '/settings/sessions/revoke' => ['controller' => 'UserController', 'action' => 'revokeSession', 'middleware' => 'user'],
    '/settings/sessions/revoke-all' => ['controller' => 'UserController', 'action' => 'revokeAllSessions', 'middleware' => 'user'],



    // Routes d'administration
    '/admin/dashboard' => ['controller' => 'AdminController', 'action' => 'dashboard', 'middleware' => 'admin'],
    '/admin/ban' => ['controller' => 'AdminController', 'action' => 'banUser', 'middleware' => 'admin'],
    '/admin/unban' => ['controller' => 'AdminController', 'action' => 'unbanUser', 'middleware' => 'admin'],
    '/admin/user/(\d+)' => ['controller' => 'AdminController', 'action' => 'viewUser', 'middleware' => 'admin'],
    '/admin/user/(\d+)/trades' => ['controller' => 'AdminController', 'action' => 'viewUserTrades', 'middleware' => 'admin'],

    // Routes d'importation
    '/admin/import' => ['controller' => 'ImportController', 'action' => 'showImportForm', 'middleware' => 'admin'],
    '/admin/import/process' => ['controller' => 'ImportController', 'action' => 'processImport', 'middleware' => 'admin'],
    '/admin/import/summary' => ['controller' => 'ImportController', 'action' => 'showImportSummary', 'middleware' => 'admin'],

    // Nouvelles routes pour la gestion des utilisateurs
    '/admin/toggle-admin' => ['controller' => 'AdminController', 'action' => 'toggleAdmin', 'middleware' => 'admin'],
    '/admin/reset-password' => ['controller' => 'AdminController', 'action' => 'resetPassword', 'middleware' => 'admin'],
    '/admin/reset-attempts' => ['controller' => 'AdminController', 'action' => 'resetAttempts', 'middleware' => 'admin'],

    // Routes pour la gestion des clés API
    '/admin/create-api-key' => ['controller' => 'AdminController', 'action' => 'createApiKey', 'middleware' => 'admin'],
    '/admin/deactivate-api-key' => ['controller' => 'AdminController', 'action' => 'deactivateApiKey', 'middleware' => 'admin'],
    '/admin/activate-api-key' => ['controller' => 'AdminController', 'action' => 'activateApiKey', 'middleware' => 'admin'],
    '/admin/delete-api-key' => ['controller' => 'AdminController', 'action' => 'deleteApiKey', 'middleware' => 'admin'],


    // Routes pour les pages d'informations
    '/privacy-policy' => ['controller' => 'IndexController', 'action' => 'privacyPolicy'],
    '/terms-of-condition' => ['controller' => 'IndexController', 'action' => 'tos'],

];

