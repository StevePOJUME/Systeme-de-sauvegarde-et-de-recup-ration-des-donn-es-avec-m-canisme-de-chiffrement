<?php
// Inclure le fichier de connexion à la base de données
require_once '../includes/db_connect.php';
require_once 'logger.php';

// Vérifier si le formulaire a été soumis
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Vérifier que les données existent avant de les utiliser
    if (isset($_POST['nom'], $_POST['email'], $_POST['password'], $_POST['confirmPassword'], $_POST['role'])) {
        
        // Récupérer les valeurs soumises par l'utilisateur
        $nom = $_POST['nom'];
        $email = $_POST['email'];
        $password = $_POST['password'];
        $confirmPassword = $_POST['confirmPassword'];
        $role = $_POST['role']; // Récupérer le rôle sélectionné (utilisateur, opérateur ou admin)

        // Vérifier que les mots de passe correspondent
        if ($password !== $confirmPassword) {
            echo "Les mots de passe ne correspondent pas.";
            exit();
        }

        // Hacher le mot de passe avant de l'enregistrer dans la base de données
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // Préparer la requête SQL pour insérer les données dans la base de données
        $stmt = $conn->prepare("INSERT INTO utilisateurs (nom, email, password, role) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $nom, $email, $hashedPassword, $role);

        // Exécuter la requête
        if ($stmt->execute()) {
            echo "Inscription réussie!";
        } else {
            echo "Erreur: " . $stmt->error;
        }

        // Fermer la déclaration et la connexion
        $stmt->close();
    } else {
        echo "Erreur: Les données du formulaire sont manquantes.";
    }
    
    // Fermer la connexion
    $conn->close();
}
?>
