
<?php
include '../../includes/db_connect.php';   // Inclure le fichier de connexion à la base de données

// Requête SQL pour récupérer les utilisateurs
$sql = "SELECT id, backup_id,restore_db,date_demande  FROM demandes_restaurations";
$result = $conn->query($sql);

// Vérifier si la requête a retourné des résultats
if ($result->num_rows > 0) {
    // Récupérer les données dans un tableau associatif
    $backups = $result->fetch_all(MYSQLI_ASSOC);
} else {
    $backups = [];
}
?>

<?php
session_start();


// Si l'utilisateur n'est pas connecté, on le redirige vers la page de connexion
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    // header("Location: ../../index.php");
    echo "<script>
    alert('Tentative de connexion malveillante');
    window.location.href = '../../index.php';
</script>";
    exit();
}
include '../../includes/db_connect.php';   // Inclure le fichier de connexion à la base de données

// Requête SQL pour récupérer les utilisateurs
$sql = "SELECT id, nom, email,date_creation  FROM utilisateurs";
$result = $conn->query($sql);

// Vérifier si la requête a retourné des résultats
if ($result->num_rows > 0) {
    // Récupérer les données dans un tableau associatif
    $utilisateurs = $result->fetch_all(MYSQLI_ASSOC);
} else {
    $utilisateurs = [];
}

// Requête pour compter les fichiers sauvegardés
$req1 = "SELECT COUNT(*) AS total_fichiers FROM backups";
$resultat1 = $conn->query($req1);

$nombreFichiers = 0;
if ($resultat1 && $resultat1->num_rows > 0) {
    $row = $resultat1->fetch_assoc();
    $nombreFichiers = $row['total_fichiers'];
}
// Requête pour compter les fichiers sauvegardés
$req2 = "SELECT COUNT(*) AS total_recuperation FROM demandes_restaurations";
$resultat2 = $conn->query($req2);

$nombreFichiers1 = 0;
if ($resultat2 && $resultat2->num_rows > 0) {
    $row = $resultat2->fetch_assoc();
    $nombreFichiers1 = $row['total_recuperation'];
}


$req = "SELECT COUNT(*) AS total_utilisateurs FROM utilisateurs";
$nbreuser = $conn->query($req);

$nombreUtilisateurs = 0;
if ($nbreuser && $nbreuser->num_rows > 0) {
    $row = $nbreuser->fetch_assoc();
    $nombreUtilisateurs = $row['total_utilisateurs'];
}
// Requête pour compter les utilisateurs ayant le rôle 'operateur' ou 'utilisateur'
$reqCount = "SELECT COUNT(*) AS total_utilisateur FROM utilisateurs WHERE role IN ('operateur', 'utilisateur')";
$result = $conn->query($reqCount);

$totalUtilisateurs = 0;

if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $totalUtilisateurs = $row['total_utilisateur'];
}


$nomUtilisateur = isset($_SESSION['nom']) ? $_SESSION['nom'] : 'Utilisateur inconnu';
$role = isset($_SESSION['role']) ? $_SESSION['role'] : 'role inconnu';
// $email = isset($_SESSION['email']) ? $_SESSION['email'] : 'email inconnu';
// var_dump($nomUtilisateur);
// var_dump($role);
// var_dump($email);
?>





<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Responsive Admin Dashboard | Korsat X Parmaga</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- ======= Styles ====== -->
    <link rel="stylesheet" href="../../assets/style2.css">
    <link rel="stylesheet" href="../../assets/style3.css">
</head>

