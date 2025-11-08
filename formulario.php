<?php
session_start(); // Asegúrate de que esto esté al principio del archivo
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
    <!-- Barra de Navegación -->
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
                    <li class="nav-item">
                        <a class="nav-link active" href="index.html#Inicio">
                            <i class="fas fa-home"></i> Inicio
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link mx-3" href="index.html#categorias" id="Colección">
                            <i class="fas fa-tshirt"></i> Colección
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link mx-3" href="index.html#nosotros">
                            <i class="fas fa-users"></i> Nosotros
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link mx-3" href="formulario.php">
                            <i class="fas fa-envelope"></i> Contáctanos
                        </a>
                    </li>
                    <a class="nav-link mx-3" href="blog.html">
                        <i class="fas fa-pen-nib"></i> Blog Empresarial
                    </a>
                    </li>
                    <!-- Botón de idioma -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle mx-3" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-globe"></i> Idioma
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                            <li><a class="dropdown-item" href="index.html"><i class="fas fa-flag"></i> Español</a></li>
                            <li><a class="dropdown-item" href="indexING.html"><i class="fas fa-flag-usa"></i> Inglés</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Widget de accesibilidad -->
    <div class="accessibility-widget">
        <button class="btn btn-sm btn-primary" onclick="toggleAccessibility()">Accesibilidad</button>
    </div>

    <!-- Sección de Contacto -->
    <section class="contact-section py-5 mt-5">
        <div class="container">
            <div class="row g-0 shadow-lg">
                <!-- Columna de la Imagen -->
                <div class="col-md-6">
                    <img src="img/compras3.jpg" class="img-fluid h-100" alt="Imagen de moda" style="object-fit: cover;">
                </div>
                <!-- Columna del Formulario -->
                <div class="col-md-6 bg-white p-5">
                    <h2 class="text-center mb-4">Contáctanos</h2>
                    <p class="text-center mb-4">¿Tienes alguna pregunta? ¡Estamos aquí para ayudarte!</p>

                    <!-- Mostrar mensaje de sesión si existe -->
                    <?php
                    if (isset($_SESSION['mensaje'])) {
                        $mensaje = $_SESSION['mensaje'];
                        echo '<div class="alert alert-' . $mensaje['tipo'] . ' alert-dismissible fade show" role="alert">';
                        echo $mensaje['texto'];
                        echo '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>';
                        echo '</div>';

                        // Limpiar el mensaje de la sesión
                        unset($_SESSION['mensaje']);
                    }
                    ?>

                    <!-- Formulario de contacto -->
                    <form id="formularioContacto" action="procesarFormulario.php" method="POST">
                        <div class="mb-3">
                            <label for="nombre" class="form-label">Nombre</label>
                            <input type="text" class="form-control" id="nombre" name="nombre" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Correo Electrónico</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                        <div class="mb-3">
                            <label for="telefono" class="form-label">Teléfono</label>
                            <input type="tel" class="form-control" id="telefono" name="telefono">
                        </div>
                        <div class="mb-3">
                            <label for="mensaje" class="form-label">Mensaje</label>
                            <textarea class="form-control" id="mensaje" name="mensaje" rows="4" required></textarea>
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg">Enviar</button>
                        </div>
                        <div class="d-grid mt-3">
                            <a href="tablaRespuestas.php" class="btn btn-success btn-lg">Mostrar Tabla de Registros</a>
                        </div>
                    </form>                    
                </div>
            </div>
        </div>
    </section>

    <!-- Pie de página -->
    <footer class="bg-dark text-white py-4">
        <div class="container text-center">
            <p>&copy; Daniel's Fashion. Todos los derechos reservados.</p>
            <p>Síguenos en:
                <a href="https://www.instagram.com/urbanshop1992/?hl=es" class="text-white mx-2">
                    <i class="fab fa-instagram"></i>
                </a>
                <a href="https://www.facebook.com/?locale=es_LA" class="text-white mx-2">
                    <i class="fab fa-facebook"></i>
                </a>
            </p>
            <p>
                <a href="https://wa.me/7771548473" class="text-white mx-2">
                    <i class="fab fa-whatsapp"></i> WhatsApp: 7771548473
                </a>
            </p>
        </div>
    </footer>

    <!-- Bootstrap JS y dependencias -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
    <script>
        // Función para cambiar la accesibilidad (puedes personalizarla según lo que necesites)
        function toggleAccessibility() {
            document.body.classList.toggle('high-contrast');
        }
    </script>
</body>
</html>
