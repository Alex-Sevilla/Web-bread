
<!DOCTYPE html>
<html>
<head>
    <title>Document</title>
</head>
<body>
    <p> esto es un parrafo desde html, mezclando dos lenguajes.</p>
<?php
    echo "Hola desde php";
// este es un comentario de php
# otro tipo de comentario
/*
este es un comentario 
multilinea
*/
?>
<h2>Tipos de datos:</h2>
<?php
echo True."\n";
echo False."\n";
echo -10;
var_dump(6.3);
?>
<h2>Variables</h2>
<?php
$_variable = 5;
$nombre = "Chayanne";
$Nombre = "Otro Chayanne";
echo $nombre . " " . $Nombre;
?>
<h2>Constantes</h2>
<?php
define("NOMBRE","Juan");

echo NOMBRE . "\n";
const NAME = "Jose";
echo NAME . "\n";
// esto de arrays es a partir de php 7
define('ANIMALS', array(
    'dog',
    'cat',
    'cow'
));
echo ANIMALS[0];
?>
<h2>Arrays</h2>
<?php
# es de tipo escalar con posiciones de 0 a n-1 
$estudiantes = array(
    "Pocoyo",
    "Lucho",
    "Pancho",
    "Cuacho"
);
echo $estudiantes[2];
# array asociativo
$tutor = [
    "nombre" =>"Jose",
    "apellido" => "Quilo",
    "edad" => 28
];
echo $tutor["apellido"];

# array multidimensional
$tutor_2 = [
    "nombre" =>"Josemo",
    "apellido" => "Quilok",
    "edad" => 280,
    "cursos" =>["php", "phyton", "css"]
];
echo $tutor_2["cursos"][1];
$tutor_2["pais"] = "Panama";
echo $tutor_2["pais"];

echo count($tutor_2);
// cuenta totalmente, incluso los sub
echo count($tutor_2, COUNT_RECURSIVE);

# interpolacion en comillas dobles 
echo "Mi nombre es: $nombre";
// otra forma mas formal
echo "Mi otro nombre es: {$Nombre}";
?>
<h2>Operadores aritmeticos</h2>
<?php
$numero_1 = 2;
$numero_2 = 5;
echo $numero_1 + $numero_2 + 4;
# operadores de asignacion

$numero = 5;
$numero +=3;
$numero -=2;
$numero *=4;
$numero /=5;
echo $numero;
# concatenar con .=

?>
<h2>Asignacion por referencia</h2>
<?php
$texto ="Panama";
$variable = $texto; // esta tiene el valor hasta la ultima instancia antes de declarar
$variable_1 = &$texto; // esta si cambia por el valor actual de $texto

echo $variable_1;

$texto ="Chayanne";
echo $variable_1;
?>
<h2>Operadores de comparacion</h2>
<?php
var_dump(4 == 3);
var_dump(1 == '1'); # compara unicamente valor
var_dump (1 === '1'); # compara valor y tipo 
var_dump (1 != '1'); # no considera el tipo de dato
var_dump (1 <> '1'); # mismo que arriba solo en otra forma
var_dump (1 !== '1'); # este si considera valor y tipo 

?>
</body>
</html>
