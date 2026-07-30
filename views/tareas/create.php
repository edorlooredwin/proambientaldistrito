<?php include __DIR__ . "/../layouts/header.php"; ?>

<div class="container mt-4">
    <h2>Nueva tarea</h2>

    <form method="POST" action="?accion=guardar">
        <div class="mb-3">
            <label class="form-label">Título</label>

            <input class="form-control" name="titulo" placeholder="Título" required />
        </div>

        <div class="mb-3">
            <label class="form-label">Descripción</label>

            <textarea class="form-control" name="descripcion" rows="4"></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Prioridad</label>

            <select class="form-select" name="prioridad">
                <option value="alta">Alta</option>

                <option value="media">Media</option>

                <option value="baja">Baja</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label"> Fecha seguimiento actual </label>

            <input class="form-control" type="date" name="fecha" required />
        </div>

        <div class="mb-3">
            <label class="form-label"> Días hábiles </label>

            <input class="form-control" type="number" name="dias" min="1" required />
        </div>

        <div class="mb-3">
            <label class="form-label"> Estado </label>

            <select class="form-select" name="estado">
                <option value="pendiente">Pendiente</option>

                <option value="en_progreso">En progreso</option>

                <option value="completada">Completada</option>
            </select>
        </div>

        <button class="btn btn-success">Guardar</button>

        <a href="index.php" class="btn btn-secondary"> Cancelar </a>
    </form>
</div>

<?php include __DIR__ . "/../layouts/footer.php"; ?>
