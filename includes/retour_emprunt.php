<?php
// retour_emprunt.php
header('Content-Type: application/json');
ini_set('display_errors', 0);
error_reporting(0);

try {
    require_once 'database.php';
    $database = new Database();
    $db = $database->getConnection();

    $id_emprunt = isset($_POST['id_emprunt']) ? (int)$_POST['id_emprunt'] : null;
    
    if (!$id_emprunt) {
        throw new Exception('ID emprunt manquant');
    }

    // Récupérer l'ID du livre avant de marquer comme retourné
    $query_get_book = "SELECT id_ouvrage FROM emprunts WHERE id_emprunt = ?";
    $stmt_get = $db->prepare($query_get_book);
    $stmt_get->execute([$id_emprunt]);
    $emprunt = $stmt_get->fetch(PDO::FETCH_ASSOC);

    if (!$emprunt) {
        throw new Exception('Emprunt non trouvé');
    }

    // Démarrer une transaction
    $db->beginTransaction();

    try {
        // Marquer l'emprunt comme retourné
        $query_update = "UPDATE emprunts SET statut = 'retourne', date_retour_effective = CURDATE() WHERE id_emprunt = ?";
        $stmt_update = $db->prepare($query_update);
        $stmt_update->execute([$id_emprunt]);

        // Remettre le livre comme disponible
        $query_book = "UPDATE ouvrages SET disponible = 1 WHERE id_ouvrage = ?";
        $stmt_book = $db->prepare($query_book);
        $stmt_book->execute([$emprunt['id_ouvrage']]);

        // Valider la transaction
        $db->commit();

        echo json_encode([
            'success' => true,
            'message' => 'Emprunt marqué comme retourné'
        ]);

    } catch (Exception $e) {
        $db->rollBack();
        throw new Exception('Erreur lors du retour: ' . $e->getMessage());
    }

} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>