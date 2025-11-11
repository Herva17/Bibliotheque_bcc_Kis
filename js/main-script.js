// Script principal pour l'application
$(document).ready(function() {
    // Initialiser DataTables avec configuration de base
    function initDataTable(tableId) {
        if ($.fn.DataTable.isDataTable('#' + tableId)) {
            $('#' + tableId).DataTable().destroy();
        }
        
        return $('#' + tableId).DataTable({
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.13.4/i18n/fr-FR.json"
            },
            "responsive": true,
            "pageLength": 10,
            "autoWidth": false,
            "columnDefs": [
                { "width": "80px", "targets": 0 }, // ID
                { "width": "120px", "targets": -1 } // Actions
            ]
        });
    }

    // Initialiser tous les tableaux
    const tables = ['ouvragesTable', 'lecteursTable', 'etudiantsTable', 'agentsTable'];
    tables.forEach(tableId => {
        if ($('#' + tableId).length) {
            initDataTable(tableId);
        }
    });

    // Recherche en temps réel
    $('#searchOuvrage').on('keyup', function() {
        const table = $('#ouvragesTable').DataTable();
        table.search($(this).val()).draw();
    });

    $('#searchLecteur').on('keyup', function() {
        const table = $('#lecteursTable').DataTable();
        table.search($(this).val()).draw();
    });

    $('#searchEtudiant').on('keyup', function() {
        const table = $('#etudiantsTable').DataTable();
        table.search($(this).val()).draw();
    });

    $('#searchAgent').on('keyup', function() {
        const table = $('#agentsTable').DataTable();
        table.search($(this).val()).draw();
    });

    // Gestion des boutons d'édition
    $(document).on('click', '.edit-ouvrage, .edit-lecteur, .edit-etudiant, .edit-agent, .edit-repertoire, .edit-sous-repertoire', function() {
        const id = $(this).data('id');
        const type = $(this).hasClass('edit-ouvrage') ? 'ouvrage' : 
                    $(this).hasClass('edit-lecteur') ? 'lecteur' :
                    $(this).hasClass('edit-etudiant') ? 'étudiant' :
                    $(this).hasClass('edit-agent') ? 'agent' :
                    $(this).hasClass('edit-repertoire') ? 'répertoire' : 'sous-répertoire';
        
        alert(`Édition du ${type} ID: ${id} - Fonctionnalité à implémenter`);
    });

    // Gestion des confirmations de suppression
    $(document).on('click', '.delete-ouvrage, .delete-etudiant, .delete-agent', function(e) {
        e.preventDefault();
        const id = $(this).data('id');
        const type = $(this).hasClass('delete-ouvrage') ? 'ouvrage' : 
                    $(this).hasClass('delete-etudiant') ? 'étudiant' : 'agent';
        
        if (confirm(`Êtes-vous sûr de vouloir supprimer cet ${type} ?`)) {
            // Implémenter la suppression AJAX ici
            alert(`Suppression de l'${type} ID: ${id} - Fonctionnalité à implémenter`);
        }
    });

    // Gestion des formulaires
    $('form').on('submit', function(e) {
        const form = $(this);
        if (form[0].checkValidity()) {
            // Afficher un indicateur de chargement
            const submitBtn = form.find('button[type="submit"]');
            const originalText = submitBtn.html();
            submitBtn.prop('disabled', true).html('<span class="loading"></span> Traitement...');
            
            // Réactiver le bouton après 3 secondes maximum (au cas où)
            setTimeout(() => {
                submitBtn.prop('disabled', false).html(originalText);
            }, 3000);
        }
    });

    // Réinitialiser les formulaires modals quand ils sont fermés
    $('.modal').on('hidden.bs.modal', function () {
        $(this).find('form').trigger('reset');
        $(this).find('button[type="submit"]').prop('disabled', false).html(function() {
            return $(this).hasClass('btn-primary') ? 'Ajouter' : 'Modifier';
        });
    });

    // Debug: Vérifier que Bootstrap est chargé
    console.log('Bootstrap loaded:', typeof bootstrap !== 'undefined');
    console.log('DataTables loaded:', typeof $.fn.DataTable !== 'undefined');
});

// Fonctions utilitaires
function showAlert(message, type = 'success') {
    // Supprimer les alertes existantes
    $('.alert').alert('close');
    
    // Créer une nouvelle alerte
    const alert = $(`<div class="alert alert-${type} alert-dismissible fade show" role="alert">
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>`);
    
    $('main').prepend(alert);
    
    // Auto-fermer après 5 secondes
    setTimeout(() => {
        alert.alert('close');
    }, 5000);
}