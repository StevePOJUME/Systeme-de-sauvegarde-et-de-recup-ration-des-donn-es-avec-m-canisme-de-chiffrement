<?php
// // Connexion à la base de données
// require_once '../includes/db_connect.php';

// // Vérifier si l'ID de l'utilisateur est passé dans l'URL
// if (isset($_GET['id'])) {
//     $userId = $_GET['id'];

//     // Requête pour récupérer les détails de l'utilisateur
//     $sql = "SELECT id, nom, email FROM utilisateurs WHERE id = ?";
//     $stmt = $conn->prepare($sql);
//     $stmt->bind_param("i", $userId);
//     $stmt->execute();
//     $result = $stmt->get_result();

//     // Vérifier si l'utilisateur existe
//     if ($result->num_rows > 0) {
//         $user = $result->fetch_assoc();
//     } else {
//         // Si l'utilisateur n'existe pas, rediriger ou afficher un message
//         echo "Utilisateur non trouvé.";
//         exit;
//     }
// } else {
//     // Si l'ID n'est pas passé dans l'URL, rediriger ou afficher un message
//     echo "Aucun utilisateur spécifié.";
//     exit;
//}
?>