<?php
// Inclure la configuration pour avoir accès à la base de données
$database = new Database();
$db = $database->getConnection();

// Récupérer les données pour les modals
$sous_repertoires = [];
$repertoires = [];
$lecteurs_etudiants = [];
$lecteurs_agents = [];

try {
    // Sous-répertoires pour le modal ouvrage
    $query_sr = "SELECT * FROM sous_repertoires ORDER BY nom_sous_repertoire";
    $stmt_sr = $db->prepare($query_sr);
    $stmt_sr->execute();
    $sous_repertoires = $stmt_sr->fetchAll(PDO::FETCH_ASSOC);
    
    // Répertoires pour le modal sous-répertoire
    $query_r = "SELECT * FROM repertoires ORDER BY nom_repertoire";
    $stmt_r = $db->prepare($query_r);
    $stmt_r->execute();
    $repertoires = $stmt_r->fetchAll(PDO::FETCH_ASSOC);
    
    // Lecteurs de type étudiant pour le modal étudiant
    $query_lecteurs_etudiants = "SELECT * FROM lecteurs WHERE type_lecteur = 'Etudiant' AND id_lecteur NOT IN (SELECT id_lecteur FROM etudiants)";
    $stmt_lecteurs_etudiants = $db->prepare($query_lecteurs_etudiants);
    $stmt_lecteurs_etudiants->execute();
    $lecteurs_etudiants = $stmt_lecteurs_etudiants->fetchAll(PDO::FETCH_ASSOC);
    
    // Lecteurs de type agent pour le modal agent
    $query_lecteurs_agents = "SELECT * FROM lecteurs WHERE type_lecteur = 'Agent' AND id_lecteur NOT IN (SELECT id_lecteur FROM agents)";
    $stmt_lecteurs_agents = $db->prepare($query_lecteurs_agents);
    $stmt_lecteurs_agents->execute();
    $lecteurs_agents = $stmt_lecteurs_agents->fetchAll(PDO::FETCH_ASSOC);
    
} catch(PDOException $e) {
    // Les tableaux restent vides en cas d'erreur
}
?>

<!-- Modal Ajouter Ouvrage -->
<div id="addOuvrageModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 xl:w-1/3 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-medium text-gray-900 flex items-center space-x-2">
                    <i class='bx bx-book-plus text-primary-600'></i>
                    <span>Ajouter un ouvrage</span>
                </h3>
                <button onclick="closeModal('addOuvrageModal')" class="text-gray-400 hover:text-gray-600 transition-colors">
                    <i class='bx bx-x text-xl'></i>
                </button>
            </div>
            
            <form action="?page=ouvrages" method="POST" id="ouvrageForm">
                <input type="hidden" name="action" value="add_ouvrage">
                <div class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Titre <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="titre" required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Auteur <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="auteur" required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500">
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Année de publication
                            </label>
                            <input type="number" name="annee_publication" min="1900" max="2030" value="<?php echo date('Y'); ?>"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Éditeur
                            </label>
                            <input type="text" name="editeur"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500">
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Sous-répertoire
                            </label>
                            <select name="id_sous_repertoire"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500">
                                <option value="">Sélectionner...</option>
                                <?php foreach ($sous_repertoires as $sr): ?>
                                <option value="<?php echo $sr['id_sous_repertoire']; ?>">
                                    <?php echo htmlspecialchars($sr['nom_sous_repertoire']); ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Disponibilité
                            </label>
                            <select name="disponible"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500">
                                <option value="1">Disponible</option>
                                <option value="0">Indisponible</option>
                            </select>
                        </div>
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
                        <span>Ajouter</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Ajouter Lecteur -->
