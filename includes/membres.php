<?php
$database = new Database();
$db = $database->getConnection();

if (!$db) {
    echo "<div class='bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4'>Erreur de connexion à la base de données</div>";
    return;
}

// Actions CRUD pour les lecteurs
if (isset($_POST['action'])) {
    try {
        $db->beginTransaction();
        
        switch ($_POST['action']) {
            case 'add_lecteur':
                // Vérifier les champs requis selon le type
                $errors = [];
                
                // Validation des champs de base
                if (empty($_POST['nom'])) $errors[] = "Le nom est requis";
                if (empty($_POST['post_nom'])) $errors[] = "Le post-nom est requis";
                if (empty($_POST['sexe'])) $errors[] = "Le sexe est requis";
                if (empty($_POST['type_lecteur'])) $errors[] = "Le type de lecteur est requis";
                
                // Validation des champs spécifiques
                switch ($_POST['type_lecteur']) {
                    case 'Agent':
                        // Pas de validation spéciale pour les agents
                        break;
                    case 'Etudiant':
                        if (empty($_POST['institution'])) $errors[] = "L'institution est requise pour un étudiant";
                        if (empty($_POST['faculte'])) $errors[] = "La faculté est requise pour un étudiant";
                        if (empty($_POST['auditoire'])) $errors[] = "L'auditoire est requis pour un étudiant";
                        break;
                    case 'Eleve':
                        if (empty($_POST['ecole'])) $errors[] = "L'école est requise pour un élève";
                        if (empty($_POST['classe'])) $errors[] = "La classe est requise pour un élève";
                        break;
                }
                
                if (!empty($errors)) {
                    throw new Exception(implode("<br>", $errors));
                }
                
                // Insertion dans la table lecteurs
                $query = "INSERT INTO lecteurs (nom, post_nom, sexe, adresse, telephone, type_lecteur) 
                          VALUES (?, ?, ?, ?, ?, ?)";
                $stmt = $db->prepare($query);
                $stmt->execute([
                    $_POST['nom'],
                    $_POST['post_nom'],
                    $_POST['sexe'],
                    $_POST['adresse'] ?? '',
                    $_POST['telephone'] ?? '',
                    $_POST['type_lecteur']
                ]);
                
                $id_lecteur = $db->lastInsertId();
                
                // Insertion dans la table spécifique selon le type
                switch ($_POST['type_lecteur']) {
                    case 'Agent':
                        $query = "INSERT INTO agents (id_lecteur, adresse_employeur) 
                                  VALUES (?, ?)";
                        $stmt = $db->prepare($query);
                        $stmt->execute([
                            $id_lecteur,
                            $_POST['adresse_employeur'] ?? ''
                        ]);
                        break;
                        
                    case 'Etudiant':
                        $query = "INSERT INTO etudiants (id_lecteur, institution, faculte, auditoire) 
                                  VALUES (?, ?, ?, ?)";
                        $stmt = $db->prepare($query);
                        $stmt->execute([
                            $id_lecteur,
                            $_POST['institution'],
                            $_POST['faculte'],
                            $_POST['auditoire']
                        ]);
                        break;
                        
                    case 'Eleve':
                        $query = "INSERT INTO eleves (id_lecteur, ecole, classe) 
                                  VALUES (?, ?, ?)";
                        $stmt = $db->prepare($query);
                        $stmt->execute([
                            $id_lecteur,
                            $_POST['ecole'],
                            $_POST['classe']
                        ]);
                        break;
                }
                
                $db->commit();
                echo "<div class='bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4'>Lecteur ajouté avec succès!</div>";
                break;
                
            case 'delete_lecteur':
                if (isset($_POST['id_lecteur'])) {
                    $query = "DELETE FROM lecteurs WHERE id_lecteur = ?";
                    $stmt = $db->prepare($query);
                    $stmt->execute([$_POST['id_lecteur']]);
                    echo "<div class='bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4'>Lecteur supprimé avec succès!</div>";
                }
                break;
        }
    } catch(PDOException $e) {
        $db->rollBack();
        echo "<div class='bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4'>Erreur SQL: " . $e->getMessage() . "</div>";
    } catch(Exception $e) {
        $db->rollBack();
        echo "<div class='bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4'>" . $e->getMessage() . "</div>";
    }
}

