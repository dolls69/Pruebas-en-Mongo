<?php include "./header.php"; ?>

<?php include "./header.php"; ?>

<div class="container">
    <div class="row">
        <div class="col">
            <div class="card mt-5">
                <div class="card-body">
                    <a href ="index.php" class="btn btn-outline-info"><i class="fa-regular fa-house"></i> Inicio</a>
                    <h2>Eliminar Usuario</h2>
                        <form action="" method="post">
                            <label for="nombre">Nombre</label>
                            <input type="text" class="form-control" id="nombre" name="nombre">
                            <label for="apellido">Apellido</label>
                            <input type="text" class="form-control" id="apellido" name="apellido">
                            <label for="edad">Edad</label>
                            <input type="text" class="form-control" id="edad" name="edad"><div class="alert alert-danger" role="alert">
  Seguro de Eliminar Registro?
</div>
                            <button class="btn btn-danger mt-3"><i class="fag-solid fa-floppy-disk"></i> Eliminar</button>
                        </form>
 
                </div>
            </div>
        </div>
    </div>
</div>
<?php include "./scripts.php"; ?>