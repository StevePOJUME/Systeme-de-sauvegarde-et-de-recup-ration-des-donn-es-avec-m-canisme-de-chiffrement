
<?php
require_once '../includes/db_connect.php';
session_start();

if (isset($_POST['submit']) && $_POST['submit'] == 'LogIn') {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (!empty($email) && !empty($password)) {
        // Préparer la requête pour éviter les injections SQL
        $stmt = $conn->prepare("SELECT id, email, password, role FROM utilisateurs WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows == 1) {
            $user = $result->fetch_assoc();

            // Vérifier le mot de passe
            if (password_verify($password, $user['password'])) {
                // Stocker les informations de l'utilisateur en session
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['role'] = $user['role'];

                // Redirection selon le rôle
                if ($user['role'] == 'admin') {
                    header("Location: ../frontend\Admin\index.php");
                } else {
                    header("Location: user_dashboard.php");
                }
                exit();
            } else {
                echo "Mot de passe incorrect.";
            }
        } else {
            echo "Utilisateur non trouvé.";
        }
        $stmt->close();
    } else {
        echo "Veuillez remplir tous les champs.";
    }
}

$conn->close();
?>

// // Inclure le fichier de connexion à la base de données
// require_once '../includes/db_connect.php';

// // Vérifier si le formulaire a été soumis
// if ($_SERVER["REQUEST_METHOD"] == "POST") {

//     // Vérifier si les champs sont remplis
//     if (!isset($_POST['email'], $_POST['password'])) {
//         die("Tous les champs sont requis.");
//     }

//     // Récupérer les valeurs soumises
//     $email = trim($_POST['email']);
//     $password = trim($_POST['password']);

//     // Vérifier la connexion à la base de données
//     if (!$conn) {
//         die("Erreur de connexion à la base de données : " . mysqli_connect_error());
//     }

//     // Requête préparée pour éviter les injections SQL
//     $sql = "SELECT email, password, role FROM utilisateurs WHERE email = ?";
//     $stmt = $conn->prepare($sql);
    
//     if ($stmt) {
//         $stmt->bind_param("s", $email);
//         $stmt->execute();
//         $result = $stmt->get_result();

//         // Vérifier si un utilisateur est trouvé
//         if ($result->num_rows > 0) {
//             $row = $result->fetch_assoc();

//             // Vérifier le mot de passe haché
//             if (password_verify($password, $row['password'])) {
//                 $role = $row['role'];

//                 // Rediriger en fonction du rôle
//                 switch ($role) {
//                     case 'admin':
//                         header("Location: frontend/Admin/index.php");
//                         break;
//                     case 'utilisateur':
//                         header("Location: dashboard_utilisateur.php");
//                         break;
//                     case 'operateur':
//                         header("Location: dashboard_operateur.php");
//                         break;
//                     default:
//                         echo "Rôle inconnu.";
//                 }
//                 exit(); // Arrêter l'exécution après la redirection
//             } else {
//                 echo "Mot de passe incorrect.";
//             }
//         } else {
//             echo "Aucun utilisateur trouvé avec cet email.";
//         }

//         // Fermer la requête
//         $stmt->close();
//     } else {
//         echo "Erreur lors de la préparation de la requête.";
//     }
// }

// // Fermer la connexion à la base de données
// $conn->close();
?>