// Récupérer les lecteurs avec leurs informations spécifiques
try {
    $query = "SELECT 
                l.*, 
                a.adresse_employeur,
                e.institution, 
                e.faculte, 
                e.auditoire,
                el.ecole, 
                el.classe
              FROM lecteurs l
              LEFT JOIN agents a ON l.id_lecteur = a.id_lecteur
              LEFT JOIN etudiants e ON l.id_lecteur = e.id_lecteur
              LEFT JOIN eleves el ON l.id_lecteur = el.id_lecteur
              ORDER BY l.id_lecteur DESC";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $lecteurs = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    echo "<div class='bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4'>Erreur lors de la récupération des données: " . $e->getMessage() . "</div>";
    $lecteurs = [];
}
?>

<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div class="flex items-center space-x-3">
            <i class='bx bx-user text-3xl text-primary-600'></i>
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Gestion des Lecteurs</h1>
                <p class="text-gray-600">Gérez les fiches de vos lecteurs et membres</p>
            </div>
        </div>
    </div>

    <!-- Barre d'outils -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <button onclick="openModal('addLecteurModal')" 
                    class="bg-primary-500 hover:bg-primary-600 text-white px-6 py-3 rounded-lg font-medium flex items-center space-x-2 transition-colors duration-200 w-full md:w-auto justify-center">
                <i class='bx bx-plus'></i>
                <span>Nouvelle fiche de lecteur</span>
            </button>
            
            <div class="flex gap-2 w-full md:w-96">
                <div class="flex-1 relative">
                    <input type="text" 
                           id="searchLecteur"
                           placeholder="Rechercher un lecteur..." 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-colors duration-200">
                    <i class='bx bx-search absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400'></i>
                </div>
                <button class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg transition-colors duration-200 flex items-center">
                    <i class='bx bx-filter text-lg'></i>
                </button>
            </div>
        </div>
    </div>
    
    <!-- Tableau des lecteurs -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-primary-500 to-primary-600">
            <h2 class="text-lg font-semibold text-white flex items-center space-x-2">
                <i class='bx bx-list-ul'></i>
                <span>Liste des Lecteurs</span>
            </h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full" id="lecteursTable">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nom</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Post-nom</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Sexe</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Téléphone</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Informations spécifiques</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php if (count($lecteurs) > 0): ?>
                        <?php foreach ($lecteurs as $lecteur): ?>
                        <tr class="hover:bg-gray-50 transition-colors duration-150">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                #<?php echo $lecteur['id_lecteur']; ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                <?php echo htmlspecialchars($lecteur['nom']); ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                <?php echo htmlspecialchars($lecteur['post_nom']); ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <?php if ($lecteur['sexe'] == 'M'): ?>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                        <i class='bx bx-male mr-1'></i>
                                        Masculin
                                    </span>
                                <?php else: ?>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-pink-100 text-pink-800">
                                        <i class='bx bx-female mr-1'></i>
                                        Féminin
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                <?php echo htmlspecialchars($lecteur['telephone']) ?: '<span class="text-gray-400">-</span>'; ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <?php
                                $typeColors = [
                                    'Agent' => 'bg-purple-100 text-purple-800',
                                    'Etudiant' => 'bg-green-100 text-green-800',
                                    'Eleve' => 'bg-orange-100 text-orange-800'
                                ];
                                $colorClass = $typeColors[$lecteur['type_lecteur']] ?? 'bg-gray-100 text-gray-800';
                                ?>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?php echo $colorClass; ?>">
                                    <i class='bx bx-user-circle mr-1'></i>
                                    <?php echo $lecteur['type_lecteur']; ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-500">
                                <?php
                                switch ($lecteur['type_lecteur']) {
                                    case 'Agent':
                                        echo "<div class='space-y-1'>";
                                        echo "<div class='font-medium'>Adresse employeur:</div>";
                                        echo "<div>" . (htmlspecialchars($lecteur['adresse_employeur']) ?: '<span class="text-gray-400">Non renseignée</span>') . "</div>";
                                        echo "</div>";
                                        break;
                                    case 'Etudiant':
                                        echo "<div class='space-y-1'>";
                                        echo "<div><strong>Institution:</strong> " . htmlspecialchars($lecteur['institution'] ?? '') . "</div>";
                                        echo "<div><strong>Faculté:</strong> " . htmlspecialchars($lecteur['faculte'] ?? '') . "</div>";
                                        echo "<div><strong>Auditoire:</strong> " . htmlspecialchars($lecteur['auditoire'] ?? '') . "</div>";
                                        echo "</div>";
                                        break;
                                    case 'Eleve':
                                        echo "<div class='space-y-1'>";
                                        echo "<div><strong>École:</strong> " . htmlspecialchars($lecteur['ecole'] ?? '') . "</div>";
                                        echo "<div><strong>Classe:</strong> " . htmlspecialchars($lecteur['classe'] ?? '') . "</div>";
                                        echo "</div>";
                                        break;
                                    default:
                                        echo "<span class='text-gray-400'>Aucune information spécifique</span>";
                                        break;
                                }
                                ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <div class="flex items-center space-x-2">
                                    <button class="text-blue-600 hover:text-blue-900 transition-colors p-1 rounded"
                                            onclick="editLecteur(<?php echo $lecteur['id_lecteur']; ?>)"
                                            title="Modifier">
                                        <i class='bx bx-edit text-lg'></i>
                                    </button>
                                    <form method="POST" class="inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce lecteur ?')">
                                        <input type="hidden" name="action" value="delete_lecteur">
                                        <input type="hidden" name="id_lecteur" value="<?php echo $lecteur['id_lecteur']; ?>">
                                        <button type="submit" class="text-red-600 hover:text-red-900 transition-colors p-1 rounded" title="Supprimer">
                                            <i class='bx bx-trash text-lg'></i>
                                        </button>
                                    </form>
                                    <button class="text-green-600 hover:text-green-900 transition-colors p-1 rounded"
                                            onclick="viewLecteur(<?php echo $lecteur['id_lecteur']; ?>)"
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
                                    <i class='bx bx-user-x text-4xl'></i>
                                    <div>
                                        <p class="text-lg font-medium">Aucun lecteur trouvé</p>
                                        <p class="text-sm">Commencez par créer votre première fiche de lecteur</p>
                                    </div>
                                    <button onclick="openModal('addLecteurModal')" 
                                            class="bg-primary-500 hover:bg-primary-600 text-white px-6 py-2 rounded-lg font-medium flex items-center space-x-2 transition-colors duration-200">
                                        <i class='bx bx-plus'></i>
                                        <span>Créer un lecteur</span>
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

