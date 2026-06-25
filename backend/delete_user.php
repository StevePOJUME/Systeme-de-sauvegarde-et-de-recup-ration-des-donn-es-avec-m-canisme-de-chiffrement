<?php
require_once '../includes/db_connect.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (isset($_POST["id"])) {
        $id = intval($_POST["id"]);
        
        $sql = "DELETE FROM utilisateurs WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
            echo json_encode(["success" => true]);
        } else {
            echo json_encode(["success" => false, "error" => "Erreur lors de la suppression"]);
        }
        
        $stmt->close();
    } else {
        echo json_encode(["success" => false, "error" => "ID utilisateur manquant"]);
    }
} else {
    echo json_encode(["success" => false, "error" => "Méthode non autorisée"]);
}

$conn->close();
?>
