
 
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Sucursales Don Toño</title>
 
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
 
    <style>
        .card img{
            height: 250px;
            object-fit: cover;
        }
    </style>
</head>
<body>
 
<div class="container mt-4">
 
    <h1 class="mb-4">Nuestras Sucursales</h1>
 
    <div class="row">
 
        <?php while($row = $result->fetch_assoc()) { ?>
 
            <div class="col-md-4 mb-4">
 
                <div class="card h-100 shadow-sm">
 
                    <img src="img/<?php echo $row['imagen']; ?>" class="card-img-top">
 
                    <div class="card-body">
 
                        <h5 class="card-title">
                            <?php echo $row['nombre']; ?>
                        </h5>
 
                        <p class="card-text">
                            <strong>Ubicación:</strong>
                            <?php echo $row['ubicacion']; ?>
                        </p>
 
                        <p class="card-text">
                            <?php echo $row['descripcion']; ?>
                        </p>
 
                        <a href="#" class="btn btn-primary">
                            Ver más
                        </a>
 
                    </div>
 
                </div>
 
            </div>
 
        <?php } ?>
 
    </div>
 
</div>
 
</body>
</html>