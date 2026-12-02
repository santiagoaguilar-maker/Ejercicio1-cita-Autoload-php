<?php

namespace View;

use Model\Cita;

class VistaCita
{
    public function mostrarCita(Cita $cita): void
    {
        $tipoTexto = $cita->getTipo();
        $valorFinal = $cita->calcularValorFinal();

        echo "El número de la cita es: {$cita->getNumero()}<br>";
        echo "Esta cita es de tipo: {$tipoTexto}<br>";
        echo "Su tarifa normal es: {$cita->getTarifa()}<br>";
        echo "Pero por ser de tipo {$tipoTexto} queda con un valor final de {$valorFinal}.<br>";
    }

    public function mostrarInfo(): void
    {
        echo str_repeat('-', 60) . "<br>";
    }

    public function mostrarTitulo(string $titulo): void
    {
        echo "<h2>=== {$titulo} ===</h2>";
    }
}