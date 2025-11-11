<?php
// Démarrer la session

// Inclure la base de données
require_once 'config.php';

$database = new Database();
$db = $database->getConnection();

// GESTION DES ACTIONS
$action = $_POST['action'] ?? '';

if ($action === 'creer_emprunt') {
    header('Content-Type: application/json');
    creerEmprunt($db);
    exit;
}

if ($action === 'retour_emprunt') {
    header('Content-Type: application/json');
    retourEmprunt($db);
    exit;
}

if ($action === 'prolonger_emprunt') {
    header('Content-Type: application/json');
    prolongerEmprunt($db);
    exit;
}

// FONCTIONS
function creerEmprunt($db) {
    try {
        $id_agent = isset($_POST['id_agent']) ? (int)$_POST['id_agent'] : null;
        $id_ouvrage = isset($_POST['id_ouvrage']) ? (int)$_POST['id_ouvrage'] : null;

        if (!$id_agent || !$id_ouvrage) {
            throw new Exception('Données manquantes');
        }

        // Vérifier si le livre est disponible
        $query_check = "SELECT disponible FROM ouvrages WHERE id_ouvrage = ?";
        $stmt_check = $db->prepare($query_check);
        $stmt_check->execute([$id_ouvrage]);
        $livre = $stmt_check->fetch(PDO::FETCH_ASSOC);

        if (!$livre || $livre['disponible'] == 0) {
            throw new Exception('Livre non disponible');
        }

        // Calcul des dates
        $date_emprunt = date('Y-m-d');
        $date_retour_prevue = date('Y-m-d', strtotime('+14 days'));

        // Créer l'emprunt
        $query_insert = "INSERT INTO emprunts (id_agent, id_ouvrage, date_emprunt, date_retour_prevue, statut) 
                         VALUES (?, ?, ?, ?, 'en_cours')";
        $stmt_insert = $db->prepare($query_insert);
        $stmt_insert->execute([$id_agent, $id_ouvrage, $date_emprunt, $date_retour_prevue]);

        // Marquer le livre comme non disponible
        $query_update = "UPDATE ouvrages SET disponible = 0 WHERE id_ouvrage = ?";
        $stmt_update = $db->prepare($query_update);
        $stmt_update->execute([$id_ouvrage]);

        echo json_encode(['success' => true, 'message' => 'Emprunt créé avec succès']);

    } catch (Exception $e) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}

function retourEmprunt($db) {
    try {
        $id_emprunt = isset($_POST['id_emprunt']) ? (int)$_POST['id_emprunt'] : null;
        
        if (!$id_emprunt) {
            throw new Exception('ID emprunt manquant');
        }

        // Récupérer l'ID du livre
        $query_get_book = "SELECT id_ouvrage FROM emprunts WHERE id_emprunt = ?";
        $stmt_get = $db->prepare($query_get_book);
        $stmt_get->execute([$id_emprunt]);
        $emprunt = $stmt_get->fetch(PDO::FETCH_ASSOC);

        if (!$emprunt) {
            throw new Exception('Emprunt non trouvé');
        }

        // Marquer l'emprunt comme retourné
        $query_update = "UPDATE emprunts SET statut = 'retourne', date_retour_effective = CURDATE() WHERE id_emprunt = ?";
        $stmt_update = $db->prepare($query_update);
        $stmt_update->execute([$id_emprunt]);

        // Remettre le livre comme disponible
        $query_book = "UPDATE ouvrages SET disponible = 1 WHERE id_ouvrage = ?";
        $stmt_book = $db->prepare($query_book);
        $stmt_book->execute([$emprunt['id_ouvrage']]);

        echo json_encode(['success' => true, 'message' => 'Emprunt marqué comme retourné']);

    } catch (Exception $e) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}

