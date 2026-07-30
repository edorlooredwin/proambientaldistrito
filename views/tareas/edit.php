<?php include __DIR__ . "/../layouts/header.php"; ?>

<div class="container mt-4">

    <h2>Editar tarea</h2>

    <form method="POST" action="?accion=actualizar&id=<?= $tarea['id'] ?>">

        <div class="mb-3">
            <label>Título</label>
            <input 
                type="text" 
                class="form-control"
                name="titulo"
                value="<?= $tarea['titulo'] ?>">
        </div>


        <div class="mb-3">
            <label>Descripción</label>

            <textarea 
                class="form-control"
                name="descripcion"><?= $tarea['descripcion'] ?></textarea>
        </div>


        <div class="mb-3">
            <label>Prioridad</label>

            <select class="form-select" name="prioridad">

                <option value="alta"
                <?= $tarea['prioridad']=="alta"?'selected':'' ?>>
                    Alta
                </option>

                <option value="media"
                <?= $tarea['prioridad']=="media"?'selected':'' ?>>
                    Media
                </option>

                <option value="baja"
                <?= $tarea['prioridad']=="baja"?'selected':'' ?>>
                    Baja
                </option>

            </select>
        </div>


        <div class="mb-3">
            <label>Fecha</label>

            <input 
                type="date"
                class="form-control"
                name="fecha"
                value="<?= $tarea['fecha'] ?>">
        </div>


        <div class="mb-3">
            <label>Días</label>

            <input 
                type="number"
                class="form-control"
                name="dias"
                value="<?= $tarea['dias'] ?>">
        </div>


        <div class="mb-3">
            <label>Estado</label>

            <select class="form-select" name="estado">

                <option value="pendiente"
                <?= $tarea['estado']=="pendiente"?'selected':'' ?>>
                    Pendiente
                </option>

                <option value="en_progreso"
                <?= $tarea['estado']=="en_progreso"?'selected':'' ?>>
                    En progreso
                </option>

                <option value="completada"
                <?= $tarea['estado']=="completada"?'selected':'' ?>>
                    Completada
                </option>

            </select>
        </div>


        <div class="mb-3">
            <label>Próximo seguimiento</label>

            <input 
                class="form-control"
                readonly
                value="<?= $tarea['fecha_proximo_seguimiento'] ?>">
        </div>


        <div class="mb-3">
            <label>Urgencia</label>

            <input 
                class="form-control"
                readonly
                value="<?= $tarea['urgencia'] ?>">
        </div>


        <button class="btn btn-primary">
            Actualizar
        </button>

    </form>

</div>
<?php include __DIR__ . "/../layouts/footer.php"; ?>