<?php
namespace Model;
class Cita
{
    private $numero;
    private $tipo;
    private $tarifa;
    private $valorFinal;

    public function __construct(int $numero, int $tipo, float $tarifa, float $valorFinal)
    {
        $this->numero = $numero;
        $this->tipo = $tipo;
        $this->tarifa = $tarifa;
        $this->valorFinal = $valorFinal;
    }

    public function getNumero()
    {
        return $this->numero;
    }

    public function getTipo()
    {
        if (in_array($this->tipo, array(1, 2, 3))) {
            return "general";
        } elseif (in_array($this->tipo, array(4, 5))) {
            return "especialista";
        }
        return "Digite un valor valido";
    }

    public function getTarifa()
    {
        return $this->tarifa;
    }

    public function getValorFinal()
    {
        return $this->valorFinal;
    }

    public function setNumero($numero)
    {
        $this->numero = $numero;
    }

    public function setTipo($tipo)
    {
        $this->tipo = $tipo;
    }

    public function setTarifa($tarifa)
    {
        $this->tarifa = $tarifa;
    }

    public function setValorFinal($valorFinal)
    {
        $this->valorFinal = $valorFinal;
    }

    public function calcularValorFinal()
    {
        if (in_array($this->tipo, array(1, 2, 3))) {
            $this->valorFinal = $this->tarifa * (1 + (50 / 100));
        } elseif (in_array($this->tipo, array(4, 5))) {
            $this->valorFinal = $this->tarifa * (1 - (50 / 100));
        }
        return $this->valorFinal;
    }

    public function mostrarInfo(){
        $this->calcularValorFinal();
        return "El Numero de la cita es: " . $this->numero . ",Esta cita es de Tipo: " . $this->getTipo() . ", Su tarifa es de: " . $this->tarifa . ", que queda con un Valor Final: " . $this->valorFinal;
    }
}
