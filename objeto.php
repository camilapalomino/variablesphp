<?php
// 1️⃣ Objeto usando stdClass
$obj1 = new stdClass();
$obj1->nombre = "Lucia";
$obj1->edad = 25;

// 2️⃣ Objeto desde un array convertido
$obj2 = (object) ["nombre" => "Andres", "edad" => 30];

// 3️⃣ Objeto con clase simple
class Persona {
    public $nombre;
    public $edad;
}

$obj3 = new Persona();
$obj3->nombre = "Ricardo";
$obj3->edad = 28;

// Mostrar
print_r($obj1);
echo "<br>";
print_r($obj2);
echo "<br>";
print_r($obj3);
