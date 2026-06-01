<?php
session_start();
require_once '../includes/conexion.php';

if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] != 5) {
    header("Location: ../index.php?error=acceso");
    exit();
}

$supplier_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'add_supply') {
    try {
        $stmt = $pdo->prepare("INSERT INTO supplies (name, quantity, price, supplier_id) VALUES (?, ?, ?, ?)");
        $stmt->execute([$_POST['name'], $_POST['quantity'], $_POST['price'], $supplier_id]);
        $mensaje = "Oferta registrada exitosamente.";
    } catch(PDOException $e) {
        $error = "Error al registrar el suministro.";
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'delete_supply') {
    try {
        $stmt = $pdo->prepare("DELETE FROM supplies WHERE id = ? AND supplier_id = ?");
        $stmt->execute([$_POST['supply_id'], $supplier_id]);
        $mensaje = "Oferta retirada del sistema.";
    } catch(PDOException $e) {
        $error = "Error al eliminar el suministro.";
    }
}

$stmt_supplies = $pdo->prepare("SELECT * FROM supplies WHERE supplier_id = ? ORDER BY id DESC");
$stmt_supplies->execute([$supplier_id]);
$suministros = $stmt_supplies->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Proveedores - Grand Hotel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<nav class="navbar navbar-dark bg-secondary mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">Grand Hotel - Logística</a>
        <div class="d-flex text-white align-items-center">
            <span class="me-3">Proveedor: <strong><?php echo $_SESSION['username']; ?></strong></span>
            <a href="../logout.php" class="btn btn-dark btn-sm">Salir</a>
        </div>
    </div>
</nav>

<div class="container">
    <?php if(isset($mensaje)) echo "<div class='alert alert-success fw-bold'>$mensaje</div>"; ?>
    <?php if(isset($error)) echo "<div class='alert alert-danger fw-bold'>$error</div>"; ?>

    <div class="row">
        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-header bg-dark text-white fw-bold">Ofertar Suministros</div>
                <div class="card-body">
                    <form method="POST">
                        <input type="hidden" name="action" value="add_supply">
                        
                        <div class="mb-3">
                            <label class="form-label small text-muted">Catálogo de Artículos</label>
                            <select name="name" class="form-select form-select-sm" required>
                                <option value="" disabled selected>-- Elige un producto --</option>
                                <optgroup label="Blancos y Lavandería">
                                    <option value="Juego de Sábanas (Algodón 100%)">Juego de Sábanas</option>
                                    <option value="Toallas de Baño (Premium)">Toallas de Baño</option>
                                    <option value="Batas de Baño">Batas de Baño</option>
                                </optgroup>
                                <optgroup label="Aseo y Cuidado Personal">
                                    <option value="Jabón de Tocador (Caja x100)">Jabón (Caja x100)</option>
                                    <option value="Shampoo/Acondicionador (Galón)">Shampoo/Acond. (Galón)</option>
                                    <option value="Papel Higiénico (Fardo x48)">Papel Higiénico (Fardo)</option>
                                </optgroup>
                                <optgroup label="Alimentos y Bebidas">
                                    <option value="Botellas de Agua (Pack x24)">Agua (Pack x24)</option>
                                    <option value="Café en Grano (Saco 5kg)">Café en Grano (5kg)</option>
                                    <option value="Suministros Desayuno (Lote)">Desayunos (Lote)</option>
                                </optgroup>
                            </select>
                        </div>
                        
                        <div class="row mb-4">
                            <div class="col-6">
                                <label class="form-label small text-muted">Cantidad</label>
                                <input type="number" name="quantity" class="form-control form-control-sm" required min="1">
                            </div>
                            <div class="col-6">
                                <label class="form-label small text-muted">Precio c/u ($)</label>
                                <input type="number" step="0.01" name="price" class="form-control form-control-sm" required min="0.01">
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-dark w-100 fw-bold">Registrar Oferta</button>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-white fw-bold text-secondary">Mis Artículos Ofertados al Hotel</div>
                <div class="card-body p-0">
                    <table class="table table-striped table-hover m-0 text-center align-middle">
                        <thead>
                            <tr><th>Artículo</th><th>Cant.</th><th>P. Unitario</th><th>Valor Total</th><th>Acción</th></tr>
                        </thead>
                        <tbody>
                            <?php if(count($suministros) > 0): ?>
                                <?php foreach($suministros as $s): 
                                    $total_oferta = $s['quantity'] * $s['price'];
                                ?>
                                <tr>
                                    <td class="fw-bold text-dark text-start ps-3"><?php echo $s['name']; ?></td>
                                    <td><span class="badge bg-secondary fs-6"><?php echo $s['quantity']; ?></span></td>
                                    <td class="text-success">$<?php echo number_format($s['price'], 2); ?></td>
                                    <td class="text-primary fw-bold">$<?php echo number_format($total_oferta, 2); ?></td>
                                    <td>
                                        <form method="POST" class="m-0">
                                            <input type="hidden" name="action" value="delete_supply">
                                            <input type="hidden" name="supply_id" value="<?php echo $s['id']; ?>">
                                            <button type="submit" class="btn btn-outline-danger btn-sm fw-bold" onclick="return confirm('¿Retirar oferta?');">Retirar</button>
                                        </form>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="5" class="py-4 text-muted">Aún no has ofertado suministros.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>