<?php
$database = new Database();
$db = $database->getConnection();

if (!$db) {
    echo "<div class='bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4'>Erreur de connexion à la base de données</div>";
    return;
}

// Récupérer les agents avec leurs informations de lecteur
try {
    $query = "SELECT a.*, l.nom, l.post_nom, l.sexe, l.adresse, l.telephone 
              FROM agents a 
              JOIN lecteurs l ON a.id_lecteur = l.id_lecteur 
              ORDER BY a.id_agent DESC";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $agents = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    echo "<div class='bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4'>Erreur: " . $e->getMessage() . "</div>";
    $agents = [];
}
?>

<div class="container mx-auto px-4 py-6">
    <!-- En-tête -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6">
        <h1 class="text-2xl md:text-3xl font-bold text-gray-800 mb-4 md:mb-0">
            <i class='bx bx-briefcase mr-2'></i> Gestion des Agents
        </h1>
    </div>

    <!-- Barre d'actions et recherche -->
    <div class="mb-6">
        <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4">
            <button class="bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded-lg flex items-center w-full md:w-auto justify-center" 
                    data-modal-toggle="addAgentModal">
                <i class='bx bx-plus mr-2'></i> Ajouter un agent
            </button>
            <div class="flex gap-2 w-full md:w-64">
                <input type="text" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500" 
                       placeholder="Rechercher un agent..." id="searchAgent">
                <button class="bg-gray-200 hover:bg-gray-300 text-gray-700 py-2 px-4 rounded-lg">
                    <i class='bx bx-search'></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Tableau des agents -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200" id="agentsTable">
                <thead class="bg-gray-800 text-white">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider">ID</th>
                        <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider">Nom</th>
                        <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider">Post-nom</th>
                        <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider">Sexe</th>
                        <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider">Employeur</th>
                        <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider">Téléphone</th>
                        <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php if (count($agents) > 0): ?>
                        <?php foreach ($agents as $agent): ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-gray-900">
                                <?php echo $agent['id_agent']; ?>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">
                                <?php echo htmlspecialchars($agent['nom']); ?>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">
                                <?php echo htmlspecialchars($agent['post_nom']); ?>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                    <?php echo $agent['sexe'] == 'M' ? 'bg-blue-100 text-blue-800' : 'bg-pink-100 text-pink-800'; ?>">
                                    <?php echo $agent['sexe'] == 'M' ? 'Masculin' : 'Féminin'; ?>
                                </span>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">
                                <?php echo htmlspecialchars($agent['adresse_employeur']); ?>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">
                                <?php echo $agent['telephone']; ?>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm">
                                <div class="flex space-x-1">
                                    <button class="bg-blue-100 hover:bg-blue-200 text-blue-800 py-1 px-2 rounded edit-agent" 
                                            data-id="<?php echo $agent['id_agent']; ?>"
                                            title="Modifier">
                                        <i class='bx bx-edit'></i>
                                    </button>
                                    <button class="bg-red-100 hover:bg-red-200 text-red-800 py-1 px-2 rounded delete-agent" 
                                            data-id="<?php echo $agent['id_agent']; ?>"
                                            title="Supprimer">
                                        <i class='bx bx-trash'></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="px-4 py-4 text-center text-sm text-gray-500">
                                Aucun agent trouvé
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal pour ajouter un agent -->
<div id="addAgentModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden">
    <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white">
        <div class="flex justify-between items-center pb-3 border-b">
            <h3 class="text-xl font-bold text-gray-800">Ajouter un agent</h3>
            <button type="button" class="text-gray-400 hover:text-gray-500 text-2xl" data-modal-close="addAgentModal">
                &times;
            </button>
        </div>
        
        <div class="mt-4">
            <form id="formAddAgent">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="nom" class="block text-sm font-medium text-gray-700 mb-1">Nom *</label>
                        <input type="text" id="nom" name="nom" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" 
                               required>
                    </div>
                    <div>
                        <label for="post_nom" class="block text-sm font-medium text-gray-700 mb-1">Post-nom *</label>
                        <input type="text" id="post_nom" name="post_nom" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" 
                               required>
                    </div>
                    <div>
                        <label for="sexe" class="block text-sm font-medium text-gray-700 mb-1">Sexe *</label>
                        <select id="sexe" name="sexe" 
                                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" 
                                required>
                            <option value="">Sélectionner</option>
                            <option value="M">Masculin</option>
                            <option value="F">Féminin</option>
                        </select>
                    </div>
                    <div>
                        <label for="telephone" class="block text-sm font-medium text-gray-700 mb-1">Téléphone</label>
                        <input type="tel" id="telephone" name="telephone" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div class="md:col-span-2">
                        <label for="adresse" class="block text-sm font-medium text-gray-700 mb-1">Adresse</label>
                        <textarea id="adresse" name="adresse" rows="3"
                                  class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"></textarea>
                    </div>
                    <div class="md:col-span-2">
                        <label for="employeur" class="block text-sm font-medium text-gray-700 mb-1">Employeur *</label>
                        <input type="text" id="employeur" name="employeur" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" 
                               required>
                    </div>
                </div>
            </form>
        </div>
        
        <div class="flex justify-end pt-4 border-t mt-4">
            <button type="button" class="bg-gray-300 hover:bg-gray-400 text-gray-800 py-2 px-4 rounded mr-2" 
                    data-modal-close="addAgentModal">
                Annuler
            </button>
            <button type="button" class="bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded" 
                    id="btnConfirmerAjout">
                Ajouter l'agent
            </button>
        </div>
    </div>
