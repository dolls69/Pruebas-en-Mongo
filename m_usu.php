<?php include "./header.php"; ?>

<div class="container">
    <div class="row">
        <div class="col">
            <div class="card mt-5">
                <div class="card-body">
                    <a href ="index.php" class="btn btn-outline-info"><i class="fa-regular fa-house"></i> Inicio</a>
                    <h2>Modificar Usuario Usuario</h2>
                        <form action="" method="post">
                            <label for="nombre">Nombre</label>
                            <input type="text" class="form-control" id="nombre" name="nombre">
                            <label for="apellido">Apellido</label>
                            <input type="text" class="form-control" id="apellido" name="apellido">
                            <label for="edad">Edad</label>
                            <input type="text" class="form-control" id="edad" name="edad">
                            <button class="btn btn-primary mt-3"><i class="fag-solid fa-floppy-disk"></i> Modificar</button>
                        </form>
 
                </div>
            </div>
        </div>
    </div>
</div>
<?php include "./scripts.php"; ?>