<?php 
include 'db.php'; 
$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        $sql = "INSERT INTO contacto (correo, nombre, asunto, comentario) VALUES (?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $_POST['correo'], 
            $_POST['nombre'], 
            $_POST['asunto'], 
            $_POST['comentario']
        ]);
        $mensaje = "<div class='alert alert-success rounded-4 shadow-sm border-0 animar-entrada'>¡Mensaje enviado y guardado con éxito!</div>";
    } catch (PDOException $e) {
        $mensaje = "<div class='alert alert-danger rounded-4 shadow-sm border-0'>Error al guardar: " . $e->getMessage() . "</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" type="image/png" href="resources/favicon.ico"/>
    <link rel="stylesheet" href="resources/style.css">
    <title>VUK - Contacto</title>

    <style>
        body {
            background-color: #f4f7f6;
            box-sizing: border-box;
            margin: 0;
            padding-bottom: 50px;
        }

        .navbar {
            border-radius: 20px;
            margin-top: 20px;
        }

        .card-contacto {
            border: none;
            border-radius: 25px;
            background: #ffffff;
        }

        .form-control {
            border-radius: 12px;
            padding: 12px;
            border: 1px solid #dee2e6;
        }

        .form-control:focus {
            box-shadow: 0 0 0 0.25rem rgba(10, 65, 117, 0.1);
            border-color: #0a4175;
        }

        .btn-outline-success {
            color: #0a4175;
            border-color: #0a4175;
            border-radius: 15px;
            transition: all 0.3s ease;
        }

        .btn-outline-success:hover {
            background-color: #0a4175;
            border-color: #0a4175;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(10, 65, 117, 0.2);
        }
    </style>
</head>

<body class="container">

    <header class="vuk-animacion">
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4 shadow-lg p-3">
            <div class="container-fluid">
                <a class="navbar-brand d-flex align-items-center" href="index.php">
                    <img src="resources/favicon.ico" alt="Logo" width="30" height="30" class="me-2">
                    <span class="fw-bold">VUK</span>
                </a>
                <div class="navbar-nav ms-auto fw-bold">
                    <a class="nav-link" href="index.php">Libros</a>
                    <a class="nav-link" href="autores.php">Autores</a>
                    <a class="nav-link active" href="contacto.php">Contacto</a>
                </div>
            </div>
        </nav>
    </header>

    <main class="vuk-animacion retraso-1">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <h1 class="display-5 fw-bold mb-4 text-dark text-center">Formulario de Contacto</h1>
                
                <?php echo $mensaje; ?>

                <div class="card card-contacto shadow p-4 p-md-5 mt-2">
                    <form method="POST">
                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="fw-bold mb-2">Nombre:</label>
                                <input type="text" name="nombre" class="form-control" placeholder="Tu nombre completo" required>
                            </div>
                            <div class="col-md-6 mb-4">
                                <label class="fw-bold mb-2">Correo Electrónico:</label>
                                <input type="email" name="correo" class="form-control" placeholder="ejemplo@correo.com" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="fw-bold mb-2">Asunto:</label>
                            <input type="text" name="asunto" class="form-control" placeholder="¿En qué podemos ayudarte?" required>
                        </div>

                        <div class="mb-4">
                            <label class="fw-bold mb-2">Comentario:</label>
                            <textarea name="comentario" class="form-control" rows="4" placeholder="Escribe tu mensaje aquí..." required></textarea>
                        </div>

                        <div class="text-center mt-2">
                            <button type="submit" class="btn btn-outline-success btn-lg fw-bold px-5 py-3">
                                Enviar Mensaje
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>