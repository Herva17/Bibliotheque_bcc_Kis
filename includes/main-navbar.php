<?php
$current_page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BCC_kisangani</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Boxicons -->
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#eff6ff',
                            100: '#dbeafe',
                            500: '#3b82f6',
                            600: '#2563eb',
                            700: '#1d4ed8',
                        },
                        gradient: {
                            start: '#667eea',
                            end: '#764ba2'
                        }
                    },
                    backgroundImage: {
                        'gradient-nav': 'linear-gradient(135deg, #667eea 0%, #764ba2 100%)',
                    }
                }
            }
        }
    </script>
    
    <style>
        .nav-link-active {
            background-color: rgba(255, 255, 255, 0.25);
            font-weight: 600;
        }
        
        .dropdown-enter {
            transition: all 0.2s ease-out;
        }
        
        .dropdown-enter-from {
            opacity: 0;
            transform: translateY(-10px);
        }
        
        .dropdown-enter-to {
            opacity: 1;
            transform: translateY(0);
        }
        
        /* Style pour l'image de fond des livres */
        .book-background {
            background: 
                linear-gradient(135deg, rgba(248, 250, 252, 0.85) 0%, rgba(226, 232, 240, 0.90) 100%),
                url('https://images.unsplash.com/photo-1507842217343-583bb7270b66?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1890&q=80');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            background-repeat: no-repeat;
        }
        
        /* Alternative si Unsplash ne fonctionne pas */
        .book-background-alt {
            background: 
                linear-gradient(135deg, rgba(248, 250, 252, 0.85) 0%, rgba(226, 232, 240, 0.90) 100%),
                url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="1200" height="800" viewBox="0 0 1200 800"><defs><linearGradient id="bg" x1="0%" y1="0%" x2="100%" y2="100%"><stop offset="0%" style="stop-color:%23f8fafc;stop-opacity:1"/><stop offset="100%" style="stop-color:%23e2e8f0;stop-opacity:1"/></linearGradient></defs><rect width="1200" height="800" fill="url(%23bg)"/><g fill="%23cbd5e1" opacity="0.4"><rect x="100" y="100" width="300" height="400" rx="10"/><rect x="450" y="150" width="250" height="350" rx="8"/><rect x="750" y="120" width="280" height="380" rx="12"/><rect x="200" y="550" width="320" height="200" rx="15"/><rect x="600" y="580" width="350" height="170" rx="10"/></g><g fill="%2394a3b8" opacity="0.3"><rect x="120" y="120" width="260" height="360" rx="8"/><rect x="470" y="170" width="210" height="310" rx="6"/><rect x="770" y="140" width="240" height="340" rx="10"/><rect x="220" y="570" width="280" height="160" rx="12"/><rect x="620" y="600" width="310" height="130" rx="8"/></g><g fill="%23475569" opacity="0.2"><rect x="140" y="140" width="220" height="320" rx="6"/><rect x="490" y="190" width="170" height="270" rx="4"/><rect x="790" y="160" width="200" height="300" rx="8"/><rect x="240" y="590" width="240" height="120" rx="10"/><rect x="640" y="620" width="270" height="90" rx="6"/></g></svg>');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }
        
        /* Couche de superposition pour améliorer la lisibilité */
        .content-overlay {
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(8px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        
        /* Style pour les cartes avec transparence */
        .glass-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.4);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        }
        
        /* Amélioration de la navbar */
        .navbar-glass {
            background: rgba(102, 126, 234, 0.95);
            backdrop-filter: blur(15px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.25);
        }
        
        /* Animation subtile pour les cartes */
        .card-hover {
            transition: all 0.3s ease;
        }
        
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.15);
        }
    </style>
