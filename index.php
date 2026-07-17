<?php
   session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
	<title>MyTienda</title>
	<meta http-equiv="content-type" content="tex/html; charset=utf-8" />
	<meta name="viewport" content="width-device-width, initial-scale=1.0" />
	<link href="https://fonts.googleapis.com/css?family=Ubuntu" rel="stylesheet">
	<link rel="icon" type="Image.png" href="images/favicon.png"/>
	<link rel="stylesheet" type="text/css" href="css/normalize.css">
	<link rel="stylesheet" type="text/css" href="css/style.css"/>
	<link rel="stylesheet" type="text/css" href="css/all.css"/>
	<script type="text/javascript" src="js/all.js"></script>
</head>
<body onload="inicio();">
	<section class="contenedor">
  	    <nav>
  			  <img src="images/logo.jpg">  
  			  <section>
  			    <a href="#">INICIO</a>
  				<a href="#">QUIENES SOMOS</a>
  				<a href="#">SERVICIOS</a>
  				<a href="#">CONTACTA</a>
  			  </section>
  		  </nav>
    	  <section class="transparencia">
    	     <h1>MyTienda</h1>
    	     <p><i>Te ofrecemos el mejor servicio al mejor precio</i></p>
    	     <a href="#abajo">CONTACTA</a>
        </section>
        <section class="diseño">
        	<h2>Venta on_line para tu comodidad</h2>
        	<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod  tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam consectetur adipisicing elit, sed do eiusmod  tempor incididunt ut labore et dolore magna aliqua. </p>
        </section>
        <section class="servicios">
          <figure class="uno">
        	 <img src="images/uno.png">
        	 <figcaption><h3>Lorem ipsum</h3> Dolor sit amet, consectetur adipisicing elit, sed do eiusmod
        	 tempor incididunt ut labore et dolore magna aliqua. 
          </figcaption>
          </figure>
          <figure class="dos">
           <img src="images/dos.png">
           <figcaption><h3>Lorem ipsum dolor</h3> Sit amet, consectetur adipisicing elit, sed do eiusmod
           tempor incididunt ut labore et dolore magna aliqua. 
          </figcaption>
          </figure>
          <figure class="tres">
           <img src="images/tres.png">
           <figcaption><h3>Lorem ipsum</h3> Dolor sit amet, consectetur adipisicing elit, sed do eiusmod
           tempor incididunt ut labore et dolore magna aliqua. 
          </figcaption>
          </figure>
        </section>
         
        <section class="galeria">
            <h1>Elige y haz tu pedido</h1>
        		<a href="images/imagen4.png"></a><img src="images/imagen4.png">
            <a href="images/imagen5.png"></a><img src="images/imagen5.png">
            <a href="images/imagen6.png"></a><img src="images/imagen6.png">
            <a href="images/imagen7.png"></a><img src="images/imagen7.png">
            <a href="images/imagen8.png"></a><img src="images/imagen8.png">
            <a href="images/imagen9.png"></a><img src="images/imagen9.png">
        </section>
   	    <section class="formulario"><a name="abajo"></a>
     	    	<form name="formulario" action="enviado.php" method="post" enctype="multipart form/data" onsubmit="return validar();">
              <section class="contacto">
                <h2>Contacto</h2>
       	    		<label for="nombre">Nombre</label>
       	    		<input type="text" name="nombre" maxlength="80" required />
       	    		<label for="apellido">1 Apellido</label>
       	    		<input type="text" name="apellido" maxlength="80" required />
       	    		<label for="apellido">2 Apellido</label>
       	    		<input type="text" name="apellido" maxlength="80" required />
       	    		<label for ="telefono">Teléfono</label>
       	    		<input type="text" name="telefono" placeholder="+##-###-##-##-##" maxlength="80" required onfocus="internacional();"onkeypress="negrita();" />
       	    		<label for="correo">Correo</label>
       	    		<input type="email" name="correo" maxlength="140" required />
              </section>
     	    		<section class="pedido">
     	    			<section class="fecha">
                  <p>Fecha de pedido</p>
     	    				<input type="text" name="dia" readonly/><span>/</span>
     	    				<input type="text" name="mes" readonly/><span>/</span>
     	    				<input class="anio" type="text" name="anio" readonly/><span>-</span>
                  <input type="text" name="hora" readonly/><span>:</span>
                  <input type="text" name="minutos" readonly/><span>/</span>
     	    		    </section>
     	    			<section class="producto">
     	    				<h3>ELIGE TU PRODUCTO</h3>
     	    				<label for="producto"></label>
     	    				<select name="producto" required onchange="sumaParcial();">
     	    					<option value="rosa" selected>Rosa</option>
     	    					<option value="clavel" selected>Clavel</option>
     	    					<option value="lirio" selected>Lirio</option>
     	    					<option value="margarita" selected>Margarita</option>
     	    				</select>
                  <h3>ELIGE TU COLOR</h3>
     	    				<label for="color">Roja</label>
     	    				<input type="checkbox" name="color" value="roja"onchange="sumaParcial();"/>
     	    				<label for="color">Rosa</label>
     	    				<input type="checkbox" name="color" value="rosa"onchange="sumaParcial();"/>
     	    				<label for="color">blanca</label>
     	    				<input type="checkbox" name="color" value="blanca"onchange="sumaParcial();"/>
     	    				<button type="submit">Enviar pedido</button>
                  <button onclik="eliminar();"">Eliminar</button>
     	    		</section>
       	    	</section>
       	  </form>
          <h4>EL COSTE DE LA PIZZA ES: <span id="precio">0</span> euros</h4>
        </section>
        <section class="footer">
  	    	<p><i>&copy 2018 MyTienda/FOREM-TOLEDO-Mª JOSÉ LÓPEZ GARCÍA.</i><a href="#">Política de provacidad</a></p>
  	    	<section class="social">
  	    		<a href="#"><i class="fab fa-facebook-f"> </i></a>
  	    		<a href="#"><i class="fab fa-pinterest-p"> </i></a>
  	    		<a href="#"><i class="fab fa-linkedin"></i></a>
  	    		<a href="#"><i class="fab fa-twitter"></i></a>
  	    	</section>
	      </section>
 </section>

    <section class="estado">
  	 <h1>
  		<?php
  		if(isset($_SESION['estado'])){
  		echo $_SESION['estado'];
  	    }
      ?>
     </h1>
    </section>

<script type="text/javascript" src="js/scripts.js"></script>
</body>
</html>