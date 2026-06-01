<?php
session_start();
require_once '../includes/conexion.php';

if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] != 4) {
    header("Location: ../index.php?error=acceso");
    exit();
}

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'book') {
    $room_id = $_POST['room_id'];
    $check_in = $_POST['check_in_date'];
    $check_out = $_POST['check_out_date'];
    $today = date('Y-m-d'); 

    if ($check_out <= $check_in) {
        $error = "La fecha de salida debe ser posterior a la fecha de entrada.";
    } else {
        try {
            $pdo->beginTransaction();
            $stmt = $pdo->prepare("INSERT INTO bookings (user_id, room_id, booking_date, check_in_date, check_out_date) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$user_id, $room_id, $today, $check_in, $check_out]);
            
            $stmt_update = $pdo->prepare("UPDATE rooms SET is_available = FALSE WHERE id = ?");
            $stmt_update->execute([$room_id]);
            
            $pdo->commit(); 
            $mensaje = "¡Reserva confirmada con éxito! Te esperamos.";
        } catch (PDOException $e) {
            $pdo->rollBack(); 
            $error = "Error al procesar la reserva.";
        }
    }
}

$habitaciones = $pdo->query("SELECT * FROM rooms WHERE is_available = TRUE ORDER BY room_price ASC")->fetchAll();

$stmt_reservas = $pdo->prepare("
    SELECT b.id, r.room_number, r.room_type, r.room_price, b.check_in_date, b.check_out_date,
           DATEDIFF(b.check_out_date, b.check_in_date) AS noches
    FROM bookings b 
    JOIN rooms r ON b.room_id = r.id 
    WHERE b.user_id = ? 
    ORDER BY b.check_in_date ASC
");
$stmt_reservas->execute([$user_id]);
$mis_reservas = $stmt_reservas->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Cliente - Grand Hotel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<nav class="navbar navbar-dark bg-primary mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">Grand Hotel</a>
        <div class="d-flex text-white align-items-center">
            <span class="me-3">Cliente: <strong><?php echo $_SESSION['username']; ?></strong></span>
            <a href="../logout.php" class="btn btn-outline-light btn-sm">Salir</a>
        </div>
    </div>
</nav>

<div class="container">
    <?php if(isset($mensaje)) echo "<div class='alert alert-success fw-bold'>$mensaje</div>"; ?>
    <?php if(isset($error)) echo "<div class='alert alert-danger fw-bold'>$error</div>"; ?>

    <div class="row">
        <div class="col-md-7">
            <h4 class="mb-3 text-primary fw-bold">Habitaciones Disponibles</h4>
            <div class="row">
                <?php if(count($habitaciones) > 0): ?>
                    <?php foreach($habitaciones as $h): ?>
                    <div class="col-md-6 mb-4">
                        <div class="card h-100">
                            <div class="card-body">
                                <h5 class="card-title fw-bold text-dark">Habitación <?php echo $h['room_number']; ?></h5>
                                <h6 class="card-subtitle mb-2 text-muted">Tipo: <?php echo $h['room_type']; ?></h6>
                                <h4 class="text-success fw-bold my-3">$<?php echo number_format($h['room_price'], 2); ?> <span class="fs-6 text-muted fw-normal">/ noche</span></h4>
                                
                                <form method="POST" class="mt-3">
                                    <input type="hidden" name="action" value="book">
                                    <input type="hidden" name="room_id" value="<?php echo $h['id']; ?>">
                                    <div class="mb-2">
                                        <label class="small text-muted">Fecha Entrada</label>
                                        <input type="date" name="check_in_date" class="form-control form-control-sm" required min="<?php echo date('Y-m-d'); ?>">
                                    </div>
                                    <div class="mb-3">
                                        <label class="small text-muted">Fecha Salida</label>
                                        <input type="date" name="check_out_date" class="form-control form-control-sm" required min="<?php echo date('Y-m-d'); ?>">
                                    </div>
                                    <button type="submit" class="btn btn-primary w-100 btn-sm fw-bold">Reservar Ahora</button>
                                </form>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12"><div class="alert alert-warning">No hay habitaciones disponibles.</div></div>
                <?php endif; ?>
            </div>
        </div>

        <div class="col-md-5">
            <h4 class="mb-3 text-secondary fw-bold">Mis Reservas</h4>
            <div class="card">
                <ul class="list-group list-group-flush">
                    <?php if(count($mis_reservas) > 0): ?>
                        <?php foreach($mis_reservas as $reserva): 
                            $total = $reserva['room_price'] * $reserva['noches'];
                        ?>
                            <li class="list-group-item py-3">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <h6 class="fw-bold m-0">Hab. <?php echo $reserva['room_number']; ?> <span class="badge bg-secondary ms-1"><?php echo $reserva['room_type']; ?></span></h6>
                                    <span class="text-success fw-bold fs-5">Total: $<?php echo number_format($total, 2); ?></span>
                                </div>
                                <p class="mb-0 small text-muted">
                                    <strong>Del:</strong> <?php echo date('d/m/Y', strtotime($reserva['check_in_date'])); ?> 
                                    <strong>Al:</strong> <?php echo date('d/m/Y', strtotime($reserva['check_out_date'])); ?>
                                    <br><span class="text-info">(Estadía de <?php echo $reserva['noches']; ?> noche/s)</span>
                                </p>
                            </li>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <li class="list-group-item text-center py-4 text-muted">Aún no tienes reservaciones.</li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </div>
</div>
</body>
</html>