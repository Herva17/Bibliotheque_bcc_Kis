<?php
$database = new Database();
$db = $database->getConnection();

if (!$db) {
    echo "<div class='bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4'>Erreur de connexion à la base de données</div>";
    return;
}

// Actions CRUD
if (isset($_POST['action']) && $_POST['action'] == 'add_ouvrage') {
    try {
        // Utilisation du nom de colonne sans accent
        $query = "INSERT INTO ouvrages (titre, auteur, annee_publication, editeur, id_sous_repertoire, disponible) 
                  VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $db->prepare($query);
        $stmt->execute([
            $_POST['titre'],
            $_POST['auteur'],
            $_POST['annee_publication'],
            $_POST['editeur'],
            $_POST['id_sous_repertoire'],
            $_POST['disponible'] ?? 1
        ]);
        echo "<div class='bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4'>Ouvrage ajouté avec succès!</div>";
    } catch(PDOException $e) {
        echo "<div class='bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4'>Erreur: " . $e->getMessage() . "</div>";
    }
}

// Récupérer les ouvrages avec les sous-répertoires
try {
    $query = "SELECT o.*, sr.nom_sous_repertoire 
              FROM ouvrages o 
              LEFT JOIN sous_repertoires sr ON o.id_sous_repertoire = sr.id_sous_repertoire 
              ORDER BY o.id_ouvrage DESC";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $ouvrages = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Récupérer les sous-répertoires pour le formulaire
    $query_sr = "SELECT * FROM sous_repertoires";
    $stmt_sr = $db->prepare($query_sr);
    $stmt_sr->execute();
    $sous_repertoires = $stmt_sr->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    echo "<div class='bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4'>Erreur: " . $e->getMessage() . "</div>";
    $ouvrages = [];
    $sous_repertoires = [];
}
?>

<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div class="flex items-center space-x-3">
            <i class='bx bx-book-bookmark text-3xl text-primary-600'></i>
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Gestion des Ouvrages</h1>
                <p class="text-gray-600">Gérez votre collection de livres et documents</p>
            </div>
        </div>
    </div>

    <!-- Barre d'outils -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <button onclick="openModal('addOuvrageModal')" 
                    class="bg-primary-500 hover:bg-primary-600 text-white px-6 py-3 rounded-lg font-medium flex items-center space-x-2 transition-colors duration-200 w-full md:w-auto justify-center">
                <i class='bx bx-plus'></i>
                <span>Ajouter un ouvrage</span>
            </button>
            
            <div class="flex gap-2 w-full md:w-96">
                <div class="flex-1 relative">
                    <input type="text" 
                           id="searchOuvrage"
                           placeholder="Rechercher un ouvrage..." 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-colors duration-200">
                    <i class='bx bx-search absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400'></i>
                </div>
                <button class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg transition-colors duration-200 flex items-center">
                    <i class='bx bx-filter text-lg'></i>
                </button>
            </div>
        </div>
    </div>
    
    <!-- Tableau des ouvrages -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-primary-500 to-primary-600">
            <h2 class="text-lg font-semibold text-white flex items-center space-x-2">
                <i class='bx bx-list-ul'></i>
                <span>Liste des Ouvrages</span>
            </h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full" id="ouvragesTable">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Titre</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Auteur</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Année</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Éditeur</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Catégorie</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Statut</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php if (count($ouvrages) > 0): ?>
                        <?php foreach ($ouvrages as $ouvrage): ?>
                        <tr class="hover:bg-gray-50 transition-colors duration-150">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                #<?php echo $ouvrage['id_ouvrage']; ?>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center space-x-3">
                                    <i class='bx bx-book text-blue-500 text-lg'></i>
                                    <div>
                                        <div class="text-sm font-medium text-gray-900 max-w-xs truncate">
                                            <?php echo htmlspecialchars($ouvrage['titre']); ?>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 max-w-xs truncate">
                                <?php echo htmlspecialchars($ouvrage['auteur']); ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                <?php echo $ouvrage['annee_publication'] ?? '<span class="text-gray-400">-</span>'; ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 max-w-xs truncate">
                                <?php echo htmlspecialchars($ouvrage['editeur']) ?: '<span class="text-gray-400">-</span>'; ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    <i class='bx bx-folder mr-1'></i>
                                    <?php echo $ouvrage['nom_sous_repertoire'] ?? 'Non classé'; ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <?php if ($ouvrage['disponible']): ?>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        <i class='bx bx-check-circle mr-1'></i>
                                        Disponible
                                    </span>
                                <?php else: ?>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                        <i class='bx bx-x-circle mr-1'></i>
                                        Indisponible
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <div class="flex items-center space-x-2">
                                    <button class="text-blue-600 hover:text-blue-900 transition-colors p-1 rounded"
                                            onclick="editOuvrage(<?php echo $ouvrage['id_ouvrage']; ?>)"
                                            title="Modifier">
                                        <i class='bx bx-edit text-lg'></i>
                                    </button>
                                    <button class="text-red-600 hover:text-red-900 transition-colors p-1 rounded"
                                            onclick="deleteOuvrage(<?php echo $ouvrage['id_ouvrage']; ?>, '<?php echo htmlspecialchars(addslashes($ouvrage['titre'])); ?>')"
                                            title="Supprimer">
                                        <i class='bx bx-trash text-lg'></i>
                                    </button>
                                    <button class="text-green-600 hover:text-green-900 transition-colors p-1 rounded"
                                            onclick="viewOuvrage(<?php echo $ouvrage['id_ouvrage']; ?>)"
                                            title="Voir détails">
                                        <i class='bx bx-show text-lg'></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center space-y-3 text-gray-500">
                                    <i class='bx bx-book-open text-4xl'></i>
                                    <div>
                                        <p class="text-lg font-medium">Aucun ouvrage trouvé</p>
                                        <p class="text-sm">Commencez par ajouter votre premier ouvrage</p>
                                    </div>
                                    <button onclick="openModal('addOuvrageModal')" 
                                            class="bg-primary-500 hover:bg-primary-600 text-white px-6 py-2 rounded-lg font-medium flex items-center space-x-2 transition-colors duration-200">
                                        <i class='bx bx-plus'></i>
                                        <span>Ajouter un ouvrage</span>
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

