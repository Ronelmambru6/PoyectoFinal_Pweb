<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" type="image/png" href="resources/favicon.ico"/>
    <link rel="stylesheet" href="resources/style.css">
    <title>VUK - Autores</title>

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

        
        .list-group-item {
            transition: all 0.2s ease;
        }

        .list-group-item:hover {
            transform: translateX(5px); 
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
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
                    <a class="nav-link active" href="autores.php">Autores</a>
                    <a class="nav-link" href="contacto.php">Contacto</a>
                </div>
            </div>
        </nav>
    </header>

    <main class="vuk-animacion retraso-1">
        <h1 class="fw-bold mb-4 text-dark">Nuestros Autores</h1>
        
        <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
            <ol class="list-group list-group-numbered list-group-flush fs-5">
                <?php
                try {
                    $stmt = $pdo->query("SELECT nombre, apellido FROM autores");
                    $autores = $stmt->fetchAll();
                    foreach ($autores as $autor): ?>
                        <li class="list-group-item p-3">
                            <?php echo htmlspecialchars($autor['nombre'] . " " . $autor['apellido']); ?>
                        </li>
                    <?php endforeach; 
                } catch (PDOException $e) {
                    echo "<div class='alert alert-danger m-3'>Error: " . $e->getMessage() . "</div>";
                }
                ?>
            </ol>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>