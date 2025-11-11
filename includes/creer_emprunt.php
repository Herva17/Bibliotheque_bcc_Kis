<?php
// creer_emprunt.php
header('Content-Type: application/json');

// Désactiver l'affichage des erreurs pour éviter la pollution du JSON
ini_set('display_errors', 0);
error_reporting(0);

try {
    // Inclure la connexion à la base de données
    require_once 'database.php';
    
    $database = new Database();
    $db = $database->getConnection();

    // Récupérer les données POST
    $id_agent = isset($_POST['id_agent']) ? (int)$_POST['id_agent'] : null;
    $id_ouvrage = isset($_POST['id_ouvrage']) ? (int)$_POST['id_ouvrage'] : null;

    // Validation des données
    if (!$id_agent || !$id_ouvrage) {
        throw new Exception('Données manquantes : agent et livre sont obligatoires');
    }

    // Vérifier si le livre est disponible
    $query_check = "SELECT disponible FROM ouvrages WHERE id_ouvrage = ?";
    $stmt_check = $db->prepare($query_check);
    $stmt_check->execute([$id_ouvrage]);
    $livre = $stmt_check->fetch(PDO::FETCH_ASSOC);

    if (!$livre) {
        throw new Exception('Livre non trouvé');
    }

    if ($livre['disponible'] == 0) {
        throw new Exception('Livre non disponible');
    }

    // Calcul des dates
    $date_emprunt = date('Y-m-d');
    $date_retour_prevue = date('Y-m-d', strtotime('+14 days'));

    // Démarrer une transaction
    $db->beginTransaction();

    try {
        // Créer l'emprunt
        $query_insert = "INSERT INTO emprunts (id_agent, id_ouvrage, date_emprunt, date_retour_prevue, statut) 
                         VALUES (?, ?, ?, ?, 'en_cours')";
        $stmt_insert = $db->prepare($query_insert);
        $stmt_insert->execute([$id_agent, $id_ouvrage, $date_emprunt, $date_retour_prevue]);

        // Marquer le livre comme non disponible
        $query_update = "UPDATE ouvrages SET disponible = 0 WHERE id_ouvrage = ?";
        $stmt_update = $db->prepare($query_update);
        $stmt_update->execute([$id_ouvrage]);

        // Valider la transaction
        $db->commit();

        // Réponse de succès
        echo json_encode([
            'success' => true,
            'message' => 'Emprunt créé avec succès'
        ]);

    } catch (Exception $e) {
        // Annuler en cas d'erreur
        $db->rollBack();
        throw new Exception('Erreur lors de la création: ' . $e->getMessage());
    }

} catch (Exception $e) {
    // Réponse d'erreur
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>