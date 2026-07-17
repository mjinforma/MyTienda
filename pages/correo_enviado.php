<?php 
session_start();
$nombre="Maria";
echo 'Hola'.$nombre;
 ?>

	<?php
	  $nombre = $_POST['nombre'];
	  $telefono = $_POST['telefono'];
	  $email = $_POST['correo'];
	  $producto = $_POST['producto'];

       $producto = wordwrap($producto, 70, "\r\n");
	   $producto = "<html><head><title>Correo en formato html</title></head></html><body><h1>Correo enviado en formato html</h1><hr><p>Solicitado por: $nombre</p><p>Su teléfono es:$telefono</p><p>Su correo electronico es: $email</p><p>Solicita el producto</p></body></html>";
	   $paramHTML[] = 'MIME-Version: 1.0';
	   $paramHTML[] = 'Content-type: text/html;charset=utf-8';
	   $paramHTML[] =  'Content-Transfer-Enconding:7bit';
	   $paramHTML[] = 'De:'. $email;

	   $enviado = mail('mjinforma@gmail.com','Solicitud de producto',$producto, join("\r\n",$paramHTML));
	   if($enviado){
	   	   $_SESSION['estado'] = "LA PETICIÓN SE HA ENVIADO CON ÉXITO";
	   	   header("Location:../enviado.php");
	   }else{
	   	   $_SESSION['estado'] = " ERROR.LA PETICIÓN NO SE HA ENVIADO CON ÉXITO";
	   	   header("Location:../enviado.php");
	   }
	 ?>