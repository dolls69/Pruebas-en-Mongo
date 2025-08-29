<?php 
include "./clases/conex2.php";

include "./header.php"; ?>
<div class="container">
    <div class="row">
        <div class="col">
            <div class="card mt-5">
                <div class="card-body">
                  <h2>Sistema CRUD @Postales</h2>
                  <a href="a_usu.php" class= "btn btn-primary"><i class="fa-solid fa-plus"></i> Agregar Registro</a>
                  <hr>
                    <table class="table table-sm table-hover table-bordered">
                        <thead>
                         <th>Nombre</th>
                         <th>Apellido</th>
                         <th>Edad</th>
                         <th>Interes</th>
                         <th>Estado</th>
                         <th>Acciones</th>   
                        </thead>
                        <tbody>
                          <?php foreach ($cursor as $usuario){?>
                         <tr>
                         <td><?php echo $usuario->nombre;?></td>
                         <td><?php echo $usuario->apellido;?></td>
                         <td><?php echo $usuario->edad;?></td>
                         <td><?php 
                           if(empty($usuario->hobbies[0])){echo "Sin intereses";}
                            else
                            {$stuff = $usuario->hobbies;
                                foreach ($stuff as $value) {
                                echo $value, "\n";
                                }}
                         ?>                        </td>
                         <td>+ ver if</td>
                         <td class="text-center"><form action="m_usu.php" method="post">
                            <button class="btn btn-warning btn-sm"><i class="fa-solid fa-pen-to-square"></i>Editar</button>
                            </form><form action="d_usu.php" method="post">
                            <button class="btn btn-danger btn-sm"><i class="fa-solid fa-trash"></i>Eliminar</button>
                            </form></td>
                         </tr>
                         <?php }?>
                        </tbody>
                    </table>  
                </div>
            </div>
        </div>
    </div>
     <button onclick="sendRequest()">
      Send Ajax Request
    </button>

    <div id="container"></div>

    <script>
      function sendRequest() {

        var theObject = new XMLHttpRequest();
        theObject.open('POST', 'end.php', true);
        theObject.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

        theObject.onreadystatechange = function() {
          if(theObject.readyState === 4 & theObject.status === 200) {
            document.getElementById('container').innerHTML = theObject.responseText;
          }
        }

        theObject.send('username=Fazt&password=secret');
      }
    </script>
</div>


<?php include "./scripts.php"; ?>
