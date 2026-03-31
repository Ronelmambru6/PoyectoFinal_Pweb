<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" type="image/png" href="resources/favicon.ico"/>
    <link rel="stylesheet" href="resources/style.css">
    <title>VUK - Libros</title>

    <style>
        body {
            background-color: #f4f7f6; 
            padding-bottom: 50px;
        }

        /* Estilo personalizado para las tarjetas */
        .card-libro {
            border: none;
            border-radius: 20px;
            transition: all 0.3s ease;
            background: #fff;
        }

        .card-libro:hover {
            transform: translateY(-10px); 
            box-shadow: 0 15px 30px rgba(0,0,0,0.1) !important;
        }

        .navbar {
            border-radius: 20px;
            margin-top: 20px;
        }

        .hero-section {
            padding: 40px 0;
            text-align: center;
            background: linear-gradient(135deg, #212529 0%, #343a40 100%);
            color: white;
            border-radius: 25px;
            margin-bottom: 40px;
        }

        .badge-vuk {
            background-color: #0a4175;
            border-radius: 10px;
            padding: 5px 12px;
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
                    <a class="nav-link active" href="index.php">Libros</a>
                    <a class="nav-link" href="autores.php">Autores</a>
                    <a class="nav-link" href="contacto.php">Contacto</a>
                </div>
            </div>
        </nav>

        <div class="hero-section shadow">
            <h1 class="display-1 fw-bold">VUK</h1>
            <p class="lead">Todos tus libros en un solo lugar.</p>
        </div>
    </header>
    
    <main class="vuk-animacion retraso-1">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="fw-bold text-dark">Listado de Libros Disponibles</h2>
            <span class="badge badge-vuk fs-6">Catálogo 2026</span>
        </div>

        <div class="row">
            <?php
            try {
                $stmt = $pdo->query("SELECT titulo, notas FROM titulos");
                $libros = $stmt->fetchAll();

                foreach ($libros as $libro): ?>
                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="card h-100 card-libro shadow-sm p-3">
                            <div class="card-body">
                                <div class="mb-2 text-primary fw-bold small text-uppercase">Libro</div>
                                <h5 class="card-title fw-bold mb-3"><?php echo htmlspecialchars($libro['titulo']); ?></h5>
                                <p class="card-text text-muted" style="font-size: 0.95rem;">
                                    <?php echo htmlspecialchars($libro['notas'] ?? 'Este libro es una pieza esencial...'); ?>
                                </p>
                            </div>
                            <div class="card-footer bg-transparent border-0 mt-2">
                                <button class="btn btn-outline-primary btn-sm rounded-pill px-3">Ver detalles</button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; 
            } catch (PDOException $e) {
                echo "<div class='alert alert-danger rounded-4'>Error al cargar los libros: " . $e->getMessage() . "</div>";
            }
            ?>
        </div>
    </main>
</body>
</html>