<?php
require_once '../includes/db_connect.php';
require_once 'logger.php';

// Configuration
$upload_dir = "../backups/";
$allowed_types = [
    'application/pdf', 
    'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', // Word
    'application/vnd.ms-excel', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', // Excel
    'text/plain', 
    'image/jpeg', 'image/png', 'image/gif', // Images
    'video/mp4', 'video/x-msvideo', 'video/x-matroska', // Vidéos
    'audio/mpeg', 'audio/wav' // Audio
];

try {
    // Vérification du formulaire
    if (empty($_POST['encryption_key'])) {
        throw new Exception("La clé de chiffrement est requise");
    }

    $key = $_POST['encryption_key'];
    $compression = isset($_POST['compression']);
    $backup_db = isset($_POST['backup_db']); // Vérifier si l'utilisateur veut sauvegarder la base de données

    // Génération d'un ID unique
    $backup_id = uniqid();
    $iv = openssl_random_pseudo_bytes(16); // IV 128 bits pour AES

    // Initialisation des variables
    $original_name = "";
    $encrypted = "";

    if (!$backup_db && isset($_FILES['file'])) {
        // ==== SAUVEGARDE D'UN FICHIER ====
        $file = $_FILES['file'];

        // Vérification du type MIME
        if (!in_array($file['type'], $allowed_types)) {
            throw new Exception("Type de fichier non autorisé : " . $file['type']);
        }

        // Lecture du fichier
        $data = file_get_contents($file['tmp_name']);
        $original_name = $file['name'];

        // Compression si activée
        if ($compression) {
            $data = gzcompress($data, 9);
        }

        // Chiffrement AES-256-CBC
        $encrypted = openssl_encrypt(
            $data,
            'aes-256-cbc',
            $key,
            OPENSSL_RAW_DATA,
            $iv
        );

    } elseif ($backup_db) {
        // ==== SAUVEGARDE DE LA BASE DE DONNÉES ====
        $original_name = "backup_" . date("Y-m-d_H-i-s") . ".sql";
        $backup_file = "../backups/temp_backup.sql";

        // Exporter la base de données
        //  Remplacer mot_de_passe et nom_de_la_base dans mysqldump

       //Remplace "mot_de_passe" par ton vrai mot de passe MySQL.

       //Remplace "nom_de_la_base" par le nom de ta base de données.
       
        $command = "mysqldump -u root -p'' backup_system> $backup_file";
        shell_exec($command);

        if (!file_exists($backup_file)) {
            throw new Exception("Erreur lors de l'exportation de la base de données");
        }

        // Lire le contenu du dump SQL
        $data = file_get_contents($backup_file);
        unlink($backup_file); // Supprimer le fichier temporaire

        // Compression si activée
        if ($compression) {
            $data = gzcompress($data, 9);
        }

        // Chiffrement AES-256-CBC
        $encrypted = openssl_encrypt(
            $data,
            'aes-256-cbc',
            $key,
            OPENSSL_RAW_DATA,
            $iv
        );
    } else {
        throw new Exception("Aucune option de sauvegarde sélectionnée");
    }

    // Sauvegarde du fichier chiffré
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    $filename = $backup_id . ".enc";
    file_put_contents($upload_dir . $filename, $encrypted);

    // Enregistrement dans la base de données
    $algorithm = 'aes-256-cbc';
    $encoded_iv = base64_encode($iv);

    $stmt = $conn->prepare("INSERT INTO backups (id, original_name, algorithm, iv, compression) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $backup_id, $original_name, $algorithm, $encoded_iv, $compression);
    $stmt->execute();

    // Log succès
    logAction('BACKUP', $backup_id, 'success');

    // Réponse utilisateur
    echo json_encode([
        'status' => 'success',
        'message' => 'Sauvegarde réussie',
        'backup_id' => $backup_id
    ]);

} catch (Exception $e) {
    // Log erreur
    logAction('BACKUP', isset($backup_id) ? $backup_id : null, 'error', $e->getMessage());

    http_response_code(400);
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage()
    ]);
}
?>
