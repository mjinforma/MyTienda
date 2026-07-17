<?php 
   $nombre="Maria";
echo('Hola'.$nombre);
 ?>
<!DOCTYPE html>
<html lang="es">
<head>
	<title>S_EXAMEN_MF0952_2</title>
	<meta http-equiv="content-type" content="tex/html;charset=utf-8"/>
	<meta name="viewport" content="width=device-width, initial scale=1.0">
	<link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro" rel="stylesheet">
	<link rel="stylesheet" type="text/css" href="../css/normalize.css" />
	<link rel="stylesheet" type="text/css" href="../css/all.css">
	<link rel="stylesheet" type="text/css" href="../css/style.css">
	<link rel="stylesheet" type="text/css" href="../js/all.js">
	<link rel="stylesheet" type="text/css" href="../js/scripts.js" />

</head>
<body>
	<section class="enviado">
		<h5>EL FORMULARIO SE HA ENVIADO CON ÉXITO</h5>
		<?php
		$nombre=$_POST["nombre"];
        echo "Hola ".$nombre."<br/>";
		 ?>
    <section id="nombre"></section>
       <a href="../index.php">&lt VOLVER</a>
    </section>
        <script type="text/javascript">
		document.getElementById("nombre").innerHTML=""
		<?php  
			$nombre=$_POST["nombre"];
			echo $nombre;
		?>;
	  </script>
	<section class="estado">
		<h5>
			<?php
               if(isset($_SESSION['estado']))
               	{ echo $_SESSION['estado'];
           }
			  ?>
	    <h5>
	</section>

<script type="text/javascript" src="../js/scripts.js"></script>
</body>