<div id="addLecteurModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 xl:w-1/3 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-medium text-gray-900 flex items-center space-x-2">
                    <i class='bx bx-user-plus text-primary-600'></i>
                    <span>Ajouter un lecteur</span>
                </h3>
                <button onclick="closeModal('addLecteurModal')" class="text-gray-400 hover:text-gray-600 transition-colors">
                    <i class='bx bx-x text-xl'></i>
                </button>
            </div>
            
            <form action="?page=membres" method="POST" id="lecteurForm">
                <input type="hidden" name="action" value="add_lecteur">
                <div class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Nom <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="nom" required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Post-nom <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="post_nom" required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500">
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Sexe <span class="text-red-500">*</span>
                            </label>
                            <select name="sexe" required
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500">
                                <option value="">Sélectionner...</option>
                                <option value="M">Masculin</option>
                                <option value="F">Féminin</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Type de lecteur <span class="text-red-500">*</span>
                            </label>
                            <select name="type_lecteur" required
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500">
                                <option value="">Sélectionner...</option>
                                <option value="Etudiant">Étudiant</option>
                                <option value="Agent">Agent</option>
                                <option value="Eleve">Élève</option>
                            </select>
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Adresse
                        </label>
                        <textarea name="adresse" rows="2"
                                  class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500"
                                  placeholder="Adresse complète..."></textarea>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Téléphone
                        </label>
                        <input type="text" name="telephone"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500"
                               placeholder="+243 XX XXX XXXX">
                    </div>
                </div>
                
                <div class="flex justify-end space-x-3 mt-6">
                    <button type="button" onclick="closeModal('addLecteurModal')" 
                            class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 transition duration-200">
                        Annuler
                    </button>
                    <button type="submit" 
                            class="px-4 py-2 bg-primary-500 text-white rounded-md hover:bg-primary-600 transition duration-200 flex items-center space-x-2">
                        <i class='bx bx-check'></i>
                        <span>Ajouter</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Ajouter Étudiant -->
<div id="addEtudiantModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 xl:w-1/3 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-medium text-gray-900 flex items-center space-x-2">
                    <i class='bx bx-graduation text-primary-600'></i>
                    <span>Ajouter un étudiant</span>
                </h3>
                <button onclick="closeModal('addEtudiantModal')" class="text-gray-400 hover:text-gray-600 transition-colors">
                    <i class='bx bx-x text-xl'></i>
                </button>
            </div>
            
            <form action="?page=etudiants" method="POST" id="etudiantForm">
                <input type="hidden" name="action" value="add_etudiant">
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Lecteur <span class="text-red-500">*</span>
                        </label>
                        <select name="id_lecteur" required
                                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500">
                            <option value="">Sélectionner un lecteur...</option>
                            <?php foreach ($lecteurs_etudiants as $lecteur): ?>
                            <option value="<?php echo $lecteur['id_lecteur']; ?>">
                                <?php echo htmlspecialchars($lecteur['nom'] . ' ' . $lecteur['post_nom']); ?>
                            </option>
                            <?php endforeach; ?>
                            <?php if (empty($lecteurs_etudiants)): ?>
                            <option value="" disabled>Aucun lecteur étudiant disponible</option>
                            <?php endif; ?>
                        </select>
                        <div class="text-xs text-gray-500 mt-1">
                            Seuls les lecteurs de type "Étudiant" non encore enregistrés comme étudiants sont affichés.
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Auditoire
                            </label>
                            <input type="text" name="auditoire"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500"
                                   placeholder="Ex: G1 Informatique">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Faculté
                            </label>
                            <input type="text" name="faculte"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500"
                                   placeholder="Ex: Sciences et Technologies">
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Institution
                        </label>
                        <input type="text" name="institution"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500"
                               placeholder="Ex: Université de Bukavu">
                    </div>
                </div>
                
                <div class="flex justify-end space-x-3 mt-6">
                    <button type="button" onclick="closeModal('addEtudiantModal')" 
                            class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 transition duration-200">
                        Annuler
                    </button>
                    <button type="submit" 
                            class="px-4 py-2 bg-primary-500 text-white rounded-md hover:bg-primary-600 transition duration-200 flex items-center space-x-2">
                        <i class='bx bx-check'></i>
                        <span>Ajouter</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Ajouter Agent -->
