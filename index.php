<?php

use Controller\CitaController;
use View\VistaCita;
spl_autoload_register(function (string $class) {
    $path = __DIR__ . "/src/" . str_replace("\\", "/", $class) . ".php";
    if (!file_exists($path)) {
        die("No se encontró el archivo en la ruta: " . $path);
    }
    require_once $path;
});

$vista = new VistaCita();
$controller = new CitaController($vista);
$controller->mostrarTitulo("Gestión de Cita Médica");
$controller->mostrarCita();