<?php
session_start();
include 'includes/config.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BiblioManager</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Boxicons -->
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    
    <!-- DataTables CSS -->
    <link href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link href="css/main-style.css" rel="stylesheet">
    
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
                        success: {
                            50: '#f0fdf4',
                            100: '#dcfce7',
                            500: '#22c55e',
                            600: '#16a34a',
                        },
                        warning: {
                            50: '#fffbeb',
                            100: '#fef3c7',
                            500: '#f59e0b',
                            600: '#d97706',
                        },
                        danger: {
                            50: '#fef2f2',
                            100: '#fee2e2',
                            500: '#ef4444',
                            600: '#dc2626',
                        }
                    }
                }
            }
        }
    </script>
    <style>
         body {
            margin: 0;
            padding: 0;
            min-height: 100vh;
            background-image:url("pile-de-divers-livres-sur-une-table.jpg");
            background-size: cover, 300px 300px;
            background-position: center, center;
            background-attachment: fixed, fixed;
            background-repeat: no-repeat, repeat;
        }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">
    <!-- Inclure la navbar -->
    <?php include 'includes/main-navbar.php'; ?>
    
    <!-- Contenu principal -->
    <main class="container mx-auto px-4 py-6 mt-16">
        <?php 
        $page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';
        
        switch($page) {
            case 'dashboard':
                include 'includes/dashboard.php';
                break;
            case 'ouvrages':
                include 'includes/ouvrages.php';
                break;
            case 'membres':
                include 'includes/membres.php';
                break;
            case 'emprunts':
                include 'includes/emprunts.php';
                break;
            case 'etudiants':
                include 'includes/etudiants.php';
                break;
            case 'agents':
                include 'includes/agents.php';
                break;
            case 'repertoires':
                include 'includes/repertoires.php';
                break;
            default:
                include 'includes/dashboard.php';
        }
        ?>
    </main>
    
    <!-- Modals -->
    <?php include 'includes/modals.php'; ?>
    
    <!-- JavaScript -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
    <script src="js/navbar-script.js"></script>
    <script src="js/main-script.js"></script>
</body>
</html>