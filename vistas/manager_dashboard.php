<?php
session_start();
require_once '../includes/conexion.php';

if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] != 2) {
    header("Location: ../index.php?error=acceso");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'add_room') {
    try {
        $stmt = $pdo->prepare("INSERT INTO rooms (room_number, room_type, room_price, is_available) VALUES (?, ?, ?, TRUE)");
        $stmt->execute([$_POST['room_number'], $_POST['room_type'], $_POST['room_price']]);
        $mensaje = "Habitación #" . $_POST['room_number'] . " añadida al inventario.";
    } catch(PDOException $e) {
        $error = "Error: El número de habitación podría estar duplicado.";
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'delete_room') {
    try {
        $stmt = $pdo->prepare("DELETE FROM rooms WHERE id = ?");
        $stmt->execute([$_POST['room_id']]);
        $mensaje = "Habitación eliminada del sistema.";
    } catch(PDOException $e) {
        $error = "No se puede eliminar esta habitación (tiene reservas activas).";
    }
}

$habitaciones = $pdo->query("SELECT * FROM rooms ORDER BY room_number ASC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gerencia - Grand Hotel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<nav class="navbar navbar-dark bg-success mb-4">
    <div class="container">
        <a class="navbar-brand" href="#">Grand Hotel - Gerencia</a>
        <div class="d-flex text-white align-items-center">
            <span class="me-3">Gerente: <?php echo $_SESSION['username']; ?></span>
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
                <div class="card-header bg-success text-white fw-bold">Añadir Habitación</div>
                <div class="card-body">
                    <form method="POST">
                        <input type="hidden" name="action" value="add_room">
                        <label class="form-label small">Número de Habitación</label>
                        <input type="number" name="room_number" class="form-control mb-2" required>
                        <label class="form-label small">Tipo (Standard, Double, Suite...)</label>
                        <input type="text" name="room_type" class="form-control mb-2" required>
                        <label class="form-label small">Precio por Noche ($)</label>
                        <input type="number" step="0.01" name="room_price" class="form-control mb-3" required>
                        <button type="submit" class="btn btn-success w-100">Guardar Habitación</button>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-white fw-bold">Inventario Actual y Estado</div>
                <div class="card-body p-0">
                    <table class="table table-striped table-hover m-0 text-center">
                        <thead>
                            <tr><th># Habitación</th><th>Tipo</th><th>Precio ($)</th><th>Estado</th><th>Acción</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach($habitaciones as $h): ?>
                            <tr>
                                <td class="fw-bold"><?php echo $h['room_number']; ?></td>
                                <td><?php echo $h['room_type']; ?></td>
                                <td class="text-success fw-bold">$<?php echo number_format($h['room_price'], 2); ?></td>
                                <td>
                                    <?php if($h['is_available']): ?>
                                        <span class="badge bg-primary">Disponible</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger">Ocupada</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <form method="POST" class="m-0">
                                        <input type="hidden" name="action" value="delete_room">
                                        <input type="hidden" name="room_id" value="<?php echo $h['id']; ?>">
                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Borrar esta habitación?');">Quitar</button>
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