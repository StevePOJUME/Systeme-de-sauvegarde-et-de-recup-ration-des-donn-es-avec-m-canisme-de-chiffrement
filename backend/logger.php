<?php
require_once '../includes/db_connect.php';

function logAction($action, $backup_id = null, $status = 'success', $error = null, $user_id = null, $user_agent = null, $referrer_url = null, $action_result = null, $duration = null) {
    global $conn;

    // Récupérer l'IP de l'utilisateur
    $ip = $_SERVER['REMOTE_ADDR'];

    // Limiter la taille du message d'erreur à 255 caractères
    $error = $error ? substr($error, 0, 255) : null;
    
    // Limiter la taille de l'URL de référence à 255 caractères
    $referrer_url = $referrer_url ? substr($referrer_url, 0, 255) : null;

    // Préparer la requête d'insertion avec les nouveaux champs
    $stmt = $conn->prepare("INSERT INTO logs 
                            (action_type, backup_id, user_ip, user_id, user_agent, referrer_url, status, error_message, action_result, duration, timestamp) 
                            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())");

    // Lier les paramètres à la requête préparée
    $stmt->bind_param("ssssssssss", $action, $backup_id, $ip, $user_id, $user_agent, $referrer_url, $status, $error, $action_result, $duration);

    // Exécuter la requête
    $stmt->execute();
}
?>
