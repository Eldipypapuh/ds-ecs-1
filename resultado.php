<?php

$nombre = $_POST ['nombre'];

$edad = $_POST ['edad'];

if ($edad >=18){
 echo 'Hola' . $nombre . 'tiene' . $edad . 'usted es mayor de edad';
}
   else {echo 'Hola' . $nombre . 'tiene' . $edad . 'usted es menor de edad';
}