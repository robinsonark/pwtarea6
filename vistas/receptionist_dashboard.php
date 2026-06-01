<?php
session_start();
require_once '../includes/conexion.php';

if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] != 3) {
    header("Location: ../index.php?error=acceso");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'cancel') {
    $booking_id = $_POST['booking_id'];
    $room_id = $_POST['room_id'];

    try {
        $pdo->beginTransaction();
        $stmt_delete = $pdo->prepare("DELETE FROM bookings WHERE id = ?");
        $stmt_delete->execute([$booking_id]);
        
        $stmt_update = $pdo->prepare("UPDATE rooms SET is_available = TRUE WHERE id = ?");
        $stmt_update->execute([$room_id]);

        $pdo->commit();
        $mensaje = "Reserva cancelada correctamente.";
    } catch (PDOException $e) {
        $pdo->rollBack();
        $error = "Error al cancelar la reserva.";
    }
}

$stmt_all_bookings = $pdo->query("
    SELECT b.id as booking_id, u.name as cliente, r.id as room_id, r.room_number, r.room_price, b.check_in_date, b.check_out_date,
           DATEDIFF(b.check_out_date, b.check_in_date) AS noches
    FROM bookings b 
    JOIN users u ON b.user_id = u.id 
    JOIN rooms r ON b.room_id = r.id 
    ORDER BY b.check_in_date ASC
");
$reservas = $stmt_all_bookings->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Recepción - Grand Hotel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<nav class="navbar navbar-dark bg-info mb-4">
    <div class="container">
        <a class="navbar-brand text-white fw-bold" href="#">Grand Hotel - Recepción</a>
        <div class="d-flex text-white align-items-center">
            <span class="me-3">Recepcionista: <strong><?php echo $_SESSION['username']; ?></strong></span>
            <a href="../logout.php" class="btn btn-dark btn-sm">Salir</a>
        </div>
    </div>
</nav>

<div class="container">
    <h3 class="mb-4 text-secondary">Control General de Reservaciones</h3>

    <?php if(isset($mensaje)) echo "<div class='alert alert-success fw-bold'>$mensaje</div>"; ?>
    <?php if(isset($error)) echo "<div class='alert alert-danger fw-bold'>$error</div>"; ?>

    <div class="card">
        <div class="card-body p-0">
            <table class="table table-hover table-striped m-0 text-center align-middle">
                <thead>
                    <tr><th># Reserva</th><th>Cliente</th><th>Habitación</th><th>Fechas</th><th>Total a Cobrar</th><th>Acción</th></tr>
                </thead>
                <tbody>
                    <?php if(count($reservas) > 0): ?>
                        <?php foreach($reservas as $res): 
                            $total = $res['room_price'] * $res['noches'];
                        ?>
                        <tr>
                            <td class="fw-bold text-muted">#<?php echo $res['booking_id']; ?></td>
                            <td class="fw-bold text-primary"><?php echo $res['cliente']; ?></td>
                            <td>Hab. <?php echo $res['room_number']; ?></td>
                            <td>
                                <span class="text-success fw-bold"><?php echo date('d/m', strtotime($res['check_in_date'])); ?></span> al 
                                <span class="text-danger fw-bold"><?php echo date('d/m', strtotime($res['check_out_date'])); ?></span>
                            </td>
                            <td class="text-success fw-bold fs-5">$<?php echo number_format($total, 2); ?></td>
                            <td>
                                <form method="POST" class="m-0">
                                    <input type="hidden" name="action" value="cancel">
                                    <input type="hidden" name="booking_id" value="<?php echo $res['booking_id']; ?>">
                                    <input type="hidden" name="room_id" value="<?php echo $res['room_id']; ?>">
                                    <button type="submit" class="btn btn-warning btn-sm fw-bold text-dark" onclick="return confirm('¿Cancelar reserva?');">Cancelar</button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="6" class="py-4 text-muted">No hay reservas activas en el sistema.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>