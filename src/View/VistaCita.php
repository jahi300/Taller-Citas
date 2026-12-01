<?php
namespace View;
use Model\Cita;

class VistaCita{


public function mostrarCita(Cita  $Cita){
    echo $Cita->mostrarInfo()."<br>";
}
}