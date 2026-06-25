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
    <!-- <title>Sauvegarde Sécurisée</title> -->
    <link rel="stylesheet" href="../../assets/styles.css">
    <link rel="stylesheet" href="../../assets/style4.css">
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
            <div class="container_form">
                <h1>🔓 Récupérer un Fichier</h1><br>

                <form action="../../backend/recovery_process.php" method="post" autocomplete="off">
                    <div class="form-group">
                        <label for="backup_id">ID de sauvegarde :</label><br>
                        <input type="text" id="backup_id" name="backup_id" required
                            placeholder="Ex: 64d2f1a3e4b5c" pattern="[a-zA-Z0-9]{6,64}" title="ID invalide">
                    </div>

                    <div class="form-group">
                        <input type="checkbox" id="restore_db" name="restore_db">
                        <label for="restore_db">Restaurer la base de données</label>
                    </div>

                    <div class="form-group">
                        <label for="decryption_key">Clé secrète :</label><br>
                        <input type="password" id="encryption_key" name="decryption_key" required minlength="6"
                            placeholder="Votre clé de déchiffrement">
                    </div>

                    <button type="submit" class="btn-recovery">🔑 Déchiffrer et Télécharger</button>
                </form>


                <!-- <form action="../../backend/recovery_process.php" method="post">
                    <div class="form-group">
                        <label>ID de sauvegarde :</label><br>
                        <input type="text" name="backup_id" required
                            placeholder="Ex: 64d2f1a3e4b5c">
                    </div>
                    
                    <div class="form-group">
                        <input type="checkbox" id="restore_db" name="restore_db">
                        <label for="restore_db">Restaurer la base de données</label>
                    </div>


                    <div class="form-group">
                        <label>Clé secrète :</label><br>
                        <input type="password" name="decryption_key" required>
                    </div>

                    <button type="submit" class="btn-recovery">🔑 Déchiffrer et Télécharger</button>
                </form> -->
            </div>




            <!-- =========== Scripts =========  -->
            <script src="../../assets/js/main.js"></script>

            <!-- ====== ionicons ======= -->
            <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
            <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>
</body>

</html>