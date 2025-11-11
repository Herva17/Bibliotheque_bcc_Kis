<?php
// prolonger_emprunt.php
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

    // Prolonger de 7 jours supplémentaires
    $query = "UPDATE emprunts SET date_retour_prevue = DATE_ADD(date_retour_prevue, INTERVAL 7 DAY) WHERE id_emprunt = ?";
    $stmt = $db->prepare($query);
    $stmt->execute([$id_emprunt]);

    if ($stmt->rowCount() === 0) {
        throw new Exception('Emprunt non trouvé');
    }

    echo json_encode([
        'success' => true,
        'message' => 'Emprunt prolongé de 7 jours'
    ]);

} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>