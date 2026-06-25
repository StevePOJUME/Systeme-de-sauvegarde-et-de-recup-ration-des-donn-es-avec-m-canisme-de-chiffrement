<?php
require_once '../includes/db_connect.php';
require_once 'logger.php';

try {
    // Validation des paramètres de la requête
    if (empty($_POST['backup_id']) || empty($_POST['decryption_key'])) {
        throw new Exception("L'ID de sauvegarde et la clé de déchiffrement sont requis.");
    }

    $backup_id = $_POST['backup_id'];
    $key = $_POST['decryption_key'];
    // Vérifier si l'utilisateur veut restaurer la base de données
    $restore_db = isset($_POST['restore_db']) ? 1 : 0; // 1 ou 0 pour MySQL

    // Enregistrement de la demande dans la base de données
    $stmt_insert = $conn->prepare("INSERT INTO demandes_restaurations (backup_id, restore_db, decryption_key) VALUES (?, ?, ?)");
    if (!$stmt_insert) {
        throw new Exception("Erreur lors de l'enregistrement de la demande : " . $conn->error);
    }
    $stmt_insert->bind_param("sis", $backup_id, $restore_db, $key);
    $stmt_insert->execute();
    $stmt_insert->close();

    // Récupération des informations du backup depuis la base de données
    $stmt = $conn->prepare("SELECT original_name, algorithm, iv, compression FROM backups WHERE id = ?");
    $stmt->bind_param("s", $backup_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        throw new Exception("ID de sauvegarde invalide.");
    }

    $data = $result->fetch_assoc();
    $iv = base64_decode($data['iv']);
    $compressed = $data['compression'];
    $original_name = $data['original_name'];

    // Vérifier si c'est une sauvegarde de base de données
    $is_database_backup = (pathinfo($original_name, PATHINFO_EXTENSION) === 'sql');

    // Lecture du fichier chiffré
    $filepath = "../backups/" . $backup_id . ".enc";
    if (!file_exists($filepath)) {
        throw new Exception("Fichier de sauvegarde introuvable.");
    }

    // Essayer de lire le contenu du fichier
    $encrypted = file_get_contents($filepath);
    if ($encrypted === false) {
        throw new Exception("Erreur lors de la lecture du fichier chiffré.");
    }

    // Déchiffrement des données avec AES-256-CBC
    $decrypted = openssl_decrypt(
        $encrypted,
        $data['algorithm'],
        $key,
        OPENSSL_RAW_DATA,
        $iv
    );

    if ($decrypted === false) {
        throw new Exception("Clé de déchiffrement incorrecte.");
    }

    // Décompression des données si nécessaire
    if ($compressed) {
        $decrypted = gzuncompress($decrypted);
        if ($decrypted === false) {
            throw new Exception("Erreur lors de la décompression des données.");
        }
    }

    // Vérification si les données sont vides après déchiffrement
    if (empty($decrypted)) {
        throw new Exception("Erreur : fichier vide après récupération.");
    }

    // Si c'est une sauvegarde de base de données
    if ($restore_db && $is_database_backup) {
        $restore_file = "../backups/temp_restore.sql";
        if (file_put_contents($restore_file, $decrypted) === false) {
            throw new Exception("Erreur lors de l'enregistrement du fichier temporaire de restauration.");
        }

        // Restaurer la base de données
        $command = "mysql -u root -p'' backup_system < $restore_file";
        $output = shell_exec($command);
        if ($output === null) {
            throw new Exception("Erreur lors de la restauration de la base de données.");
        }

        unlink($restore_file); // Supprimer le fichier temporaire après restauration

        logAction('RESTORE_DB', $backup_id, 'success');

        echo json_encode([
            'status' => 'success',
            'message' => 'Base de données restaurée avec succès.'
        ]);
        exit;
    }

    // Détection du type MIME du fichier pour un téléchargement correct
    $mime_type = mime_content_type($filepath);

    // Préparer l'en-tête pour le téléchargement du fichier restauré
    header('Content-Type: ' . $mime_type);
    header('Content-Disposition: attachment; filename="' . basename($original_name) . '"');
    header('Content-Length: ' . strlen($decrypted));

    // Retourner les données décryptées pour téléchargement
    echo $decrypted;

    logAction('RESTORE_FILE', $backup_id, 'success');
    exit;

} catch (Exception $e) {
    // Enregistrer l'erreur dans le journal
    logAction('RESTORE', isset($backup_id) ? $backup_id : 'unknown', 'error', $e->getMessage());

    // Retourner une réponse d'erreur au client
    http_response_code(400);
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage()
    ]);
}
?>






