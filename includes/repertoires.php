<?php
$database = new Database();
$db = $database->getConnection();

if (!$db) {
    echo "<div class='bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4'>Erreur de connexion à la base de données</div>";
    return;
}

// Actions CRUD pour les répertoires
if (isset($_POST['action'])) {
    try {
        switch ($_POST['action']) {
            case 'add_repertoire':
                $query = "INSERT INTO repertoires (nom_repertoire) VALUES (?)";
                $stmt = $db->prepare($query);
                $stmt->execute([$_POST['nom_repertoire']]);
                echo "<div class='bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4'>Répertoire ajouté avec succès!</div>";
                break;
                
            case 'add_sous_repertoire':
                $query = "INSERT INTO sous_repertoires (nom_sous_repertoire, id_repertoire) VALUES (?, ?)";
                $stmt = $db->prepare($query);
                $stmt->execute([$_POST['nom_sous_repertoire'], $_POST['id_repertoire']]);
                echo "<div class='bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4'>Sous-répertoire ajouté avec succès!</div>";
                break;
                
            case 'delete_repertoire':
                if (isset($_POST['id_repertoire'])) {
                    // Vérifier s'il y a des sous-répertoires
                    $check_query = "SELECT COUNT(*) as count FROM sous_repertoires WHERE id_repertoire = ?";
                    $check_stmt = $db->prepare($check_query);
                    $check_stmt->execute([$_POST['id_repertoire']]);
                    $count = $check_stmt->fetch(PDO::FETCH_ASSOC)['count'];
                    
                    if ($count > 0) {
                        echo "<div class='bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded mb-4'>Impossible de supprimer ce répertoire car il contient des sous-répertoires.</div>";
                    } else {
                        $query = "DELETE FROM repertoires WHERE id_repertoire = ?";
                        $stmt = $db->prepare($query);
                        $stmt->execute([$_POST['id_repertoire']]);
                        echo "<div class='bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4'>Répertoire supprimé avec succès!</div>";
                    }
                }
                break;
                
            case 'delete_sous_repertoire':
                if (isset($_POST['id_sous_repertoire'])) {
                    // Vérifier s'il y a des ouvrages
                    $check_query = "SELECT COUNT(*) as count FROM ouvrages WHERE id_sous_repertoire = ?";
                    $check_stmt = $db->prepare($check_query);
                    $check_stmt->execute([$_POST['id_sous_repertoire']]);
                    $count = $check_stmt->fetch(PDO::FETCH_ASSOC)['count'];
                    
                    if ($count > 0) {
                        echo "<div class='bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded mb-4'>Impossible de supprimer ce sous-répertoire car il est utilisé par des ouvrages.</div>";
                    } else {
                        $query = "DELETE FROM sous_repertoires WHERE id_sous_repertoire = ?";
                        $stmt = $db->prepare($query);
                        $stmt->execute([$_POST['id_sous_repertoire']]);
                        echo "<div class='bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4'>Sous-répertoire supprimé avec succès!</div>";
                    }
                }
                break;
        }
    } catch(PDOException $e) {
        echo "<div class='bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4'>Erreur: " . $e->getMessage() . "</div>";
    }
}

// Récupérer les répertoires avec leurs sous-répertoires
try {
    // Récupérer tous les répertoires
    $query_repertoires = "SELECT * FROM repertoires ORDER BY nom_repertoire";
    $stmt_repertoires = $db->prepare($query_repertoires);
    $stmt_repertoires->execute();
    $repertoires = $stmt_repertoires->fetchAll(PDO::FETCH_ASSOC);
    
    // Récupérer tous les sous-répertoires avec le nom du répertoire parent
    $query_sous_repertoires = "SELECT sr.*, r.nom_repertoire 
                               FROM sous_repertoires sr 
                               JOIN repertoires r ON sr.id_repertoire = r.id_repertoire 
                               ORDER BY r.nom_repertoire, sr.nom_sous_repertoire";
    $stmt_sous_repertoires = $db->prepare($query_sous_repertoires);
    $stmt_sous_repertoires->execute();
    $sous_repertoires = $stmt_sous_repertoires->fetchAll(PDO::FETCH_ASSOC);
    
} catch(PDOException $e) {
    echo "<div class='bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4'>Erreur: " . $e->getMessage() . "</div>";
    $repertoires = [];
    $sous_repertoires = [];
}
?>

