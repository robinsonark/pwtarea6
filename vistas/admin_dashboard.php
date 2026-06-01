<?php
session_start();
require_once '../includes/conexion.php';

if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] != 1) {
    header("Location: ../index.php?error=acceso");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'add') {
    try {
        $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role_id) VALUES (?, ?, ?, ?)");
        $stmt->execute([$_POST['name'], $_POST['email'], $_POST['password'], $_POST['role_id']]);
        $mensaje = "Usuario agregado correctamente.";
    } catch(PDOException $e) {
        $error = "Error: El correo ya existe o hubo un fallo.";
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'delete') {
    try {
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$_POST['user_id']]);
        $mensaje = "Usuario eliminado del sistema.";
    } catch(PDOException $e) {
        $error = "No se puede eliminar. Tiene registros asociados.";
    }
}

$usuarios = $pdo->query("SELECT u.id, u.name, u.email, u.password, r.name as rol FROM users u JOIN roles r ON u.role_id = r.id ORDER BY u.id DESC")->fetchAll();
$roles = $pdo->query("SELECT * FROM roles")->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Admin - Grand Hotel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<nav class="navbar navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="#">Grand Hotel - Administración</a>
        <div class="d-flex text-white align-items-center">
            <span class="me-3">Admin: <?php echo $_SESSION['username']; ?></span>
            <a href="../logout.php" class="btn btn-outline-light btn-sm">Salir</a>
        </div>
    </div>
</nav>

<div class="container">
    <?php if(isset($mensaje)) echo "<div class='alert alert-success'>$mensaje</div>"; ?>
    <?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

    <div class="row">
        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-header bg-dark text-white fw-bold">Nuevo Usuario</div>
                <div class="card-body">
                    <form method="POST">
                        <input type="hidden" name="action" value="add">
                        <input type="text" name="name" class="form-control mb-2" placeholder="Nombre completo" required>
                        <input type="email" name="email" class="form-control mb-2" placeholder="Correo electrónico" required>
                        <input type="text" name="password" class="form-control mb-2" placeholder="Contraseña" required>
                        <select name="role_id" class="form-select mb-3" required>
                            <option value="" disabled selected>-- Selecciona un Rol --</option>
                            <?php foreach($roles as $r): ?>
                                <option value="<?php echo $r['id']; ?>"><?php echo $r['name']; ?></option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit" class="btn btn-dark w-100">Guardar Usuario</button>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-md-8">
            <div class="card">
                <div class="card-body p-0">
                    <table class="table table-striped table-hover m-0">
                        <thead>
                            <tr><th>ID</th><th>Nombre</th><th>Correo</th><th>Clave</th><th>Rol</th><th>Acción</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach($usuarios as $u): ?>
                            <tr>
                                <td><?php echo $u['id']; ?></td>
                                <td><?php echo $u['name']; ?></td>
                                <td><?php echo $u['email']; ?></td>
                                <td class="text-muted"><?php echo $u['password']; ?></td>
                                <td><span class="badge bg-secondary"><?php echo $u['rol']; ?></span></td>
                                <td>
                                    <form method="POST" class="m-0">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="user_id" value="<?php echo $u['id']; ?>">
                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar a este usuario?');">Eliminar</button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>