<div id="addAgentModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 xl:w-1/3 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-medium text-gray-900 flex items-center space-x-2">
                    <i class='bx bx-briefcase text-primary-600'></i>
                    <span>Ajouter un agent</span>
                </h3>
                <button onclick="closeModal('addAgentModal')" class="text-gray-400 hover:text-gray-600 transition-colors">
                    <i class='bx bx-x text-xl'></i>
                </button>
            </div>
            
            <form action="?page=agents" method="POST" id="agentForm">
                <input type="hidden" name="action" value="add_agent">
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Lecteur <span class="text-red-500">*</span>
                        </label>
                        <select name="id_lecteur" required
                                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500">
                            <option value="">Sélectionner un lecteur...</option>
                            <?php foreach ($lecteurs_agents as $lecteur): ?>
                            <option value="<?php echo $lecteur['id_lecteur']; ?>">
                                <?php echo htmlspecialchars($lecteur['nom'] . ' ' . $lecteur['post_nom']); ?>
                            </option>
                            <?php endforeach; ?>
                            <?php if (empty($lecteurs_agents)): ?>
                            <option value="" disabled>Aucun lecteur agent disponible</option>
                            <?php endif; ?>
                        </select>
                        <div class="text-xs text-gray-500 mt-1">
                            Seuls les lecteurs de type "Agent" non encore enregistrés comme agents sont affichés.
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Employeur
                        </label>
                        <input type="text" name="employeur"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500"
                               placeholder="Ex: État, Entreprise privée...">
                    </div>
                </div>
                
                <div class="flex justify-end space-x-3 mt-6">
                    <button type="button" onclick="closeModal('addAgentModal')" 
                            class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 transition duration-200">
                        Annuler
                    </button>
                    <button type="submit" 
                            class="px-4 py-2 bg-primary-500 text-white rounded-md hover:bg-primary-600 transition duration-200 flex items-center space-x-2">
                        <i class='bx bx-check'></i>
                        <span>Ajouter</span>
                    </button>
                </div>
            </form>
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
                    <span>Ajouter un répertoire</span>
                </h3>
                <button onclick="closeModal('addRepertoireModal')" class="text-gray-400 hover:text-gray-600 transition-colors">
                    <i class='bx bx-x text-xl'></i>
                </button>
            </div>
            
            <form action="?page=repertoires" method="POST" id="repertoireForm">
                <input type="hidden" name="action" value="add_repertoire">
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Nom du répertoire <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="nom_repertoire" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500"
                               placeholder="Ex: Littérature, Sciences, Histoire...">
                    </div>
                </div>
                
                <div class="flex justify-end space-x-3 mt-6">
                    <button type="button" onclick="closeModal('addRepertoireModal')" 
                            class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 transition duration-200">
                        Annuler
                    </button>
                    <button type="submit" 
                            class="px-4 py-2 bg-primary-500 text-white rounded-md hover:bg-primary-600 transition duration-200 flex items-center space-x-2">
                        <i class='bx bx-check'></i>
                        <span>Ajouter</span>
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
                    <i class='bx bx-folder-plus text-primary-600'></i>
                    <span>Ajouter un sous-répertoire</span>
                </h3>
                <button onclick="closeModal('addSousRepertoireModal')" class="text-gray-400 hover:text-gray-600 transition-colors">
                    <i class='bx bx-x text-xl'></i>
                </button>
            </div>
            
            <form action="?page=repertoires" method="POST" id="sousRepertoireForm">
                <input type="hidden" name="action" value="add_sous_repertoire">
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Nom du sous-répertoire <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="nom_sous_repertoire" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500"
                               placeholder="Ex: Roman, Poésie, Physique...">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Répertoire parent <span class="text-red-500">*</span>
                        </label>
                        <select name="id_repertoire" required
                                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500">
                            <option value="">Sélectionner un répertoire...</option>
                            <?php foreach ($repertoires as $repertoire): ?>
                            <option value="<?php echo $repertoire['id_repertoire']; ?>">
                                <?php echo htmlspecialchars($repertoire['nom_repertoire']); ?>
                            </option>
                            <?php endforeach; ?>
                            <?php if (empty($repertoires)): ?>
                            <option value="" disabled>Aucun répertoire disponible. Créez d'abord un répertoire.</option>
                            <?php endif; ?>
                        </select>
                    </div>
                </div>
                
                <div class="flex justify-end space-x-3 mt-6">
                    <button type="button" onclick="closeModal('addSousRepertoireModal')" 
                            class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 transition duration-200">
                        Annuler
                    </button>
                    <button type="submit" 
                            class="px-4 py-2 bg-primary-500 text-white rounded-md hover:bg-primary-600 transition duration-200 flex items-center space-x-2">
                        <i class='bx bx-check'></i>
                        <span>Ajouter</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Confirmation Suppression -->