<body>
    <!-- =============== Navigation ================ -->
    <div class="container">
        <div class="navigation">
            <ul>

                <li>
                    <a href="index.php">
                        <span class="icon">
                            <ion-icon name="home-outline"></ion-icon>
                        </span>
                        <span class="title">Dashboard</span>
                    </a>
                </li>

                <li>
                    <a href="utilisateur.php">
                        <span class="icon">
                            <ion-icon name="people-outline"></ion-icon>
                        </span>
                        <span class="title">Utilisateurs</span>
                    </a>
                </li>

                <li>
                    <a href="sauvegarde.php">
                        <span class="icon">
                            <ion-icon name="chatbubble-outline"></ion-icon>
                        </span>
                        <span class="title">Sauvegardes</span>
                    </a>
                </li>
                <li>
                    <a href="recuperation.php">
                        <span class="icon">
                            <ion-icon name="chatbubble-outline"></ion-icon>
                        </span>
                        <span class="title">Recuperation</span>
                    </a>
                </li>
                <li>
                    <a href="logs.php">
                        <span class="icon">
                            <ion-icon name="chatbubble-outline"></ion-icon>
                        </span>
                        <span class="title">Logs</span>
                    </a>
                </li>


                <li>
                    <a href="../../backend/logout.php">
                        <span class="icon">
                            <ion-icon name="log-out-outline"></ion-icon>
                        </span>
                        <span class="title">Sign Out</span>
                    </a>
                </li>
            </ul>
        </div>

        <!-- ========================= Main ==================== -->
        <div class="main">
            <div class="topbar">
                <div class="toggle">
                    <ion-icon name="menu-outline"></ion-icon>
                </div>

                <div class="search">
                    <label>
                        <input type="text" placeholder="Search here">
                        <ion-icon name="search-outline"></ion-icon>
                    </label>
                </div>

                <div class="user">
                    <img src="../../assets/imgs/cle.jpg" alt="">
                </div>
            </div>

            <!-- ======================= Cards ================== -->
            <div class="cardBox">
                <div class="card">
                    <div>
                        <div class="numbers"><?php echo $nombreUtilisateurs; ?></div>
                        <div class="cardName"><strong>Total Utilisateur</strong></div>
                    </div>


                    <div class="iconBx">
                        <ion-icon name="eye-outline"></ion-icon>
                    </div>
                </div>

                <div class="card">
                    <div>
                        <div class="numbers"><?php echo $nombreFichiers; ?></div>
                        <div class="cardName"><strong>Total Sauvegardes</strong></div>
                    </div>

                    <div class="iconBx">
                        <ion-icon name="cart-outline"></ion-icon>
                    </div>
                </div>

                <div class="card">
                    <div>
                        <div class="numbers"><?php echo $nombreFichiers1; ?></div>
                        <div class="cardName"><strong>Total Recuperation</strong></div>
                    </div>

                    <div class="iconBx">
                        <ion-icon name="chatbubbles-outline"></ion-icon>
                    </div>
                </div>

                <div class="card">
                    <div>
                    
                    <div class="numbers"><?php echo $totalUtilisateurs; ?></div>
                    <div class="cardName"><strong> Nombre Total Employe</strong></div>
                    </div>

                    <div class="iconBx">
                        <ion-icon name="cash-outline"></ion-icon>
                    </div>
                </div>
            </div>
            <!-- Bouton Ajouter au-dessus du tableau -->

            <div class="add-button-container">

            </div>
            <div class="add-button-container" style="text-decoration: none;">
                <a href="recovery_form.php" class="add-button">
                    Recuperer
                    <ion-icon name="add-outline"></ion-icon>
                </a>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nom Original</th>
                        <th>recuperation base de donnee</th>
                        <th>Date demande</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($backups)): ?>
                        <?php foreach ($backups as $backup): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($backup['id']); ?></td>
                                <td><?php echo htmlspecialchars($backup['backup_id']); ?></td>
                                <td><?php echo htmlspecialchars($backup['restore_db']); ?></td>
                                <td><?php echo htmlspecialchars($backup['date_demande']); ?></td>
                                <td class="actions-buttons">
                                    <a href="utilisateurDetail.php?id=<?php echo htmlspecialchars($backup['id']); ?>" class="btn btn-details">
                                        <i class="fas fa-eye"></i> Détails
                                    </a>
                                    <a href="utilisateurDelete.php?id=<?php echo htmlspecialchars($backup['id']); ?>" class="btn btn-delete"
                                        onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette sauvegarde ?');">
                                        <i class="fas fa-trash"></i> Supprimer
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5">Aucune sauvegarde trouvée.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    

    <!-- =========== Scripts =========  -->
    <script src="../../assets/js/main.js"></script>

    <!-- ====== ionicons ======= -->
    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>
</body>

</html>