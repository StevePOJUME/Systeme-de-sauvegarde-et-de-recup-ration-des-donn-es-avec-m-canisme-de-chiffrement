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
                <h1>🔒 Sauvegarder un Fichier</h1><br>

                <form action="../../backend/backup_process.php" method="post" enctype="multipart/form-data">
                    <div class="form-group">
                        <label>Sélectionnez votre fichier :</label><br>
                    <input type="file" name="file" accept=".pdf,.doc,.docx,.xls,.xlsx,.txt,.jpg,.jpeg,.png,.gif,.mp4,.avi,.mkv,.mp3,.wav">
                        <!-- <input type="file" name="file" required accept="*"> -->
                    </div>

                    <div class="form-group">
                        <label>Créez une clé secrète :</label><br>
                        <input type="password" name="encryption_key" required
                            pattern=".{8,}" title="8 caractères minimum">
                    </div>
                    <div class="form-group">
                        <input type="checkbox" id="backup_db" name="backup_db">
                        <label for="backup_db">Sauvegarder la base de données</label>
                    </div>
                    <div class="form-group">
                        <input type="checkbox" id="compression" name="compression">
                        <label for="compression">Activer la compression</label>
                    </div>

                    <button type="submit" class="btn-backup">🔐 Chiffrer et Sauvegarder</button>
                </form>
            </div>




            <!-- =========== Scripts =========  -->
            <script src="../../assets/js/main.js"></script>

            <!-- ====== ionicons ======= -->
            <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
            <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>
</body>

</html>