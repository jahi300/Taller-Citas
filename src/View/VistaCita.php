<?php
class VistaCita{


public function mostrarCita(Cita  $Cita){
    echo $Cita->mostrarInfo()."<br>";
}
}