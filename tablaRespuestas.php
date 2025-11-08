<?php
include 'conex.php'; // Incluir la conexión

// Obtener los registros de la base de datos
$query = "SELECT * FROM mensajes"; // Consulta para obtener todos los mensajes
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contáctanos - Daniel's Fashion</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&family=Playfair+Display:wght@700&family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="index.html">
                <img src="img/logo1.png" alt="Logo" height="50" class="me-2">
            </a>    
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto gap-3">
                    <li class="nav-item"><a class="nav-link active" href="index.html#Inicio"><i class="fas fa-home"></i> Inicio</a></li>
                    <li class="nav-item"><a class="nav-link mx-3" href="index.html#categorias"><i class="fas fa-tshirt"></i> Colección</a></li>
                    <li class="nav-item"><a class="nav-link mx-3" href="index.html#nosotros"><i class="fas fa-users"></i> Nosotros</a></li>
                    <li class="nav-item"><a class="nav-link mx-3" href="formulario.php"><i class="fas fa-envelope"></i> Contáctanos</a></li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle mx-3" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown"><i class="fas fa-globe"></i> Idioma</a>
                        <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                            <li><a class="dropdown-item" href="index.html"><i class="fas fa-flag"></i> Español</a></li>
                            <li><a class="dropdown-item" href="indexING.html"><i class="fas fa-flag-usa"></i> Inglés</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <section class="contact-section py-5 mt-5">
        <div class="container">
            <div class="row g-0 shadow-lg">
                <div class="col-md-6">
                    <img src="img/compras3.jpg" class="img-fluid h-100" alt="Imagen de moda" style="object-fit: cover;">
                </div>
                <div class="col-md-6 bg-white p-5">
                    <h2 class="text-center mb-4">Registros de Contacto</h2>
                    <p class="text-center mb-4">Aquí están los registros de los mensajes enviados:</p>
                    
                    <div id="tablaDatos" class="mt-4">
                        <h3 class="text-center">Datos del Formulario</h3>
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Nombre</th>
                                    <th>Email</th>
                                    <th>Teléfono</th>
                                    <th>Mensaje</th>
                                </tr>
                            </thead>
                            <tbody id="tbodyDatos">
                                <?php
                                if ($result->num_rows > 0) {
                                    while ($row = $result->fetch_assoc()) {
                                        echo "<tr>";
                                        echo "<td>" . htmlspecialchars($row['nombre']) . "</td>";
                                        echo "<td>" . htmlspecialchars($row['email']) . "</td>";
                                        echo "<td>" . htmlspecialchars($row['telefono']) . "</td>";
                                        echo "<td>" . htmlspecialchars($row['mensaje']) . "</td>";
                                        echo "</tr>";
                                    }
                                } else {
                                    echo "<tr><td colspan='4' class='text-center'>No hay mensajes registrados.</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="d-grid mt-3">
                            <a href="formulario.php" class="btn btn-success btn-lg">Regresar</a>
                        </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="bg-dark text-white py-4">
        <div class="container text-center">
            <p>&copy; Daniel's Fashion. Todos los derechos reservados.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
</body>
</html>
