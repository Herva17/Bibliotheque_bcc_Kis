<?php
// Vérifier si la connexion à la base de données est établie
$database = new Database();
$db = $database->getConnection();

// Si la connexion échoue, afficher un message et arrêter l'exécution
if (!$db) {
    echo "<div class='bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4'>Erreur de connexion à la base de données</div>";
    return;
}

try {
    // Statistiques principales
    $query_ouvrages = "SELECT COUNT(*) as total FROM ouvrages";
    $stmt_ouvrages = $db->prepare($query_ouvrages);
    $stmt_ouvrages->execute();
    $total_ouvrages = $stmt_ouvrages->fetch(PDO::FETCH_ASSOC)['total'];

    $query_lecteurs = "SELECT COUNT(*) as total FROM lecteurs";
    $stmt_lecteurs = $db->prepare($query_lecteurs);
    $stmt_lecteurs->execute();
    $total_lecteurs = $stmt_lecteurs->fetch(PDO::FETCH_ASSOC)['total'];

    $query_ouvrages_dispo = "SELECT COUNT(*) as total FROM ouvrages WHERE disponible = 1";
    $stmt_ouvrages_dispo = $db->prepare($query_ouvrages_dispo);
    $stmt_ouvrages_dispo->execute();
    $total_ouvrages_dispo = $stmt_ouvrages_dispo->fetch(PDO::FETCH_ASSOC)['total'];

    $query_etudiants = "SELECT COUNT(*) as total FROM etudiants";
    $stmt_etudiants = $db->prepare($query_etudiants);
    $stmt_etudiants->execute();
    $total_etudiants = $stmt_etudiants->fetch(PDO::FETCH_ASSOC)['total'];

    // Statistiques supplémentaires
    $query_emprunts_actifs = "SELECT COUNT(*) as total FROM emprunts WHERE statut = 'en_cours'";
    $stmt_emprunts_actifs = $db->prepare($query_emprunts_actifs);
    $stmt_emprunts_actifs->execute();
    $total_emprunts_actifs = $stmt_emprunts_actifs->fetch(PDO::FETCH_ASSOC)['total'];

    $query_emprunts_retard = "SELECT COUNT(*) as total FROM emprunts WHERE statut = 'en_retard'";
    $stmt_emprunts_retard = $db->prepare($query_emprunts_retard);
    $stmt_emprunts_retard->execute();
    $total_emprunts_retard = $stmt_emprunts_retard->fetch(PDO::FETCH_ASSOC)['total'];

    $query_agents = "SELECT COUNT(*) as total FROM agents";
    $stmt_agents = $db->prepare($query_agents);
    $stmt_agents->execute();
    $total_agents = $stmt_agents->fetch(PDO::FETCH_ASSOC)['total'];
} catch (PDOException $exception) {
    echo "<div class='bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4'>Erreur: " . $exception->getMessage() . "</div>";
    // Définir des valeurs par défaut en cas d'erreur
    $total_ouvrages = $total_lecteurs = $total_ouvrages_dispo = $total_etudiants = 0;
    $total_emprunts_actifs = $total_emprunts_retard = $total_agents = 0;
}
?>