function prolongerEmprunt($db) {
    try {
        $id_emprunt = isset($_POST['id_emprunt']) ? (int)$_POST['id_emprunt'] : null;
        
        if (!$id_emprunt) {
            throw new Exception('ID emprunt manquant');
        }

        // Prolonger de 7 jours supplémentaires
        $query = "UPDATE emprunts SET date_retour_prevue = DATE_ADD(date_retour_prevue, INTERVAL 7 DAY) WHERE id_emprunt = ?";
        $stmt = $db->prepare($query);
        $stmt->execute([$id_emprunt]);

        if ($stmt->rowCount() === 0) {
            throw new Exception('Emprunt non trouvé');
        }

        echo json_encode(['success' => true, 'message' => 'Emprunt prolongé de 7 jours']);

    } catch (Exception $e) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}

// RÉCUPÉRATION DES DONNÉES POUR L'AFFICHAGE
// Récupérer les emprunts avec informations détaillées
$query = "SELECT e.*, 
                 l.nom, l.post_nom, 
                 o.titre, o.auteur,
                 a.adresse_employeur,
                 DATEDIFF(e.date_retour_prevue, CURDATE()) as jours_restants
          FROM emprunts e 
          JOIN agents a ON e.id_agent = a.id_agent 
          JOIN lecteurs l ON a.id_lecteur = l.id_lecteur
          JOIN ouvrages o ON e.id_ouvrage = o.id_ouvrage
          WHERE e.statut = 'en_cours'
          ORDER BY e.date_emprunt DESC";
$stmt = $db->prepare($query);
$stmt->execute();
$emprunts = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Récupérer les statistiques
$query_stats = "SELECT 
                COUNT(*) as total_emprunts,
                COUNT(CASE WHEN statut = 'en_cours' THEN 1 END) as emprunts_en_cours,
                COUNT(CASE WHEN statut = 'retourne' THEN 1 END) as emprunts_retournes,
                COUNT(CASE WHEN statut = 'en_retard' THEN 1 END) as emprunts_en_retard
                FROM emprunts";
$stmt_stats = $db->prepare($query_stats);
$stmt_stats->execute();
$stats = $stmt_stats->fetch(PDO::FETCH_ASSOC);

// Récupérer les agents actifs
$query_agents = "SELECT a.id_agent, l.nom, l.post_nom, a.adresse_employeur,
                        COUNT(e.id_emprunt) as nb_emprunts
                 FROM agents a
                 JOIN lecteurs l ON a.id_lecteur = l.id_lecteur
                 LEFT JOIN emprunts e ON a.id_agent = e.id_agent AND e.statut = 'en_cours'
                 GROUP BY a.id_agent
                 ORDER BY nb_emprunts DESC";
$stmt_agents = $db->prepare($query_agents);
$stmt_agents->execute();
$agents = $stmt_agents->fetchAll(PDO::FETCH_ASSOC);

// Vérifier les notifications (emprunts en retard)
$query_notifications = "SELECT COUNT(*) as nb_retards 
                        FROM emprunts 
                        WHERE statut = 'en_retard' OR (date_retour_prevue < CURDATE() AND statut = 'en_cours')";
$stmt_notif = $db->prepare($query_notifications);
$stmt_notif->execute();
$notifications = $stmt_notif->fetch(PDO::FETCH_ASSOC);

// Récupérer les agents (qui sont des lecteurs) pour le formulaire
$query_agents_form = "SELECT a.id_agent, l.nom, l.post_nom, a.adresse_employeur, l.type_lecteur
                      FROM agents a
                      JOIN lecteurs l ON a.id_lecteur = l.id_lecteur
                      ORDER BY l.nom, l.post_nom";
$stmt_agents_form = $db->prepare($query_agents_form);
$stmt_agents_form->execute();
$agents_form = $stmt_agents_form->fetchAll(PDO::FETCH_ASSOC);

// Récupérer les livres disponibles pour le formulaire
$query_livres = "SELECT id_ouvrage, titre, auteur 
                 FROM ouvrages 
                 WHERE disponible = 1 
                 ORDER BY titre";