<div id="confirmDeleteModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-1/2 lg:w-1/3 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-medium text-gray-900">Confirmation de suppression</h3>
                <button onclick="closeModal('confirmDeleteModal')" class="text-gray-400 hover:text-gray-600 transition-colors">
                    <i class='bx bx-x text-xl'></i>
                </button>
            </div>
            
            <div class="space-y-4">
                <p>Êtes-vous sûr de vouloir supprimer cet élément ? Cette action est irréversible.</p>
                <p class="text-red-600 font-medium">
                    <i class='bx bx-error mr-1'></i>
                    Attention : Cette action ne peut pas être annulée.
                </p>
            </div>
            
            <div class="flex justify-end space-x-3 mt-6">
                <button type="button" onclick="closeModal('confirmDeleteModal')" 
                        class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 transition duration-200">
                    Annuler
                </button>
                <button type="button" id="confirmDeleteBtn"
                        class="px-4 py-2 bg-red-500 text-white rounded-md hover:bg-red-600 transition duration-200 flex items-center space-x-2">
                    <i class='bx bx-trash'></i>
                    <span>Supprimer définitivement</span>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Information -->
<div id="infoModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-1/2 lg:w-1/3 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-medium text-gray-900">Information</h3>
                <button onclick="closeModal('infoModal')" class="text-gray-400 hover:text-gray-600 transition-colors">
                    <i class='bx bx-x text-xl'></i>
                </button>
            </div>
            
            <div id="infoModalBody" class="space-y-3">
                <!-- Le contenu sera injecté via JavaScript -->
            </div>
            
            <div class="flex justify-end mt-6">
                <button type="button" onclick="closeModal('infoModal')" 
                        class="px-4 py-2 bg-primary-500 text-white rounded-md hover:bg-primary-600 transition duration-200">
                    Fermer
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Chargement -->
<div id="loadingModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-1/4 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <div class="text-center">
                <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-primary-500 mx-auto mb-4"></div>
                <p class="text-gray-600">Traitement en cours...</p>
            </div>
        </div>
    </div>
</div>

<script>
// Fonctions globales pour gérer les modals
function openModal(modalId) {
    document.getElementById(modalId).classList.remove('hidden');
}

function closeModal(modalId) {
    document.getElementById(modalId).classList.add('hidden');
}

function showLoading() {
    openModal('loadingModal');
}

function hideLoading() {
    closeModal('loadingModal');
}

function showInfo(message) {
    document.getElementById('infoModalBody').innerHTML = message;
    openModal('infoModal');
}

function confirmDelete(message, callback) {
    if (message) {
        document.getElementById('infoModalBody').innerHTML = message;
    }
    
    const confirmBtn = document.getElementById('confirmDeleteBtn');
    const oldHandler = confirmBtn.onclick;
    
    confirmBtn.onclick = function() {
        if (callback) callback();
        closeModal('confirmDeleteModal');
    };
    
    openModal('confirmDeleteModal');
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

// Fermer les modals avec la touche Échap
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        const modals = document.querySelectorAll('[id$="Modal"]');
        modals.forEach(modal => {
            if (!modal.classList.contains('hidden')) {
                closeModal(modal.id);
            }
        });
    }
});
</script>