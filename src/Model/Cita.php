<?php

namespace Model;
class Cita
{
    private int $numero;
    private int $tipo;
    private float $tarifa;
    private float $valorFinal = 0.0;

    public function __construct(int $numero, int $tipo, float $tarifa)
    {
        $this->numero = $numero;
        $this->tipo = $tipo;
        $this->tarifa = $tarifa;    
    }
    public function getNumero()
    {
        return $this->numero;
    }
    public function getTipo()
    {
        if (in_array($this->tipo, [1, 2, 3])) {
            return "general";
        }

        if (in_array($this->tipo, [4, 5])) {
            return "especialista";
        }
        return "no definido";
    }
    public function getTarifa(): float
    {
        return $this->tarifa;
    }
    public function setNumero(int $numero): void
    {
        $this->numero = $numero;
    }

    public function setTipo(int $tipo): void
    {
        $this->tipo = $tipo;   
    }
    public function setTarifa(float $tarifa): void
    {
        $this->tarifa = $tarifa; 
    }
    public function calcularValorFinal(): float
    {
        $tipoTexto = $this->getTipo();
        if ($tipoTexto === "especialista") {
            $this->valorFinal = $this->tarifa + ($this->tarifa * 0.50);
        } elseif ($tipoTexto === "general") {
            $this->valorFinal = $this->tarifa - ($this->tarifa * 0.50);
        } else {
            $this->valorFinal = $this->tarifa;
        }
        return $this->valorFinal;
    }
}