$stmt_livres = $db->prepare($query_livres);
$stmt_livres->execute();
$livres = $stmt_livres->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Emprunts</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Boxicons -->
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    
    <!-- DataTables CSS -->
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    
    <style>
        /* Styles personnalisés pour compléter Tailwind */
        .text-retard {
            color: #dc3545;
            font-weight: bold;
        }
        .text-alerte {
            color: #ffc107;
            font-weight: bold;
        }
        
        /* Styles pour DataTables avec Tailwind */
        .dataTables_wrapper .dataTables_length select {
            padding: 0.5rem;
            border-radius: 0.375rem;
            border: 1px solid #d1d5db;
        }
        
        .dataTables_wrapper .dataTables_filter input {
            padding: 0.5rem;
            border-radius: 0.375rem;
            border: 1px solid #d1d5db;
            margin-left: 0.5rem;
        }
        
        .dataTables_wrapper .dataTables_paginate .paginate_button {
            padding: 0.5rem 0.75rem;
            margin-left: 0.25rem;
            border-radius: 0.375rem;
            border: 1px solid #d1d5db;
        }
        
        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            background-color: #4e73df;
            color: white;
            border-color: #4e73df;
        }
        
        .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
            background-color: #e5e7eb;
            border-color: #d1d5db;
        }
        
        .dataTables_wrapper .dataTables_info {
            padding-top: 0.75rem;
        }
    </style>
