<?php include "./header.php"; ?>
<div class="container">
    <div class="row">
        <div class="col">
            <div class="card mt-5">
                <div class="card-body">
                    <a href ="./index.php" class="btn btn-outline-info"><i class="fa-regular fa-house"></i> Inicio</a>
                    <h2>Alta de Usuario</h2>
                        <form action="./procesos/g_usu.php" method="post">
                            <label for="nombre">Nombre</label>
                            <input type="text" class="form-control" id="nombre" name="nombre" required>
                            <label for="apellido">Apellido</label>
                            <input type="text" class="form-control" id="apellido" name="apellido" required>
                            <label for="edad">Edad</label>
                            <input type="text" class="form-control" id="edad" name="edad" required>
                            <button class="btn btn-primary mt-3"><i class="fa-solid fa-floppy-disk"></i> Agregar</button>
                        </form>
                </div>
            </div>
        </div>
    </div>
</div>