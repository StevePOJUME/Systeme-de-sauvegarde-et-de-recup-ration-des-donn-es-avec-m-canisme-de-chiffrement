<?php
require_once '../includes/db_connect.php';
require_once 'logger.php';

$upload_dir = "../backups/";
$current_date = new DateTime();

try {
    // Récupérer les fichiers à sauvegarder en fonction de la fréquence
    $stmt = $conn->prepare("SELECT * FROM backups");
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $backup_id = $row['id'];
        $original_name = $row['original_name'];
        $frequency = $row['frequency'];
        $compression = $row['compression'];
        $iv = base64_decode($row['iv']);

        // Déterminer la dernière sauvegarde
        $last_backup_date = new DateTime($row['created_at']);

        // Vérifier si une nouvelle sauvegarde doit être créée
        $should_backup = false;
        if ($frequency === "quotidienne" && $last_backup_date->diff($current_date)->days >= 1) {
            $should_backup = true;
        } elseif ($frequency === "hebdomadaire" && $last_backup_date->diff($current_date)->days >= 7) {
            $should_backup = true;
        } elseif ($frequency === "mensuelle" && $last_backup_date->diff($current_date)->days >= 30) {
            $should_backup = true;
        }

        if ($should_backup) {
            // Lire le fichier original
            $original_path = $upload_dir . $backup_id . ".enc"; 
            if (!file_exists($original_path)) {
                continue;
            }
            $data = file_get_contents($original_path);

            // Compression si activée
            if ($compression) {
                $data = gzcompress($data, 9);
            }

            // Chiffrement
            $key = "votre_clé_secrète"; // À récupérer de manière sécurisée
            $encrypted = openssl_encrypt($data, 'aes-256-cbc', $key, OPENSSL_RAW_DATA, $iv);

            // Nouveau fichier
            $new_backup_id = uniqid();
            $new_filename = $new_backup_id . ".enc";
            file_put_contents($upload_dir . $new_filename, $encrypted);

            // Mise à jour de la base de données avec la nouvelle sauvegarde
            $stmt2 = $conn->prepare("INSERT INTO backups (id, original_name, algorithm, iv, frequency, compression, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())");
            $algorithm = 'aes-256-cbc';
            $stmt2->bind_param("ssssss", $new_backup_id, $original_name, $algorithm, base64_encode($iv), $frequency, $compression);
            $stmt2->execute();

            // Log succès
            logAction('AUTO_BACKUP', $new_backup_id, 'success');
        }
    }

} catch (Exception $e) {
    logAction('AUTO_BACKUP', null, 'error', $e->getMessage());
}
?>
