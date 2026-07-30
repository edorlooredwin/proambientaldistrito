<!doctype html>
<html>
    <head>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    </head>

    <body class="bg-light">
        <div class="container mt-4">
            <form method="GET" class="row mb-3">
                <input type="hidden" name="accion" value="index" />

                <div class="col-md-4">
                    <input
                        type="text"
                        name="buscar"
                        class="form-control"
                        placeholder="Buscar tarea..."
                        value="<?= $_GET['buscar'] ?? '' ?>"
                    />
                </div>

                <div class="col-md-3">
                    <select name="estado" class="form-select">
                        <option value="">Todos los estados</option>

                        <option value="pendiente">Pendiente</option>

                        <option value="en_progreso">En progreso</option>

                        <option value="completada">Completada</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <select name="prioridad" class="form-select">
                        <option value="">Todas las prioridades</option>

                        <option value="alta">Alta</option>

                        <option value="media">Media</option>

                        <option value="baja">Baja</option>
                    </select>
                </div>

                <div class="col-md-2">
                    <button class="btn btn-primary">Filtrar</button>

                    <a href="index.php" class="btn btn-secondary"> Limpiar </a>
                </div>
            </form>
            <a href="?accion=crear" class="btn btn-primary mb-3"> Nueva tarea </a>

            <table class="table table-bordered table-striped">
                <tr>
                    <th>Título</th>
                    <th>Prioridad</th>
                    <th>Estado</th>
                    <th>Seguimiento</th>
                    <th>Urgencia</th>
                    <th></th>
                </tr>

                <?php while($t=$tareas->fetch_assoc()): ?>

                <tr>
                    <td><?= $t['titulo'] ?></td>

                    <td>
                        <span class="badge bg-danger"> <?= $t['prioridad'] ?> </span>
                    </td>

                    <td><?= $t['estado'] ?></td>

                    <td><?= $t['fecha_proximo_seguimiento'] ?></td>

                    <td><?= $t['urgencia'] ?></td>

                    <td>
                        <a class="btn btn-warning btn-sm" href="?accion=editar&id=<?=$t['id']?>"> Editar </a>

                        <a class="btn btn-danger btn-sm" href="?accion=eliminar&id=<?=$t['id']?>"> Eliminar </a>
                    </td>
                </tr>

                <?php endwhile; ?>
            </table>
        </div>
    </body>
</html>