<!-- Modal Ajouter Ouvrage -->
<div id="addOuvrageModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 xl:w-1/3 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-medium text-gray-900 flex items-center space-x-2">
                    <i class='bx bx-book-plus text-primary-600'></i>
                    <span>Nouvel Ouvrage</span>
                </h3>
                <button onclick="closeModal('addOuvrageModal')" class="text-gray-400 hover:text-gray-600 transition-colors">
                    <i class='bx bx-x text-xl'></i>
                </button>
            </div>
            
            <form method="POST">
                <input type="hidden" name="action" value="add_ouvrage">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="md:col-span-2">
                        <label for="titre" class="block text-sm font-medium text-gray-700 mb-2">
                            Titre de l'ouvrage *
                        </label>
                        <input type="text" id="titre" name="titre" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500"
                               placeholder="Ex: Les Misérables">
                    </div>
                    
                    <div class="md:col-span-2">
                        <label for="auteur" class="block text-sm font-medium text-gray-700 mb-2">
                            Auteur *
                        </label>
                        <input type="text" id="auteur" name="auteur" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500"
                               placeholder="Ex: Victor Hugo">
                    </div>
                    
                    <div>
                        <label for="annee_publication" class="block text-sm font-medium text-gray-700 mb-2">
                            Année de publication
                        </label>
                        <input type="number" id="annee_publication" name="annee_publication"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500"
                               placeholder="Ex: 1862" min="1000" max="<?php echo date('Y'); ?>">
                    </div>
                    
                    <div>
                        <label for="editeur" class="block text-sm font-medium text-gray-700 mb-2">
                            Éditeur
                        </label>
                        <input type="text" id="editeur" name="editeur"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500"
                               placeholder="Ex: A. Lacroix, Verboeckhoven & Cie">
                    </div>
                    
                    <div>
                        <label for="id_sous_repertoire" class="block text-sm font-medium text-gray-700 mb-2">
                            Catégorie
                        </label>
                        <select id="id_sous_repertoire" name="id_sous_repertoire"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500">
                            <option value="">Sélectionner une catégorie</option>
                            <?php foreach ($sous_repertoires as $sr): ?>
                                <option value="<?php echo $sr['id_sous_repertoire']; ?>">
                                    <?php echo htmlspecialchars($sr['nom_sous_repertoire']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div>
                        <label for="disponible" class="block text-sm font-medium text-gray-700 mb-2">
                            Statut
                        </label>
                        <select id="disponible" name="disponible"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500">
                            <option value="1" selected>Disponible</option>
                            <option value="0">Indisponible</option>
                        </select>
                    </div>
                </div>
                
                <div class="flex justify-end space-x-3 mt-6">
                    <button type="button" onclick="closeModal('addOuvrageModal')" 
                            class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 transition duration-200">
                        Annuler
                    </button>
                    <button type="submit" 
                            class="px-4 py-2 bg-primary-500 text-white rounded-md hover:bg-primary-600 transition duration-200 flex items-center space-x-2">
                        <i class='bx bx-check'></i>
                        <span>Ajouter l'ouvrage</span>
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

function editOuvrage(id) {
    // Implémentez la fonction d'édition ici
    alert('Édition de l\'ouvrage ID: ' + id);
}

function deleteOuvrage(id, titre) {
    if (confirm(`Êtes-vous sûr de vouloir supprimer l'ouvrage "${titre}" ?`)) {
        // Implémentez la fonction de suppression ici
        alert('Suppression de l\'ouvrage: ' + titre + ' (ID: ' + id + ')');
    }
}

function viewOuvrage(id) {
    // Implémentez la fonction de visualisation ici
    alert('Détails de l\'ouvrage ID: ' + id);
}

// Recherche en temps réel
document.getElementById('searchOuvrage').addEventListener('input', function(e) {
    const searchTerm = e.target.value.toLowerCase();
    const rows = document.querySelectorAll('#ouvragesTable tbody tr');
    
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(searchTerm) ? '' : 'none';
    });
});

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