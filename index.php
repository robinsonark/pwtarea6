<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Grand Hotel | Reserva Exclusiva</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body style="background-color: #fdfdfd;">

<div class="container-fluid p-0">
    <div class="bg-dark text-white p-5 text-center" style="background: linear-gradient(rgba(10,25,47,0.8), rgba(10,25,47,0.8)), url('https://images.unsplash.com/photo-1542314831-c53cd3816002?q=80&w=1920'); background-size: cover; height: 400px; display: flex; flex-direction: column; justify-content: center;">
        <h1 class="display-3 text-gold" style="color:#c5a059">GRAND HOTEL</h1>
        <p class="lead">Excelencia y confort en cada detalle</p>
    </div>

    <div class="row justify-content-center mt-n5">
        <div class="col-md-4">
            <div class="card p-4 shadow-lg">
                <h4 class="text-center mb-4">Acceso de Personal y Huéspedes</h4>
                <form action="login.php" method="POST">
                    <input type="email" name="email" class="form-control mb-3" placeholder="Correo electrónico" required>
                    <input type="password" name="password" class="form-control mb-3" placeholder="Contraseña" required>
                    <button type="submit" class="btn btn-primary w-100">INGRESAR</button>
                </form>
            </div>
        </div>
    </div>
</div>

</body>
</html>