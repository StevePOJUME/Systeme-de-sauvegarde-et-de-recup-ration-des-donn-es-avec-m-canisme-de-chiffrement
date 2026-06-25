<?php
session_start(); // ✅ DÉMARRER LA SESSION AVANT TOUT

require_once '../includes/db_connect.php';
require_once 'logger.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $sql = "SELECT * FROM utilisateurs WHERE email='$email'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();

        if (password_verify($password, $row['password'])) {
            // ✅ Stocker les infos dans la session
            $_SESSION['logged_in'] = true;
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['nom'] = $row['nom'];
            $_SESSION['role'] = $row['role'];
            $_SESSION['email'] = $row['email'];


            // ✅ Rediriger selon le rôle
            if ($row['role'] == 'admin') {
                header("Location: ../frontend/Admin/index.php");
            } elseif ($row['role'] == 'utilisateur') {
                header("Location: ../frontend/User/index.php");
            } elseif ($row['role'] == 'operateur') {
                header("Location: ../frontend/Operateur/index.php");
            } else {
                echo "Rôle inconnu.";
            }
            exit();
        } else {
            echo "Mot de passe incorrect.";
        }
    } else {
        echo "Aucun utilisateur trouvé avec cet email.";
    }
}

$conn->close();
?>
