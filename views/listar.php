<!DOCTYPE html>
<html lang="es" data-bs-theme="dark"> <head>
    <meta charset="UTF-8">
    <title>Listar escuderías</title>
    <link rel="icon" type="image/svg+xml" href="https://upload.wikimedia.org/wikipedia/commons/3/33/F1.svg">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #121212; }
        .f1-title {
            color: #e10600;
            font-family: "Arial Black", sans-serif;
            text-transform: uppercase;
            font-style: italic;
            letter-spacing: -1px;
        }
        .btn-f1 {
            background-color: #e10600;
            color: white;
            font-weight: bold;
            border: none;
            text-transform: uppercase;
        }
        .btn-f1:hover { background-color: #b30500; color: white; }
        .table-custom { border-color: #333; }
        .table-custom thead { border-bottom: 2px solid #e10600; }
    </style>
</head>
<body class="bg-body-tertiary">

<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4 border-bottom border-secondary pb-3">
        <h1 class="f1-title">🏎️ PARRILLA DE F1 2026</h1>
        <a href="index.php?action=create" class="btn btn-f1 shadow">
            + Nueva Escudería
        </a>
    </div>

    <?php if(isset($_GET['mensaje'])): ?>
        <?php 
            $clase_alerta = 'alert-info';
            $texto_alerta = '';
            
            $nombre_accion = isset($_GET['nombre']) ? htmlspecialchars($_GET['nombre']) : 'la escudería';

            switch($_GET['mensaje']) {
                case 'creado':
                    $clase_alerta = 'alert-success'; 
                    $texto_alerta = "✅ Se ha registrado la escudería '<strong>$nombre_accion</strong>' correctamente.";
                    break;
                case 'modificado':
                    $clase_alerta = 'alert-warning';
                    $texto_alerta = "🔧 Datos de la escudería '<strong>$nombre_accion</strong>' actualizados.";
                    break;
                case 'eliminado':
                    $clase_alerta = 'alert-danger';
                    $texto_alerta = "🗑️ Escudería '<strong>$nombre_accion</strong>' eliminada correctamente.";
                    break;
            }
        ?>

        <div class="alert <?php echo $clase_alerta; ?> alert-dismissible fade show" role="alert">
            <?php echo $texto_alerta; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="card shadow-lg border-0">
        <div class="card-body p-0">
            <table class="table table-dark table-hover table-custom mb-0 text-center align-middle">
                <thead class="text-secondary text-uppercase small">
                    <tr>
                        <th>ID</th>
                        <th class="text-start">Escudería</th>
                        <th>Sede</th>
                        <th>Director</th>
                        <th>Motor</th>
                        <th>Títulos</th>
                        <th>Fundación</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($escuderias as $fila): ?>
                    <tr>
                        <td class="text-secondary"><?php echo $fila['id']; ?></td>
                        <td class="text-start fw-bold text-white">
                            <?php echo $fila['nombre']; ?>
                        </td>
                        <td class="small text-secondary"><?php echo $fila['sede']; ?></td>
                        <td><?php echo $fila['director']; ?></td>
                        <td>
                            <span class="badge rounded-pill border border-secondary text-secondary">
                                <?php echo $fila['motor']; ?>
                            </span>
                        </td>
                        <td class="fw-bold text-warning"><?php echo $fila['campeonatos']; ?> 🏆</td>
                        <td class="small"><?php echo date('d/m/Y', strtotime($fila['fundacion'])); ?></td>
                        <td>
                            <div class="d-flex gap-2 justify-content-center">
                                <a href="index.php?action=edit&id=<?php echo $fila['id']; ?>" class="btn btn-outline-info btn-sm">
                                    Editar
                                </a>
                                <a href="index.php?action=delete&id=<?php echo $fila['id']; ?>" 
                                class="btn btn-outline-danger btn-sm" 
                                onclick="return confirm('ATENCIÓN\n\n¿Estás seguro de que quieres eliminar la escudería \'<?php echo addslashes($fila['nombre']); ?>\'?\n\nEsta acción es irreversible.');">
                                Borrar
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>