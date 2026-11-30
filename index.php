<?php

require_once __DIR__ . '/src/Model/Cita.php';
require_once __DIR__ . '/src/View/VistaCita.php';
require_once __DIR__ . '/src/controller/ControllerCita.php';

$vista=new vistaCita();
$controller=new ControllerCita($vista);
$controller->creacionCitas();


