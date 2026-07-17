function exito(){
	alert("Formulario enviado con éxito");
}
function internacional(){
	document.forms["formulario"].elements["telefono"].value="+34";
}
function negrita(){
	document.forms["formulario"].elements["telefono"].style.color="#000";
}
function validar(){
	var nombre = document.forms["formulario"].elements["nombre"].value;
	var apellido = document.forms["formulario"].elements["apellido"].value;
	var telefono = document.forms["formulario"].elements["telefono"].value;
	var correo = document.forms["formulario"].elements["correo"].value;

var validaNombre= new RegExp("^[A-Za-z]*$");
var validaApellido= new RegExp("^[A-Za-z]*$");
var validaTelefono= new RegExp("^\\+[0-9]{3}\\) [0-9]{2}-[0-9]{2}-[0-9]{2}$");

if (validaNombre.test(nombre)==true && validaApellido.test(apellido)==true && validaTelefono.test(telefono)){
	return true;
}else{  
	alert("Los datos no son correctos.");
	return false;
}
}
var costeProducto=new Array();
costeProducto["rosa"]=2;
costeProducto["clavel"]=3;
costeProducto["lirio"]=4;
costeProducto["margarita"]=0.50;
costeProducto["rosa"]=1;
costeProducto["roja"]=2;
costeProducto["blanca"]=3.5;
 
function inicio(){ 
	var coste=0;
	var tipoProducto;
	var producto;
	var tipoColor;
	var color;	
    var fecha=new Date(); 
	var mes=fecha.getMonth()+1;
	if(mes<10){
		mes="0"+mes;
	}
	var hora=fecha.getHours();
	if(hora<10){
		hora="0"+hora;
	}
	var minuto=fecha.getMinutes();
	if(minuto<10){ 
		minuto="0"+minuto;
	}
	document.forms["formulario"].elements["dia"].value=fecha.getDate();
	document.forms["formulario"].elements["mes"].value=mes;
	document.forms["formulario"].elements["anio"].value=fecha.getFullYear();
	document.forms["formulario"].elements["hora"].value=hora;
	document.forms["formulario"].elements["minutos"].value=minuto;

    tipoProducto=document.forms["formulario"].elements["producto"].options[document.forms["formulario"].elements["producto"].selectedIndex].value;
    tipoColor=document.forms["formulario"].elements["color"];
	for(var inicio in tipoColor){
		if(tipoColor[inicio].checked==true){
			color=tipoColor[inicio].value;
		}
	}

	for(var inicio in costeProducto){
		if(inicio==tipoProducto){
		coste+=costeProducto[inicio];
	}
		if(inicio==tipoColor){
			coste+=costeProducto[inicio];	
		}
	}
	document.getElementById("precio").innerHTML=coste;
}

function sumaParcial(){
	var coste=0;
	var indice;
	var Producto;
	var objSelect;
	var color;
	var tipoColor;
	var tipoProducto;
	var colorChequeado=new Array();
	var chkColor;

	objSelect=document.forms["formulario"].elements["producto"];
	indice=objSelect.selectedIndex;
	tipoProducto=objSelect.options[indice].value;
	
	tipoColor=document.forms["formulario"].elements["color"];
	for(var inicio in tipoColor){
		if(tipoColor[inicio].checked==true){
			color=tipoColor[inicio].value;
		}
	}
	chkColor=document.forms["formulario"].elements["color"];
	for(var inicio in chkColor){
		if(chkColor[inicio].checked==true){
			
			colorChequeado.push(chkColor[inicio].value);
		}
	}
	for(var inicio in costeProducto){
		if(inicio==tipoProducto){
			coste+=costeProducto[inicio];
		}
		if(inicio==tipoColor){
			coste+=costeProducto[inicio];	
		}
		for(var indiceColor in colorChequeado){
			if(inicio==colorChequeado[indiceColor]){
				coste+=costeProducto[inicio];
			}
		}
	}
	salsasChequeadas=[];
	document.getElementById("precio").innerHTML=coste;
}
function eliminar(){
	document.forms["formulario"].reset();
	var fecha=new Date();
	var mes=fecha.getMonth()+1;
	if(mes<10){
		mes="0"+mes;
	}
	var hora=fecha.getHours();
	if(hora<10){
		hora="0"+hora;
	}
	var minuto=fecha.getMinutes();
	if(minuto<10){
		minuto="0"+minuto;
	}
	document.forms["formulario"].elements["dia"].value=fecha.getDate();
	document.forms["formulario"].elements["mes"].value=mes;
	document.forms["formulario"].elements["anio"].value=fecha.getFullYear();
	document.forms["formulario"].elements["hora"].value=hora;
	document.forms["formulario"].elements["minutos"].value=minuto;
}

