<?php

namespace Controller;
use Model\Cita;
use View\VistaCita;
class ControllerCita{
    private $vista;


    public function __construct(VistaCita $vista){
        $this->vista=$vista;
    } 

    public function creacionCitas(){

    $Cita=[
        new Cita(105,2,500,0),
        new Cita (106,4,600,0),
    ];
    foreach($Cita as $Citas){
        $this->vista->mostrarCita($Citas);
    }
    }
}