</head>
<body class="book-background min-h-screen">
    <!-- Navigation Bar -->
    <nav class="navbar-glass shadow-lg fixed w-full top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Brand Logo -->
                <div class="flex items-center">
                    <a href="?page=dashboard" class="flex items-center space-x-3 text-white hover:text-white/90 transition-colors">
                        <div class="flex items-center justify-center">
                            <i class='bx bx-book-bookmark text-2xl'></i>
                        </div>
                        <div class="flex flex-col">
                            <span class="text-xl font-bold">BCC_KISANGANI</span>
                            <span class="text-xs opacity-80">Gestion de Bibliothèque</span>
                        </div>
                    </a>
                </div>

                <!-- Desktop Navigation -->
                <div class="hidden md:flex items-center space-x-1">
                    <!-- Dashboard -->
                    <a href="?page=dashboard" 
                       class="<?php echo $current_page == 'dashboard' ? 'nav-link-active text-white' : 'text-white/90 hover:text-white'; ?> px-3 py-2 rounded-lg transition-all duration-200 flex items-center space-x-2">
                        <i class='bx bx-home text-lg'></i>
                        <span>Tableau de bord</span>
                    </a>

                    <!-- Ouvrages -->
                    <a href="?page=ouvrages" 
                       class="<?php echo $current_page == 'ouvrages' ? 'nav-link-active text-white' : 'text-white/90 hover:text-white'; ?> px-3 py-2 rounded-lg transition-all duration-200 flex items-center space-x-2">
                        <i class='bx bx-book-bookmark text-lg'></i>
                        <span>Ouvrages</span>
                    </a>

                    <!-- Lecteurs -->
                    <a href="?page=membres" 
                       class="<?php echo $current_page == 'membres' ? 'nav-link-active text-white' : 'text-white/90 hover:text-white'; ?> px-3 py-2 rounded-lg transition-all duration-200 flex items-center space-x-2">
                        <i class='bx bx-user text-lg'></i>
                        <span>Lecteurs</span>
                    </a>

                    <!-- Members Dropdown -->
                    <div class="relative group" x-data="{ open: false }">
                        <button @click="open = !open" 
                                class="<?php echo in_array($current_page, ['etudiants', 'agents']) ? 'nav-link-active text-white' : 'text-white/90 hover:text-white'; ?> px-3 py-2 rounded-lg transition-all duration-200 flex items-center space-x-2">
                            <i class='bx bx-group text-lg'></i>
                            <span>Membres</span>
                            <i class='bx bx-chevron-down text-sm transition-transform duration-200' :class="{'rotate-180': open}"></i>
                        </button>
                        
                        <!-- Dropdown Menu -->
                        <div x-show="open" 
                             @click.outside="open = false"
                             x-transition:enter="dropdown-enter"
                             x-transition:enter-start="dropdown-enter-from"
                             x-transition:enter-end="dropdown-enter-to"
                             class="absolute left-0 mt-2 w-48 bg-white rounded-lg shadow-xl py-1 z-50 border border-gray-200">
                            <a href="?page=etudiants" 
                               class="<?php echo $current_page == 'etudiants' ? 'bg-primary-50 text-primary-700' : 'text-gray-700 hover:bg-gray-100'; ?> block px-4 py-2 text-sm transition-colors flex items-center space-x-2">
                                <i class='bx bx-graduation'></i>
                                <span>Emprunts</span>
                            </a>
                            <a href="?page=agents" 
                               class="<?php echo $current_page == 'agents' ? 'bg-primary-50 text-primary-700' : 'text-gray-700 hover:bg-gray-100'; ?> block px-4 py-2 text-sm transition-colors flex items-center space-x-2">
                                <i class='bx bx-briefcase'></i>
                                <span>Agents</span>
                            </a>
                        </div>
                    </div>

                    <!-- Répertoires -->
                    <a href="?page=repertoires" 
                       class="<?php echo $current_page == 'repertoires' ? 'nav-link-active text-white' : 'text-white/90 hover:text-white'; ?> px-3 py-2 rounded-lg transition-all duration-200 flex items-center space-x-2">
                        <i class='bx bx-folder text-lg'></i>
                        <span>Répertoires</span>
                    </a>
                </div>

                <!-- User Menu -->
                <div class="flex items-center space-x-4">
                    <!-- User Dropdown -->
                    <div class="relative group" x-data="{ open: false }">
                        <button @click="open = !open" 
                                class="flex items-center space-x-3 text-white/90 hover:text-white transition-colors p-2 rounded-lg hover:bg-white/10">
                            <div class="flex items-center justify-center">
                                <i class='bx bx-user-circle text-2xl'></i>
                            </div>
                            <div class="flex flex-col text-left">
                                <span class="text-sm font-semibold">Administrateur</span>
                                <span class="text-xs opacity-80">Super Admin</span>
                            </div>
                            <i class='bx bx-chevron-down text-sm transition-transform duration-200' :class="{'rotate-180': open}"></i>
                        </button>
                        
                        <!-- User Dropdown Menu -->
                        <div x-show="open" 
                             @click.outside="open = false"
                             x-transition:enter="dropdown-enter"
                             x-transition:enter-start="dropdown-enter-from"
                             x-transition:enter-end="dropdown-enter-to"
                             class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-xl py-1 z-50 border border-gray-200">
                            <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition-colors flex items-center space-x-2">
                                <i class='bx bx-user'></i>
                                <span>Mon profil</span>
                            </a>
                            <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition-colors flex items-center space-x-2">
                                <i class='bx bx-cog'></i>
                                <span>Paramètres</span>
                            </a>
                            <div class="border-t border-gray-200 my-1"></div>
                            <a href="#" class="block px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition-colors flex items-center space-x-2">
                                <i class='bx bx-log-out'></i>
                                <span>Déconnexion</span>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Mobile menu button -->
                <div class="md:hidden">
                    <button type="button" 
                            class="text-white/90 hover:text-white p-2 rounded-lg hover:bg-white/10 transition-colors"
                            onclick="toggleMobileMenu()">
                        <i class='bx bx-menu text-2xl'></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobileMenu" class="md:hidden hidden navbar-glass border-t border-white/10">
            <div class="px-2 pt-2 pb-3 space-y-1">
                <a href="?page=dashboard" 
                   class="<?php echo $current_page == 'dashboard' ? 'nav-link-active text-white' : 'text-white/90 hover:text-white'; ?> block px-3 py-2 rounded-lg transition-colors flex items-center space-x-2">
                   <i class='bx bx-home text-lg w-6'></i>
                   <span>Tableau de bord</span>
                </a>
                <a href="?page=ouvrages" 
                   class="<?php echo $current_page == 'ouvrages' ? 'nav-link-active text-white' : 'text-white/90 hover:text-white'; ?> block px-3 py-2 rounded-lg transition-colors flex items-center space-x-2">
                   <i class='bx bx-book-bookmark text-lg w-6'></i>
                   <span>Ouvrages</span>
                </a>
                <a href="?page=membres" 
                   class="<?php echo $current_page == 'membres' ? 'nav-link-active text-white' : 'text-white/90 hover:text-white'; ?> block px-3 py-2 rounded-lg transition-colors flex items-center space-x-2">
                   <i class='bx bx-user text-lg w-6'></i>
                   <span>Lecteurs</span>
                </a>
                <div class="px-3 py-2 text-white/90">
                    <div class="flex items-center space-x-2 text-sm font-medium mb-2">
                        <i class='bx bx-group text-lg w-6'></i>
                        <span>Membres</span>
                    </div>
                    <div class="ml-6 space-y-1">
                        <a href="?page=etudiants" 
                           class="<?php echo $current_page == 'emprunts' ? 'nav-link-active text-white' : 'text-white/90 hover:text-white'; ?> block px-3 py-2 rounded-lg transition-colors flex items-center space-x-2 text-sm">
                           <i class='bx bx-graduation'></i>
                           <span>Emprunts</span>
                        </a>
                        <a href="?page=agents" 
                           class="<?php echo $current_page == 'agents' ? 'nav-link-active text-white' : 'text-white/90 hover:text-white'; ?> block px-3 py-2 rounded-lg transition-colors flex items-center space-x-2 text-sm">
                           <i class='bx bx-briefcase'></i>
                           <span>Agents</span>
                        </a>
                    </div>
                </div>
                <a href="?page=repertoires" 
                   class="<?php echo $current_page == 'repertoires' ? 'nav-link-active text-white' : 'text-white/90 hover:text-white'; ?> block px-3 py-2 rounded-lg transition-colors flex items-center space-x-2">
                   <i class='bx bx-folder text-lg w-6'></i>
                   <span>Répertoires</span>
                </a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="container mx-auto px-4 py-6 mt-20">
        <div class="content-overlay rounded-2xl p-6 glass-card">
            <div class="space-y-6">
                <!-- Welcome Section -->
                <div class="text-center">
                    <h1 class="text-5xl font-bold text-gray-800 mb-2">Bibliothèque</h1>
                    <!-- <p class="text-gray-600">Page actuelle : <strong class="text-primary-600 capitalize"><?php echo $current_page; ?></strong></p> -->
                </div>

                <!-- Navigation Test -->
                <div class="glass-card rounded-xl p-6 card-hover">
                    <h2 class="text-xl font-semibold text-gray-800 mb-4">Test de navigation</h2>
                    <p class="text-gray-600 mb-4">Cliquez sur les liens de la navbar pour voir la page active changer.</p>
                    <div class="flex flex-wrap gap-3">
                        <a href="?page=dashboard" class="bg-primary-500 hover:bg-primary-600 text-white px-4 py-2 rounded-lg transition-colors flex items-center space-x-2">
                            <i class='bx bx-home'></i>
                            <span>Dashboard</span>
                        </a>
                        <a href="?page=ouvrages" class="border border-primary-500 text-primary-500 hover:bg-primary-50 px-4 py-2 rounded-lg transition-colors flex items-center space-x-2">
                            <i class='bx bx-book-bookmark'></i>
                            <span>Ouvrages</span>
                        </a>
                        <a href="?page=membres" class="border border-primary-500 text-primary-500 hover:bg-primary-50 px-4 py-2 rounded-lg transition-colors flex items-center space-x-2">
                            <i class='bx bx-user'></i>
                            <span>Lecteurs</span>
                        </a>
                        <a href="?page=etudiants" class="border border-primary-500 text-primary-500 hover:bg-primary-50 px-4 py-2 rounded-lg transition-colors flex items-center space-x-2">
                            <i class='bx bx-graduation'></i>
                            <span>Emprunts</span>
                        </a>
                        <a href="?page=agents" class="border border-primary-500 text-primary-500 hover:bg-primary-50 px-4 py-2 rounded-lg transition-colors flex items-center space-x-2">
                            <i class='bx bx-briefcase'></i>
                            <span>Agents</span>
                        </a>
                    </div>
                </div>

                <!-- Additional Content Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <div class="glass-card rounded-xl p-6 card-hover">
                        <div class="flex items-center space-x-3 mb-4">
                            <div class="bg-blue-100 p-3 rounded-lg">
                                <i class='bx bx-book-open text-blue-600 text-xl'></i>
                            </div>
                            <h3 class="text-lg font-semibold text-gray-800">Gestion des Ouvrages</h3>
                        </div>
                        <p class="text-gray-600 text-sm">Gérez votre collection de livres, ajoutez de nouveaux ouvrages et organisez votre bibliothèque.</p>
                    </div>

                    <div class="glass-card rounded-xl p-6 card-hover">
                        <div class="flex items-center space-x-3 mb-4">
                            <div class="bg-green-100 p-3 rounded-lg">
                                <i class='bx bx-user-check text-green-600 text-xl'></i>
                            </div>
                            <h3 class="text-lg font-semibold text-gray-800">Gestion des Lecteurs</h3>
                        </div>
                        <p class="text-gray-600 text-sm">Inscrivez et gérez les lecteurs, suivez leurs emprunts et leurs retours.</p>
                    </div>

                    <div class="glass-card rounded-xl p-6 card-hover">
                        <div class="flex items-center space-x-3 mb-4">
                            <div class="bg-purple-100 p-3 rounded-lg">
                                <i class='bx bx-stats text-purple-600 text-xl'></i>
                            </div>
                            <h3 class="text-lg font-semibold text-gray-800">Statistiques</h3>
                        </div>
                        <p class="text-gray-600 text-sm">Consultez les statistiques d'emprunt et les tendances de votre bibliothèque.</p>
                    </div>
                </div>

                <!-- Quick Stats -->
                <div class="glass-card rounded-xl p-6 card-hover">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Statistiques Rapides</h3>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        <div class="text-center">
                            <div class="bg-white rounded-lg p-4 shadow-sm border border-gray-100">
                                <i class='bx bx-book text-blue-600 text-2xl mb-2'></i>
                                <div class="text-2xl font-bold text-gray-800">1,247</div>
                                <div class="text-sm text-gray-600">Ouvrages</div>
                            </div>
                        </div>
                        <div class="text-center">
                            <div class="bg-white rounded-lg p-4 shadow-sm border border-gray-100">
                                <i class='bx bx-user text-green-600 text-2xl mb-2'></i>
                                <div class="text-2xl font-bold text-gray-800">589</div>
                                <div class="text-sm text-gray-600">Lecteurs</div>
                            </div>
                        </div>
                        <div class="text-center">
                            <div class="bg-white rounded-lg p-4 shadow-sm border border-gray-100">
                                <i class='bx bx-calendar-check text-orange-600 text-2xl mb-2'></i>
                                <div class="text-2xl font-bold text-gray-800">342</div>
                                <div class="text-sm text-gray-600">Emprunts Actifs</div>
                            </div>
                        </div>
                        <div class="text-center">
                            <div class="bg-white rounded-lg p-4 shadow-sm border border-gray-100">
                                <i class='bx bx-time text-red-600 text-2xl mb-2'></i>
                                <div class="text-2xl font-bold text-gray-800">23</div>
                                <div class="text-sm text-gray-600">En Retard</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Alpine.js for interactivity -->
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    
    <script>
        function toggleMobileMenu() {
            const mobileMenu = document.getElementById('mobileMenu');
            mobileMenu.classList.toggle('hidden');
        }

        // Close mobile menu when clicking outside
        document.addEventListener('click', function(event) {
            const mobileMenu = document.getElementById('mobileMenu');
            const mobileButton = document.querySelector('.md\\:hidden button');
            
            if (mobileMenu && mobileButton) {
                if (!mobileMenu.contains(event.target) && !mobileButton.contains(event.target)) {
                    mobileMenu.classList.add('hidden');
                }
            }
        });

        // Fallback si l'image Unsplash ne charge pas
        document.addEventListener('DOMContentLoaded', function() {
            const body = document.body;
            const testImage = new Image();
            testImage.src = 'https://images.unsplash.com/photo-1507842217343-583bb7270b66?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1890&q=80';
            
            testImage.onerror = function() {
                body.classList.remove('book-background');
                body.classList.add('book-background-alt');
            };
        });
    </script>
</body>
</html>