<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div class="flex items-center space-x-3">
            <i class='bx bx-home text-3xl text-primary-600'></i>
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Tableau de bord</h1>
                <p class="text-gray-600">Aperçu général de votre bibliothèque</p>
            </div>
        </div>
        <div class="flex items-center space-x-3">
            <span class="text-sm text-gray-500"><?php echo date('d/m/Y'); ?></span>
        </div>
    </div>

    <!-- Cartes de statistiques principales -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Ouvrages totaux -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition-all duration-300 border-l-4 border-blue-500 transform hover:-translate-y-1">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 uppercase tracking-wide">Ouvrages totaux</p>
                    <p class="text-3xl font-bold text-gray-900 mt-1"><?php echo number_format($total_ouvrages); ?></p>
                    <p class="text-xs text-gray-500 mt-1">Dans la bibliothèque</p>
                </div>
                <div class="p-3 bg-blue-50 rounded-lg">
                    <i class='bx bx-book-bookmark text-2xl text-blue-500'></i>
                </div>
            </div>
        </div>

        <!-- Lecteurs inscrits -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition-all duration-300 border-l-4 border-green-500 transform hover:-translate-y-1">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 uppercase tracking-wide">Lecteurs inscrits</p>
                    <p class="text-3xl font-bold text-gray-900 mt-1"><?php echo number_format($total_lecteurs); ?></p>
                    <p class="text-xs text-gray-500 mt-1">Membres actifs</p>
                </div>
                <div class="p-3 bg-green-50 rounded-lg">
                    <i class='bx bx-user text-2xl text-green-500'></i>
                </div>
            </div>
        </div>

        <!-- Ouvrages disponibles -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition-all duration-300 border-l-4 border-emerald-500 transform hover:-translate-y-1">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 uppercase tracking-wide">Disponibles</p>
                    <p class="text-3xl font-bold text-gray-900 mt-1"><?php echo number_format($total_ouvrages_dispo); ?></p>
                    <p class="text-xs text-gray-500 mt-1">Prêts à être empruntés</p>
                </div>
                <div class="p-3 bg-emerald-50 rounded-lg">
                    <i class='bx bx-check-circle text-2xl text-emerald-500'></i>
                </div>
            </div>
        </div>

        <!-- Emprunts actifs -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition-all duration-300 border-l-4 border-purple-500 transform hover:-translate-y-1">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 uppercase tracking-wide">Emprunts actifs</p>
                    <p class="text-3xl font-bold text-gray-900 mt-1"><?php echo number_format($total_emprunts_actifs); ?></p>
                    <p class="text-xs text-gray-500 mt-1">En cours</p>
                </div>
                <div class="p-3 bg-purple-50 rounded-lg">
                    <i class='bx bx-transfer text-2xl text-purple-500'></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Cartes de statistiques secondaires -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Étudiants -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition-all duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Étudiants</p>
                    <p class="text-2xl font-bold text-gray-900 mt-1"><?php echo number_format($total_etudiants); ?></p>
                </div>
                <div class="p-2 bg-orange-50 rounded-lg">
                    <i class='bx bx-graduation text-xl text-orange-500'></i>
                </div>
            </div>
        </div>

        <!-- Agents -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition-all duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Agents</p>
                    <p class="text-2xl font-bold text-gray-900 mt-1"><?php echo number_format($total_agents); ?></p>
                </div>
                <div class="p-2 bg-indigo-50 rounded-lg">
                    <i class='bx bx-briefcase text-xl text-indigo-500'></i>
                </div>
            </div>
        </div>

        <!-- Retards -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition-all duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">En retard</p>
                    <p class="text-2xl font-bold text-gray-900 mt-1"><?php echo number_format($total_emprunts_retard); ?></p>
                </div>
                <div class="p-2 bg-red-50 rounded-lg">
                    <i class='bx bx-time text-xl text-red-500'></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Contenu principal -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Derniers ouvrages ajoutés -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                    <h2 class="text-lg font-semibold text-gray-800 flex items-center space-x-2">
                        <i class='bx bx-book-open text-primary-600'></i>
                        <span>Derniers ouvrages ajoutés</span>
                    </h2>
                    <a href="?page=ouvrages" class="text-primary-600 hover:text-primary-700 text-sm font-medium flex items-center space-x-1">
                        <span>Voir tout</span>
                        <i class='bx bx-chevron-right'></i>
                    </a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Titre</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Auteur</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Année</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Statut</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php
                            try {
                                $query = "SELECT * FROM ouvrages ORDER BY id_ouvrage DESC LIMIT 5";
                                $stmt = $db->prepare($query);
                                $stmt->execute();

                                if ($stmt->rowCount() > 0) {
                                    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                        $badgeClass = $row['disponible']
                                            ? 'bg-green-100 text-green-800'
                                            : 'bg-red-100 text-red-800';
                                        $badgeText = $row['disponible'] ? 'Disponible' : 'Emprunté';
                                        $badgeIcon = $row['disponible'] ? 'bx-check' : 'bx-x';

                                        echo "<tr class='hover:bg-gray-50 transition-colors duration-150'>
                                            <td class='px-6 py-4'>
                                                <div class='text-sm font-medium text-gray-900'>" . htmlspecialchars($row['titre']) . "</div>
                                            </td>
                                            <td class='px-6 py-4 whitespace-nowrap text-sm text-gray-500'>" . htmlspecialchars($row['auteur']) . "</td>
                                            <td class='px-6 py-4 whitespace-nowrap text-sm text-gray-500'>" . ($row['annee_publication'] ?: 'N/A') . "</td>
                                            <td class='px-6 py-4 whitespace-nowrap'>
                                                <span class='inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {$badgeClass}'>
                                                    <i class='bx {$badgeIcon} mr-1'></i>
                                                    {$badgeText}
                                                </span>
                                            </td>
                                            <td class='px-6 py-4 whitespace-nowrap text-sm font-medium'>
                                                <div class='flex space-x-2'>
                                                    <button class='text-blue-600 hover:text-blue-900 transition-colors' title='Voir détails'>
                                                        <i class='bx bx-show'></i>
                                                    </button>
                                                    <button class='text-green-600 hover:text-green-900 transition-colors' title='Modifier'>
                                                        <i class='bx bx-edit'></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>";
                                    }
                                } else {
                                    echo "<tr>
                                        <td colspan='5' class='px-6 py-8 text-center'>
                                            <div class='flex flex-col items-center space-y-2 text-gray-500'>
                                                <i class='bx bx-book-open text-3xl'></i>
                                                <p>Aucun ouvrage trouvé</p>
                                                <a href='?page=ouvrages' class='text-primary-600 hover:text-primary-700 text-sm font-medium'>
                                                    Ajouter le premier ouvrage
                                                </a>
                                            </div>
                                        </td>
                                    </tr>";
                                }
                            } catch (PDOException $exception) {
                                echo "<tr>
                                    <td colspan='5' class='px-6 py-4 text-center text-sm text-red-600'>
                                        <i class='bx bx-error mr-1'></i>
                                        Erreur: " . $exception->getMessage() . "
                                    </td>
                                </tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Répartition et actions -->
        <div class="space-y-6">
            <!-- Répartition des lecteurs -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-800 flex items-center space-x-2">
                        <i class='bx bx-pie-chart-alt-2 text-primary-600'></i>
                        <span>Répartition des lecteurs</span>
                    </h2>
                </div>
                <div class="p-6 space-y-4">
                    <?php
                    try {
                        $query_types = "SELECT type_lecteur, COUNT(*) as count FROM lecteurs GROUP BY type_lecteur";
                        $stmt_types = $db->prepare($query_types);
                        $stmt_types->execute();

                        if ($stmt_types->rowCount() > 0) {
                            while ($type = $stmt_types->fetch(PDO::FETCH_ASSOC)) {
                                $percentage = ($total_lecteurs > 0) ? round(($type['count'] / $total_lecteurs) * 100, 1) : 0;

                                // Couleurs différentes pour chaque type
                                $colorClasses = [
                                    'Étudiant' => 'bg-blue-500',
                                    'Professeur' => 'bg-purple-500',
                                    'Agent' => 'bg-green-500',
                                    'Administrateur' => 'bg-red-500',
                                    'Visiteur' => 'bg-yellow-500'
                                ];

                                $colorClass = $colorClasses[$type['type_lecteur']] ?? 'bg-gray-500';

                                echo "
                                <div class='space-y-2'>
                                    <div class='flex justify-between items-center'>
                                        <span class='text-sm font-medium text-gray-700'>" . htmlspecialchars($type['type_lecteur']) . "</span>
                                        <span class='text-sm font-semibold text-gray-900'>{$type['count']} ({$percentage}%)</span>
                                    </div>
                                    <div class='w-full bg-gray-200 rounded-full h-2'>
                                        <div class='h-2 rounded-full {$colorClass} transition-all duration-500' 
                                             style='width: {$percentage}%'></div>
                                    </div>
                                </div>";
                            }
                        } else {
                            echo "<div class='text-center py-4 text-gray-500'>
                                <i class='bx bx-user-x text-2xl mb-2'></i>
                                <p>Aucun lecteur trouvé</p>
                            </div>";
                        }
                    } catch (PDOException $exception) {
                        echo "<div class='text-center py-4 text-red-600'>
                            <i class='bx bx-error text-2xl mb-2'></i>
                            <p>Erreur: " . $exception->getMessage() . "</p>
                        </div>";
                    }
                    ?>
                </div>
            </div>

            <!-- Actions rapides -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-800 flex items-center space-x-2">
                        <i class='bx bx-rocket text-primary-600'></i>
                        <span>Actions rapides</span>
                    </h2>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 gap-3">
                        <a href="?page=ouvrages&action=add" class="flex items-center space-x-3 p-4 bg-blue-50 hover:bg-blue-100 rounded-lg transition-all duration-200 border border-blue-200 hover:border-blue-300 group">
                            <div class="p-2 bg-blue-100 rounded-lg group-hover:bg-blue-200 transition-colors">
                                <i class='bx bx-book-add text-blue-600 text-xl'></i>
                            </div>
                            <div>
                                <span class="text-blue-700 font-medium block">Ajouter un ouvrage</span>
                                <span class="text-blue-600 text-sm">Nouveau livre</span>
                            </div>
                        </a>
                        <a href="?page=membres&action=add" class="flex items-center space-x-3 p-4 bg-green-50 hover:bg-green-100 rounded-lg transition-all duration-200 border border-green-200 hover:border-green-300 group">
                            <div class="p-2 bg-green-100 rounded-lg group-hover:bg-green-200 transition-colors">
                                <i class='bx bx-user-plus text-green-600 text-xl'></i>
                            </div>
                            <div>
                                <span class="text-green-700 font-medium block">Nouveau lecteur</span>
                                <span class="text-green-600 text-sm">Inscrire un membre</span>
                            </div>
                        </a>
                        <a href="?page=emprunts&action=add" class="flex items-center space-x-3 p-4 bg-purple-50 hover:bg-purple-100 rounded-lg transition-all duration-200 border border-purple-200 hover:border-purple-300 group">
                            <div class="p-2 bg-purple-100 rounded-lg group-hover:bg-purple-200 transition-colors">
                                <i class='bx bx-transfer-alt text-purple-600 text-xl'></i>
                            </div>
                            <div>
                                <span class="text-purple-700 font-medium block">Nouvel emprunt</span>
                                <span class="text-purple-600 text-sm">Prêter un livre</span>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Section basse -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Emprunts récents -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                <h2 class="text-lg font-semibold text-gray-800 flex items-center space-x-2">
                    <i class='bx bx-transfer text-primary-600'></i>
                    <span>Emprunts récents</span>
                </h2>
                <a href="?page=emprunts" class="text-primary-600 hover:text-primary-700 text-sm font-medium flex items-center space-x-1">
                    <span>Voir tout</span>
                    <i class='bx bx-chevron-right'></i>
                </a>
            </div>
            <div class="p-6">
                <?php
                try {
                    $query_emprunts = "SELECT e.*, 
                 l.nom, l.post_nom, 
                 o.titre, o.auteur,
                 a.adresse_employeur,
                 DATEDIFF(e.date_retour_prevue, CURDATE()) as jours_restants
          FROM emprunts e 
          JOIN agents a ON e.id_agent = a.id_agent 
          JOIN lecteurs l ON a.id_lecteur = l.id_lecteur
          JOIN ouvrages o ON e.id_ouvrage = o.id_ouvrage
          WHERE e.statut = 'en_cours'
          ORDER BY e.date_emprunt DESC LIMIT 5";
                    $stmt_emprunts = $db->prepare($query_emprunts);
                    $stmt_emprunts->execute();

                    if ($stmt_emprunts->rowCount() > 0) {
                        echo '<div class="space-y-4">';
                        while ($emprunt = $stmt_emprunts->fetch(PDO::FETCH_ASSOC)) {
                            $joursClass = $emprunt['jours_restants'] < 0 ? 'text-red-600 bg-red-50' : ($emprunt['jours_restants'] <= 2 ? 'text-orange-600 bg-orange-50' : 'text-green-600 bg-green-50');
                            $joursIcon = $emprunt['jours_restants'] < 0 ? 'bx-time' : ($emprunt['jours_restants'] <= 2 ? 'bx-alarm' : 'bx-calendar');

                            echo "
                            <div class='flex items-center space-x-4 p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors duration-200'>
                                <div class='flex-shrink-0 w-3 h-3 bg-primary-500 rounded-full'></div>
                                <div class='flex-1 min-w-0'>
                                    <p class='text-sm font-medium text-gray-900 truncate'>" . htmlspecialchars($emprunt['nom'] . ' ' . $emprunt['post_nom']) . "</p>
                                    <p class='text-sm text-gray-500 truncate'>" . htmlspecialchars($emprunt['titre']) . "</p>
                                    <p class='text-xs text-gray-400 mt-1'>" . date('d/m/Y', strtotime($emprunt['date_emprunt'])) . "</p>
                                </div>
                                <div class='flex-shrink-0'>
                                    <span class='inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {$joursClass}'>
                                        <i class='bx {$joursIcon} mr-1'></i>
                                        " . abs($emprunt['jours_restants']) . " j
                                    </span>
                                </div>
                            </div>";
                        }
                        echo '</div>';
                    } else {
                        echo '<div class="text-center py-8 text-gray-500">
                            <i class="bx bx-transfer text-3xl mb-2"></i>
                            <p>Aucun emprunt récent</p>
                        </div>';
                    }
                } catch (PDOException $exception) {
                    echo '<div class="text-center py-8 text-red-600">
                        <i class="bx bx-error text-3xl mb-2"></i>
                        <p>Erreur: ' . $exception->getMessage() . '</p>
                    </div>';
                }
                ?>
            </div>
        </div>

        <!-- Statistiques mensuelles -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-800 flex items-center space-x-2">
                    <i class='bx bx-stats text-primary-600'></i>
                    <span>Activité du mois</span>
                </h2>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-2 gap-4">
                    <div class="text-center p-4 bg-blue-50 rounded-lg">
                        <i class='bx bx-book-open text-blue-600 text-2xl mb-2'></i>
                        <p class="text-2xl font-bold text-gray-900">24</p>
                        <p class="text-sm text-gray-600">Nouveaux livres</p>
                    </div>
                    <div class="text-center p-4 bg-green-50 rounded-lg">
                        <i class='bx bx-user-plus text-green-600 text-2xl mb-2'></i>
                        <p class="text-2xl font-bold text-gray-900">18</p>
                        <p class="text-sm text-gray-600">Nouveaux membres</p>
                    </div>
                    <div class="text-center p-4 bg-purple-50 rounded-lg">
                        <i class='bx bx-transfer text-purple-600 text-2xl mb-2'></i>
                        <p class="text-2xl font-bold text-gray-900">156</p>
                        <p class="text-sm text-gray-600">Emprunts</p>
                    </div>
                    <div class="text-center p-4 bg-orange-50 rounded-lg">
                        <i class='bx bx-check-circle text-orange-600 text-2xl mb-2'></i>
                        <p class="text-2xl font-bold text-gray-900">142</p>
                        <p class="text-sm text-gray-600">Retours</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>