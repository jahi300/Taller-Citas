<?php

use View\VistaCita;
use Controller\ControllerCita;

require_once __DIR__ . '/vendor/autoload.php';

$vista = new VistaCita();
$controller=new ControllerCita($vista);
$controller->creacionCitas();