<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div class="flex items-center space-x-3">
            <i class='bx bx-folder text-3xl text-primary-600'></i>
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Gestion des Répertoires</h1>
                <p class="text-gray-600">Organisez vos ouvrages par catégories</p>
            </div>
        </div>
    </div>

    <!-- Section Répertoires -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-primary-500 to-primary-600">
            <div class="flex justify-between items-center">
                <h2 class="text-lg font-semibold text-white flex items-center space-x-2">
                    <i class='bx bx-folder'></i>
                    <span>Répertoires Principaux</span>
                </h2>
                <button onclick="openModal('addRepertoireModal')" 
                        class="bg-white text-primary-600 hover:bg-gray-100 px-4 py-2 rounded-lg font-medium flex items-center space-x-2 transition-colors duration-200">
                    <i class='bx bx-plus'></i>
                    <span>Ajouter</span>
                </button>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nom du répertoire</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Sous-répertoires</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php if (count($repertoires) > 0): ?>
                        <?php foreach ($repertoires as $repertoire): ?>
                        <?php
                        // Compter les sous-répertoires pour ce répertoire
                        $count_query = "SELECT COUNT(*) as count FROM sous_repertoires WHERE id_repertoire = ?";
                        $count_stmt = $db->prepare($count_query);
                        $count_stmt->execute([$repertoire['id_repertoire']]);
                        $sub_count = $count_stmt->fetch(PDO::FETCH_ASSOC)['count'];
                        ?>
                        <tr class="hover:bg-gray-50 transition-colors duration-150">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                #<?php echo $repertoire['id_repertoire']; ?>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center space-x-3">
                                    <i class='bx bx-folder text-blue-500 text-lg'></i>
                                    <span class="text-sm font-medium text-gray-900">
                                        <?php echo htmlspecialchars($repertoire['nom_repertoire']); ?>
                                    </span>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                    <i class='bx bx-subdirectory-right mr-1'></i>
                                    <?php echo $sub_count; ?> sous-répertoire(s)
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <div class="flex items-center space-x-2">
                                    <button class="text-yellow-600 hover:text-yellow-900 transition-colors p-1 rounded"
                                            onclick="editRepertoire(<?php echo $repertoire['id_repertoire']; ?>, '<?php echo htmlspecialchars($repertoire['nom_repertoire']); ?>')"
                                            title="Modifier">
                                        <i class='bx bx-edit text-lg'></i>
                                    </button>
                                    <form method="POST" class="inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce répertoire ?')">
                                        <input type="hidden" name="action" value="delete_repertoire">
                                        <input type="hidden" name="id_repertoire" value="<?php echo $repertoire['id_repertoire']; ?>">
                                        <button type="submit" class="text-red-600 hover:text-red-900 transition-colors p-1 rounded" title="Supprimer">
                                            <i class='bx bx-trash text-lg'></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="px-6 py-8 text-center">
                                <div class="flex flex-col items-center space-y-2 text-gray-500">
                                    <i class='bx bx-folder-open text-3xl'></i>
                                    <p>Aucun répertoire trouvé</p>
                                    <button onclick="openModal('addRepertoireModal')" 
                                            class="text-primary-600 hover:text-primary-700 text-sm font-medium">
                                        Créer le premier répertoire
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Section Sous-Répertoires -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-green-500 to-green-600">
            <div class="flex justify-between items-center">
                <h2 class="text-lg font-semibold text-white flex items-center space-x-2">
                    <i class='bx bx-subdirectory-right'></i>
                    <span>Sous-Répertoires</span>
                </h2>
                <button onclick="openModal('addSousRepertoireModal')" 
                        class="bg-white text-green-600 hover:bg-gray-100 px-4 py-2 rounded-lg font-medium flex items-center space-x-2 transition-colors duration-200">
                    <i class='bx bx-plus'></i>
                    <span>Ajouter</span>
                </button>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nom du sous-répertoire</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Répertoire parent</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ouvrages</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php if (count($sous_repertoires) > 0): ?>
                        <?php foreach ($sous_repertoires as $sous_repertoire): ?>
                        <?php
                        // Compter les ouvrages pour ce sous-répertoire
                        $count_query = "SELECT COUNT(*) as count FROM ouvrages WHERE id_sous_repertoire = ?";
                        $count_stmt = $db->prepare($count_query);
                        $count_stmt->execute([$sous_repertoire['id_sous_repertoire']]);
                        $ouvrages_count = $count_stmt->fetch(PDO::FETCH_ASSOC)['count'];
                        ?>
                        <tr class="hover:bg-gray-50 transition-colors duration-150">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                #<?php echo $sous_repertoire['id_sous_repertoire']; ?>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center space-x-3">
                                    <i class='bx bx-folder text-green-500 text-lg'></i>
                                    <span class="text-sm font-medium text-gray-900">
                                        <?php echo htmlspecialchars($sous_repertoire['nom_sous_repertoire']); ?>
                                    </span>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-primary-100 text-primary-800">
                                    <i class='bx bx-folder mr-1'></i>
                                    <?php echo htmlspecialchars($sous_repertoire['nom_repertoire']); ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                    <i class='bx bx-book mr-1'></i>
                                    <?php echo $ouvrages_count; ?> ouvrage(s)
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <div class="flex items-center space-x-2">
                                    <button class="text-yellow-600 hover:text-yellow-900 transition-colors p-1 rounded"
                                            onclick="editSousRepertoire(<?php echo $sous_repertoire['id_sous_repertoire']; ?>, '<?php echo htmlspecialchars($sous_repertoire['nom_sous_repertoire']); ?>', <?php echo $sous_repertoire['id_repertoire']; ?>)"
                                            title="Modifier">
                                        <i class='bx bx-edit text-lg'></i>
                                    </button>
                                    <form method="POST" class="inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce sous-répertoire ?')">
                                        <input type="hidden" name="action" value="delete_sous_repertoire">
                                        <input type="hidden" name="id_sous_repertoire" value="<?php echo $sous_repertoire['id_sous_repertoire']; ?>">
                                        <button type="submit" class="text-red-600 hover:text-red-900 transition-colors p-1 rounded" title="Supprimer">
                                            <i class='bx bx-trash text-lg'></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center">
                                <div class="flex flex-col items-center space-y-2 text-gray-500">
                                    <i class='bx bx-folder-plus text-3xl'></i>
                                    <p>Aucun sous-répertoire trouvé</p>
                                    <button onclick="openModal('addSousRepertoireModal')" 
                                            class="text-green-600 hover:text-green-700 text-sm font-medium">
                                        Créer le premier sous-répertoire
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Ajouter Répertoire -->
<div id="addRepertoireModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-1/2 lg:w-1/3 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-medium text-gray-900 flex items-center space-x-2">
                    <i class='bx bx-folder-plus text-primary-600'></i>
                    <span>Nouveau Répertoire</span>
                </h3>
                <button onclick="closeModal('addRepertoireModal')" class="text-gray-400 hover:text-gray-600 transition-colors">
                    <i class='bx bx-x text-xl'></i>
                </button>
            </div>
            
            <form method="POST">
                <input type="hidden" name="action" value="add_repertoire">
                <div class="mb-4">
                    <label for="nom_repertoire" class="block text-sm font-medium text-gray-700 mb-2">
                        Nom du répertoire
                    </label>
                    <input type="text" id="nom_repertoire" name="nom_repertoire" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500"
                           placeholder="Ex: Sciences, Littérature, Histoire...">
                </div>
                
                <div class="flex justify-end space-x-3 mt-6">
                    <button type="button" onclick="closeModal('addRepertoireModal')" 
                            class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 transition duration-200">
                        Annuler
                    </button>
                    <button type="submit" 
                            class="px-4 py-2 bg-primary-500 text-white rounded-md hover:bg-primary-600 transition duration-200 flex items-center space-x-2">
                        <i class='bx bx-check'></i>
                        <span>Créer</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Ajouter Sous-Répertoire -->