</head>
<body class="bg-gray-50">
    <div class="container mx-auto px-4 py-6">
        <!-- En-tête avec titre et bouton -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6">
            <h1 class="text-2xl md:text-3xl font-bold text-gray-800 mb-4 md:mb-0">
                <i class='bx bx-book mr-2'></i> Gestion des Emprunts
            </h1>
            <button class="bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded-lg flex items-center" 
                    type="button" data-modal-toggle="nouvelEmpruntModal">
                <i class='bx bx-plus mr-2'></i> Nouvel Emprunt
            </button>
        </div>

        <!-- Cartes de statistiques -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
            <!-- Carte Total Emprunts -->
            <div class="bg-white rounded-lg shadow border-l-4 border-blue-500 p-4">
                <div class="flex items-center">
                    <div class="flex-1">
                        <div class="text-sm font-semibold text-blue-500 uppercase tracking-wide">
                            Total Emprunts
                        </div>
                        <div class="text-2xl font-bold text-gray-800"><?php echo $stats['total_emprunts']; ?></div>
                    </div>
                    <div class="ml-4">
                        <i class="bx bx-book-reader text-3xl text-gray-300"></i>
                    </div>
                </div>
            </div>

            <!-- Carte Emprunts en cours -->
            <div class="bg-white rounded-lg shadow border-l-4 border-green-500 p-4">
                <div class="flex items-center">
                    <div class="flex-1">
                        <div class="text-sm font-semibold text-green-500 uppercase tracking-wide">
                            Emprunts en cours
                        </div>
                        <div class="text-2xl font-bold text-gray-800"><?php echo $stats['emprunts_en_cours']; ?></div>
                    </div>
                    <div class="ml-4">
                        <i class="bx bx-time text-3xl text-gray-300"></i>
                    </div>
                </div>
            </div>

            <!-- Carte Retournés -->
            <div class="bg-white rounded-lg shadow border-l-4 border-cyan-500 p-4">
                <div class="flex items-center">
                    <div class="flex-1">
                        <div class="text-sm font-semibold text-cyan-500 uppercase tracking-wide">
                            Retournés
                        </div>
                        <div class="text-2xl font-bold text-gray-800"><?php echo $stats['emprunts_retournes']; ?></div>
                    </div>
                    <div class="ml-4">
                        <i class="bx bx-check-circle text-3xl text-gray-300"></i>
                    </div>
                </div>
            </div>

            <!-- Carte En retard -->
            <div class="bg-white rounded-lg shadow border-l-4 border-yellow-500 p-4">
                <div class="flex items-center">
                    <div class="flex-1">
                        <div class="text-sm font-semibold text-yellow-500 uppercase tracking-wide">
                            En retard
                        </div>
                        <div class="text-2xl font-bold text-gray-800"><?php echo $stats['emprunts_en_retard']; ?></div>
                    </div>
                    <div class="ml-4">
                        <i class="bx bx-error text-3xl text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Notifications -->
        <?php if ($notifications['nb_retards'] > 0): ?>
        <div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-4 mb-6 rounded flex items-center">
            <i class='bx bx-error mr-2'></i>
            <div>
                <strong>Attention!</strong> Il y a <?php echo $notifications['nb_retards']; ?> emprunt(s) en retard ou sur le point de l'être.
            </div>
            <button type="button" class="ml-auto text-yellow-700 hover:text-yellow-900">
                <i class='bx bx-x text-xl'></i>
            </button>
        </div>
        <?php endif; ?>

        <div class="flex flex-col lg:flex-row gap-6">
            <!-- Liste des emprunts en cours -->
            <div class="lg:w-2/3">
                <div class="bg-white rounded-lg shadow overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h6 class="text-lg font-bold text-gray-800">Emprunts en cours</h6>
                    </div>
                    <div class="p-4">
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200" id="empruntsTable">
                                <thead class="bg-gray-800 text-white">
                                    <tr>
                                        <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider">Livre</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider">Emprunteur</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider">Agent</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider">Date emprunt</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider">Retour prévu</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider">Jours restants</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <?php foreach ($emprunts as $emprunt): 
                                        $class_jours = '';
                                        $texte_jours = '';
                                        if ($emprunt['jours_restants'] < 0) {
                                            $class_jours = 'text-retard';
                                            $texte_jours = '<i class="bx bx-error"></i> ' . abs($emprunt['jours_restants']) . ' jour(s) de retard';
                                        } elseif ($emprunt['jours_restants'] <= 2) {
                                            $class_jours = 'text-alerte';
                                            $texte_jours = $emprunt['jours_restants'] . ' jour(s)';
                                        } else {
                                            $texte_jours = $emprunt['jours_restants'] . ' jour(s)';
                                        }
                                    ?>
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-4 py-3 whitespace-nowrap">
                                            <div class="font-medium text-gray-900"><?php echo htmlspecialchars($emprunt['titre']); ?></div>
                                            <div class="text-sm text-gray-500"><?php echo htmlspecialchars($emprunt['auteur']); ?></div>
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">
                                            <?php echo htmlspecialchars($emprunt['nom'] . ' ' . $emprunt['post_nom']); ?>
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">
                                            <?php echo htmlspecialchars($emprunt['adresse_employeur']); ?>
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">
                                            <?php echo date('d/m/Y', strtotime($emprunt['date_emprunt'])); ?>
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">
                                            <?php echo date('d/m/Y', strtotime($emprunt['date_retour_prevue'])); ?>
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap text-sm <?php echo $class_jours; ?>">
                                            <?php echo $texte_jours; ?>
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap text-sm">
                                            <div class="flex space-x-1">
                                                <button class="bg-green-100 hover:bg-green-200 text-green-800 py-1 px-2 rounded retour-emprunt" 
                                                        data-id="<?php echo $emprunt['id_emprunt']; ?>"
                                                        title="Marquer comme retourné">
                                                    <i class='bx bx-check'></i>
                                                </button>
                                                <button class="bg-blue-100 hover:bg-blue-200 text-blue-800 py-1 px-2 rounded prolonger-emprunt" 
                                                        data-id="<?php echo $emprunt['id_emprunt']; ?>"
                                                        title="Prolonger l'emprunt">
                                                    <i class='bx bx-calendar-plus'></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Colonne latérale avec statistiques -->
            <div class="lg:w-1/3 space-y-6">
                <!-- Agents les plus actifs -->
                <div class="bg-white rounded-lg shadow overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h6 class="text-lg font-bold text-gray-800">Agents les plus actifs</h6>
                    </div>
                    <div class="p-4">
                        <div class="space-y-3">
                            <?php foreach ($agents as $agent): ?>
                            <div class="flex justify-between items-center p-3 bg-gray-50 rounded-lg">
                                <div>
                                    <div class="font-medium text-gray-900"><?php echo htmlspecialchars($agent['nom'] . ' ' . $agent['post_nom']); ?></div>
                                    <div class="text-sm text-gray-500"><?php echo htmlspecialchars($agent['adresse_employeur']); ?></div>
                                </div>
                                <span class="bg-blue-100 text-blue-800 text-sm font-medium px-2.5 py-0.5 rounded-full">
                                    <?php echo $agent['nb_emprunts']; ?>
                                </span>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <!-- Livres les plus empruntés -->
                <div class="bg-white rounded-lg shadow overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h6 class="text-lg font-bold text-gray-800">Livres populaires</h6>
                    </div>
                    <div class="p-4">
                        <?php
                        $query_populaires = "SELECT o.titre, o.auteur, COUNT(e.id_emprunt) as nb_emprunts
                                             FROM ouvrages o
                                             JOIN emprunts e ON o.id_ouvrage = e.id_ouvrage
                                             GROUP BY o.id_ouvrage
                                             ORDER BY nb_emprunts DESC
                                             LIMIT 5";
                        $stmt_pop = $db->prepare($query_populaires);
                        $stmt_pop->execute();
                        $livres_populaires = $stmt_pop->fetchAll(PDO::FETCH_ASSOC);
                        ?>
                        
                        <div class="space-y-3">
                            <?php foreach ($livres_populaires as $livre): ?>
                            <div class="pb-3 border-b border-gray-200 last:border-b-0 last:pb-0">
                                <div class="font-medium text-gray-900"><?php echo htmlspecialchars($livre['titre']); ?></div>
                                <div class="flex justify-between items-center mt-1">
                                    <div class="text-sm text-gray-500"><?php echo htmlspecialchars($livre['auteur']); ?></div>
                                    <span class="bg-cyan-100 text-cyan-800 text-xs font-medium px-2 py-0.5 rounded">
                                        <?php echo $livre['nb_emprunts']; ?> emprunt(s)
                                    </span>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal pour nouvel emprunt -->
    <div id="nouvelEmpruntModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden">
        <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white">
            <div class="flex justify-between items-center pb-3 border-b">
                <h3 class="text-xl font-bold text-gray-800">Nouvel Emprunt</h3>
                <button type="button" class="text-gray-400 hover:text-gray-500 text-2xl" data-modal-close="nouvelEmpruntModal">
                    &times;
                </button>
            </div>
            
            <div class="mt-4">
                <form id="formNouvelEmprunt">
                    <div class="mb-4">
                        <label for="selectAgent" class="block text-sm font-medium text-gray-700 mb-1">Agent emprunteur *</label>
                        <select class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" 
                                id="selectAgent" name="id_agent" required>
                            <option value="">Sélectionner un agent</option>
                            <?php foreach ($agents_form as $agent): ?>
                            <option value="<?php echo $agent['id_agent']; ?>">
                                <?php echo htmlspecialchars($agent['nom'] . ' ' . $agent['post_nom'] . ' - ' . $agent['adresse_employeur'] . ' (' . $agent['type_lecteur'] . ')'); ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-4">
                        <label for="selectLivre" class="block text-sm font-medium text-gray-700 mb-1">Livre à emprunter *</label>
                        <select class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" 
                                id="selectLivre" name="id_ouvrage" required>
                            <option value="">Sélectionner un livre</option>
                            <?php foreach ($livres as $livre): ?>
                            <option value="<?php echo $livre['id_ouvrage']; ?>">
                                <?php echo htmlspecialchars($livre['titre'] . ' - ' . $livre['auteur']); ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="bg-blue-50 border-l-4 border-blue-500 p-4 mb-4">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <i class='bx bx-info-circle text-blue-500'></i>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm text-blue-700">
                                    La durée d'emprunt est de 14 jours. La date de retour sera calculée automatiquement.
                                </p>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            
            <div class="flex justify-end pt-4 border-t mt-4">
                <button type="button" class="bg-gray-300 hover:bg-gray-400 text-gray-800 py-2 px-4 rounded mr-2" 
                        data-modal-close="nouvelEmpruntModal">
                    Annuler
                </button>
                <button type="button" class="bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded" 
                        id="btnConfirmerEmprunt">
                    Confirmer l'emprunt
                </button>
            </div>
        </div>
    </div>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <!-- DataTables -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

    <script>
    // Gestion des modals avec Tailwind
    document.addEventListener('DOMContentLoaded', function() {
        // Ouvrir modal
        document.querySelector('[data-modal-toggle="nouvelEmpruntModal"]').addEventListener('click', function() {
            document.getElementById('nouvelEmpruntModal').classList.remove('hidden');
        });
        
        // Fermer modal avec le bouton
        document.querySelector('[data-modal-close="nouvelEmpruntModal"]').addEventListener('click', function() {
            document.getElementById('nouvelEmpruntModal').classList.add('hidden');
        });
        
        // Fermer modal en cliquant en dehors
        document.getElementById('nouvelEmpruntModal').addEventListener('click', function(e) {
            if (e.target === this) {
                this.classList.add('hidden');
            }
        });
    });

    $(document).ready(function() {
        console.log('Document ready - initialisation des emprunts');
        
        // Initialiser DataTable
        $('#empruntsTable').DataTable({
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.10.25/i18n/French.json"
            },
            "order": [[3, "desc"]]
        });

        // Gérer le retour d'un emprunt
        $(document).on('click', '.retour-emprunt', function() {
            console.log('Clic sur retour emprunt');
            let idEmprunt = $(this).data('id');
            if (confirm('Êtes-vous sûr de vouloir marquer cet emprunt comme retourné ?')) {
                $.post('', {action: 'retour_emprunt', id_emprunt: idEmprunt}, function(response) {
                    console.log('Réponse retour:', response);
                    if (response.success) {
                        location.reload();
                    } else {
                        alert('Erreur: ' + response.message);
                    }
                }, 'json').fail(function(xhr, status, error) {
                    console.error('Erreur AJAX:', error);
                    alert('Erreur technique: ' + error);
                });
            }
        });

        // Gérer la prolongation d'emprunt
        $(document).on('click', '.prolonger-emprunt', function() {
            console.log('Clic sur prolonger emprunt');
            let idEmprunt = $(this).data('id');
            if (confirm('Prolonger cet emprunt de 7 jours supplémentaires ?')) {
                $.post('', {action: 'prolonger_emprunt', id_emprunt: idEmprunt}, function(response) {
                    console.log('Réponse prolongation:', response);
                    if (response.success) {
                        location.reload();
                    } else {
                        alert('Erreur: ' + response.message);
                    }
                }, 'json').fail(function(xhr, status, error) {
                    console.error('Erreur AJAX:', error);
                    alert('Erreur technique: ' + error);
                });
            }
        });

        // Confirmer nouvel emprunt
        $('#btnConfirmerEmprunt').click(function() {
            console.log('Clic sur confirmer emprunt');
            
            let formData = {
                action: 'creer_emprunt',
                id_agent: $('#selectAgent').val(),
                id_ouvrage: $('#selectLivre').val()
            };
            
            console.log('Données du formulaire:', formData);
            
            // Validation
            if (!formData.id_agent || !formData.id_ouvrage) {
                alert('Veuillez remplir tous les champs obligatoires.');
                return;
            }
            
            // AJAX pour créer l'emprunt
            $.post('', formData, function(response) {
                console.log('Réponse création emprunt:', response);
                if (response.success) {
                    // Fermer le modal
                    document.getElementById('nouvelEmpruntModal').classList.add('hidden');
                    
                    // Réinitialiser le formulaire
                    $('#formNouvelEmprunt')[0].reset();
                    
                    // Recharger la page
                    location.reload();
                } else {
                    alert('Erreur: ' + response.message);
                }
            }, 'json').fail(function(xhr, status, error) {
                console.error('Erreur AJAX création:', error);
                alert('Erreur technique lors de la création: ' + error);
            });
        });
    });
    </script>
</body>
</html>