<!-- Modal d'ajout de lecteur -->
<div id="addLecteurModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-2/3 xl:w-1/2 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-medium text-gray-900 flex items-center space-x-2">
                    <i class='bx bx-user-plus text-primary-600'></i>
                    <span>Nouvelle fiche de lecteur</span>
                </h3>
                <button onclick="closeModal('addLecteurModal')" class="text-gray-400 hover:text-gray-600 transition-colors">
                    <i class='bx bx-x text-xl'></i>
                </button>
            </div>
            
            <form method="POST" id="lecteurForm">
                <input type="hidden" name="action" value="add_lecteur">
                
                <!-- Informations de base -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label for="nom" class="block text-sm font-medium text-gray-700 mb-2">
                            Nom *
                        </label>
                        <input type="text" id="nom" name="nom" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500"
                               placeholder="Ex: Jean">
                    </div>
                    
                    <div>
                        <label for="post_nom" class="block text-sm font-medium text-gray-700 mb-2">
                            Post-nom *
                        </label>
                        <input type="text" id="post_nom" name="post_nom" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500"
                               placeholder="Ex: Dupont">
                    </div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                    <div>
                        <label for="sexe" class="block text-sm font-medium text-gray-700 mb-2">
                            Sexe *
                        </label>
                        <select id="sexe" name="sexe" required
                                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500">
                            <option value="">Choisir...</option>
                            <option value="M">Masculin</option>
                            <option value="F">Féminin</option>
                        </select>
                    </div>
                    
                    <div>
                        <label for="telephone" class="block text-sm font-medium text-gray-700 mb-2">
                            Téléphone
                        </label>
                        <input type="text" id="telephone" name="telephone"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500"
                               placeholder="Ex: +243 XX XXX XXXX">
                    </div>
                    
                    <div>
                        <label for="type_lecteur" class="block text-sm font-medium text-gray-700 mb-2">
                            Type de lecteur *
                        </label>
                        <select id="type_lecteur" name="type_lecteur" required
                                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500">
                            <option value="">Choisir...</option>
                            <option value="Agent">Agent/Fonctionnaire</option>
                            <option value="Etudiant">Étudiant</option>
                            <option value="Eleve">Élève</option>
                        </select>
                    </div>
                </div>
                
                <div class="mb-4">
                    <label for="adresse" class="block text-sm font-medium text-gray-700 mb-2">
                        Adresse
                    </label>
                    <textarea id="adresse" name="adresse" rows="2"
                              class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500"
                              placeholder="Adresse complète du lecteur..."></textarea>
                </div>
                
                <!-- Champs spécifiques selon le type -->
                <div id="champs_specifiques" class="mb-4">
                    <!-- Les champs spécifiques apparaîtront ici dynamiquement -->
                </div>
                
                <div class="flex justify-end space-x-3 mt-6">
                    <button type="button" onclick="closeModal('addLecteurModal')" 
                            class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 transition duration-200">
                        Annuler
                    </button>
                    <button type="submit" 
                            class="px-4 py-2 bg-primary-500 text-white rounded-md hover:bg-primary-600 transition duration-200 flex items-center space-x-2">
                        <i class='bx bx-check'></i>
                        <span>Enregistrer</span>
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
    document.getElementById('lecteurForm').reset();
    document.getElementById('champs_specifiques').innerHTML = '';
}