<div id="addSousRepertoireModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-1/2 lg:w-1/3 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-medium text-gray-900 flex items-center space-x-2">
                    <i class='bx bx-folder-plus text-green-600'></i>
                    <span>Nouveau Sous-Répertoire</span>
                </h3>
                <button onclick="closeModal('addSousRepertoireModal')" class="text-gray-400 hover:text-gray-600 transition-colors">
                    <i class='bx bx-x text-xl'></i>
                </button>
            </div>
            
            <form method="POST">
                <input type="hidden" name="action" value="add_sous_repertoire">
                <div class="mb-4">
                    <label for="nom_sous_repertoire" class="block text-sm font-medium text-gray-700 mb-2">
                        Nom du sous-répertoire
                    </label>
                    <input type="text" id="nom_sous_repertoire" name="nom_sous_repertoire" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-green-500 focus:border-green-500"
                           placeholder="Ex: Physique, Roman, Antiquité...">
                </div>
                
                <div class="mb-4">
                    <label for="id_repertoire" class="block text-sm font-medium text-gray-700 mb-2">
                        Répertoire parent
                    </label>
                    <select id="id_repertoire" name="id_repertoire" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-green-500 focus:border-green-500">
                        <option value="">Sélectionner un répertoire</option>
                        <?php foreach ($repertoires as $repertoire): ?>
                            <option value="<?php echo $repertoire['id_repertoire']; ?>">
                                <?php echo htmlspecialchars($repertoire['nom_repertoire']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="flex justify-end space-x-3 mt-6">
                    <button type="button" onclick="closeModal('addSousRepertoireModal')" 
                            class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 transition duration-200">
                        Annuler
                    </button>
                    <button type="submit" 
                            class="px-4 py-2 bg-green-500 text-white rounded-md hover:bg-green-600 transition duration-200 flex items-center space-x-2">
                        <i class='bx bx-check'></i>
                        <span>Créer</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function openModal(modalId) {
    document.getElementById(modalId).classList.remove('hidden');
}

function closeModal(modalId) {
    document.getElementById(modalId).classList.add('hidden');
}

function editRepertoire(id, nom) {
    // Implémentez la fonction d'édition ici
    alert('Édition du répertoire: ' + nom + ' (ID: ' + id + ')');
}

function editSousRepertoire(id, nom, parentId) {
    // Implémentez la fonction d'édition ici
    alert('Édition du sous-répertoire: ' + nom + ' (ID: ' + id + ')');
}

// Fermer les modals en cliquant à l'extérieur
document.addEventListener('click', function(event) {
    const modals = document.querySelectorAll('[id$="Modal"]');
    modals.forEach(modal => {
        if (event.target === modal) {
            closeModal(modal.id);
        }
    });
});
</script>