<?php
// require_once '../includes/db_connect.php';
// require_once 'logger.php';

// $upload_dir = "../backups/";

// try {
//     // Vérifier les entrées
//     if (empty($_POST['backup_id']) || empty($_POST['encryption_key'])) {
//         throw new Exception("L'identifiant de sauvegarde et la clé de déchiffrement sont requis.");
//     }

//     $backup_id = $_POST['backup_id'];
//     $key = $_POST['encryption_key'];

//     // Rechercher les métadonnées dans la base de données
//     $stmt = $conn->prepare("SELECT original_name, algorithm, iv, compression FROM backups WHERE id = ?");
//     $stmt->bind_param("s", $backup_id);
//     $stmt->execute();
//     $result = $stmt->get_result();

//     if ($result->num_rows === 0) {
//         throw new Exception("Sauvegarde introuvable pour l'ID : $backup_id");
//     }

//     $row = $result->fetch_assoc();
//     $original_name = $row['original_name'];
//     $algorithm = $row['algorithm'];
//     $iv = base64_decode($row['iv']);
//     $compression = $row['compression'];

//     $encrypted_file = $upload_dir . $backup_id . ".enc";

//     if (!file_exists($encrypted_file)) {
//         throw new Exception("Fichier de sauvegarde non trouvé sur le serveur.");
//     }

//     // Lecture et déchiffrement
//     $encrypted_data = file_get_contents($encrypted_file);

//     $decrypted_data = openssl_decrypt(
//         $encrypted_data,
//         $algorithm,
//         $key,
//         OPENSSL_RAW_DATA,
//         $iv
//     );

//     if ($decrypted_data === false) {
//         throw new Exception("Échec du déchiffrement. Vérifiez la clé.");
//     }

//     // Décompression si nécessaire
//     if ($compression) {
//         $decrypted_data = gzuncompress($decrypted_data);
//         if ($decrypted_data === false) {
//             throw new Exception("Erreur lors de la décompression.");
//         }
//     }

//     // Restauration ou téléchargement
//     if (pathinfo($original_name, PATHINFO_EXTENSION) === "sql") {
//         // Restauration base de données
//         $temp_file = $upload_dir . "restore_" . uniqid() . ".sql";
//         file_put_contents($temp_file, $decrypted_data);

//         // Remplace les identifiants avec ceux de ta configuration
//         $command = "mysql -u root -p'' backup_system < $temp_file";
//         shell_exec($command);

//         unlink($temp_file); // Nettoyage

//         logAction('RESTORE', $backup_id, 'success');

//         echo json_encode([
//             'status' => 'success',
//             'message' => 'Base de données restaurée avec succès.'
//         ]);
//     } else {
//         // Téléchargement d’un fichier normal
//         $restored_path = $upload_dir . "restored_" . $original_name;
//         file_put_contents($restored_path, $decrypted_data);

//         logAction('RESTORE', $backup_id, 'success');

//         echo json_encode([
//             'status' => 'success',
//             'message' => 'Fichier restauré avec succès.',
//             'file_path' => $restored_path
//         ]);
//     }

// } catch (Exception $e) {
//     logAction('RESTORE', isset($backup_id) ? $backup_id : null, 'error', $e->getMessage());

//     http_response_code(400);
//     echo json_encode([
//         'status' => 'error',
//         'message' => $e->getMessage()
//     ]);
// }
?>
