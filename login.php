<?php
session_start();
require_once 'includes/conexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (empty($email) || empty($password)) {
        header("Location: index.php?error=vacio");
        exit();
    }

    try {
        $stmt = $pdo->prepare("SELECT id, name, password, role_id FROM users WHERE email = :email");
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        
        $user = $stmt->fetch();

        // Verificamos la contraseña en texto plano (como la guardamos en el script SQL de prueba)
        if ($user && $user['password'] === $password) {
            
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['name'];
            $_SESSION['role_id'] = $user['role_id'];

            // Redirección según el rol del hotel
            switch ($user['role_id']) {
                case 1: header("Location: vistas/admin_dashboard.php"); break;
                case 2: header("Location: vistas/manager_dashboard.php"); break;
                case 3: header("Location: vistas/receptionist_dashboard.php"); break;
                case 4: header("Location: vistas/customer_dashboard.php"); break;
                case 5: header("Location: vistas/supplier_dashboard.php"); break;
            }
            exit();
        } else {
            header("Location: index.php?error=incorrecto");
            exit();
        }

    } catch (PDOException $e) {
        die("Error en el login: " . $e->getMessage());
    }
} else {
    header("Location: index.php");
    exit();
}
?>