</div>

<!-- Modal de confirmation de suppression -->
<div id="deleteConfirmModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden">
    <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-1/3 shadow-lg rounded-md bg-white">
        <div class="flex justify-between items-center pb-3 border-b">
            <h3 class="text-xl font-bold text-gray-800">Confirmation</h3>
            <button type="button" class="text-gray-400 hover:text-gray-500 text-2xl" data-modal-close="deleteConfirmModal">
                &times;
            </button>
        </div>
        
        <div class="mt-4">
            <p class="text-gray-700">Êtes-vous sûr de vouloir supprimer cet agent ? Cette action est irréversible.</p>
        </div>
        
        <div class="flex justify-end pt-4 border-t mt-4">
            <button type="button" class="bg-gray-300 hover:bg-gray-400 text-gray-800 py-2 px-4 rounded mr-2" 
                    data-modal-close="deleteConfirmModal">
                Annuler
            </button>
            <button type="button" class="bg-red-600 hover:bg-red-700 text-white py-2 px-4 rounded" 
                    id="btnConfirmerSuppression">
                Supprimer
            </button>
        </div>
    </div>
</div>

<script>
// Gestion des modals avec Tailwind
document.addEventListener('DOMContentLoaded', function() {
    // Ouvrir modal d'ajout
    document.querySelector('[data-modal-toggle="addAgentModal"]').addEventListener('click', function() {
        document.getElementById('addAgentModal').classList.remove('hidden');
    });
    
    // Fermer modals
    document.querySelectorAll('[data-modal-close]').forEach(button => {
        button.addEventListener('click', function() {
            const modalId = this.getAttribute('data-modal-close');
            document.getElementById(modalId).classList.add('hidden');
        });
    });
    
    // Fermer modals en cliquant en dehors
    document.querySelectorAll('.fixed.inset-0').forEach(modal => {
        modal.addEventListener('click', function(e) {
            if (e.target === this) {
                this.classList.add('hidden');
            }
        });
    });
    
    // Gestion de la recherche
    const searchInput = document.getElementById('searchAgent');
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            const rows = document.querySelectorAll('#agentsTable tbody tr');
            
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                if (text.includes(searchTerm)) {
                    row.classList.remove('hidden');
                } else {
                    row.classList.add('hidden');
                }
            });
        });
    }
    
    // Gestion des boutons d'édition et suppression
    document.querySelectorAll('.edit-agent').forEach(button => {
        button.addEventListener('click', function() {
            const agentId = this.getAttribute('data-id');
            // Ici vous pouvez implémenter la logique d'édition
            alert('Édition de l\'agent ID: ' + agentId);
        });
    });
    
    document.querySelectorAll('.delete-agent').forEach(button => {
        button.addEventListener('click', function() {
            const agentId = this.getAttribute('data-id');
            document.getElementById('deleteConfirmModal').classList.remove('hidden');
            
            // Stocker l'ID de l'agent à supprimer
            document.getElementById('btnConfirmerSuppression').setAttribute('data-agent-id', agentId);
        });
    });
    
    // Confirmation de suppression
    document.getElementById('btnConfirmerSuppression').addEventListener('click', function() {
        const agentId = this.getAttribute('data-agent-id');
        // Ici vous pouvez implémenter la logique de suppression AJAX
        console.log('Suppression de l\'agent ID:', agentId);
        document.getElementById('deleteConfirmModal').classList.add('hidden');
        // Recharger la page ou mettre à jour le tableau
        location.reload();
    });
    
    // Confirmation d'ajout
    document.getElementById('btnConfirmerAjout').addEventListener('click', function() {
        // Ici vous pouvez implémenter la logique d'ajout AJAX
        console.log('Ajout d\'un nouvel agent');
        document.getElementById('addAgentModal').classList.add('hidden');
        // Réinitialiser le formulaire
        document.getElementById('formAddAgent').reset();
        // Recharger la page ou mettre à jour le tableau
        location.reload();
    });
});
</script>