<?php
session_start();

// Log activity before logout
if (isset($_SESSION['user_id'])) {
    require_once 'config/database.php';
    
    $user_id = $_SESSION['user_id'];
    $sql = "INSERT INTO activity_logs (user_id, activity_type, description) 
            VALUES ($user_id, 'logout', 'User logout dari sistem')";
    execute($sql);
}

// Destroy session
session_destroy();

// Redirect to login
header('Location: index.php');
exit;
?>