function editLecteur(id) {
    // Implémentez la fonction d'édition ici
    alert('Édition du lecteur ID: ' + id);
}

function viewLecteur(id) {
    // Implémentez la fonction de visualisation ici
    alert('Détails du lecteur ID: ' + id);
}

// Gestion des champs spécifiques selon le type
document.getElementById('type_lecteur').addEventListener('change', function() {
    const type = this.value;
    const champsSpecifiques = document.getElementById('champs_specifiques');
    
    switch(type) {
        case 'Agent':
            champsSpecifiques.innerHTML = `
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                    <h4 class="text-sm font-medium text-blue-800 mb-3 flex items-center space-x-2">
                        <i class='bx bx-briefcase'></i>
                        <span>Informations Professionnelles</span>
                    </h4>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Adresse de l'employeur
                        </label>
                        <textarea name="adresse_employeur" rows="2"
                                  class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                                  placeholder="Adresse complète de l'employeur..."></textarea>
                    </div>
                </div>
            `;
            break;
            
        case 'Etudiant':
            champsSpecifiques.innerHTML = `
                <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                    <h4 class="text-sm font-medium text-green-800 mb-3 flex items-center space-x-2">
                        <i class='bx bx-graduation'></i>
                        <span>Informations Scolaires</span>
                    </h4>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Institution *
                            </label>
                            <input type="text" name="institution" required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-green-500 focus:border-green-500"
                                   placeholder="Université, Institut...">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Faculté *
                            </label>
                            <input type="text" name="faculte" required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-green-500 focus:border-green-500"
                                   placeholder="Faculté ou département">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Auditoire *
                            </label>
                            <input type="text" name="auditoire" required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-green-500 focus:border-green-500"
                                   placeholder="Année ou promotion">
                        </div>
                    </div>
                </div>
            `;
            break;
            
        case 'Eleve':
            champsSpecifiques.innerHTML = `
                <div class="bg-orange-50 border border-orange-200 rounded-lg p-4">
                    <h4 class="text-sm font-medium text-orange-800 mb-3 flex items-center space-x-2">
                        <i class='bx bx-book'></i>
                        <span>Informations Scolaires</span>
                    </h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                École *
                            </label>
                            <input type="text" name="ecole" required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-orange-500 focus:border-orange-500"
                                   placeholder="Nom de l'école">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Classe *
                            </label>
                            <input type="text" name="classe" required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-orange-500 focus:border-orange-500"
                                   placeholder="Niveau ou classe">
                        </div>
                    </div>
                </div>
            `;
            break;
            
        default:
            champsSpecifiques.innerHTML = '';
            break;
    }
});

// Recherche en temps réel
document.getElementById('searchLecteur').addEventListener('input', function(e) {
    const searchTerm = e.target.value.toLowerCase();
    const rows = document.querySelectorAll('#lecteursTable tbody tr');
    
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