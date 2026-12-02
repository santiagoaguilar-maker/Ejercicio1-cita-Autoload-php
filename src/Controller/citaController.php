<?php

namespace Controller;

use Model\Cita;
use View\VistaCita;

class CitaController
{
    private VistaCita $vista;

    public function __construct(VistaCita $vista)
    {
        $this->vista = $vista;
    }

    public function mostrarTitulo(string $titulo): void
    {
        $this->vista->mostrarTitulo($titulo);
    }

    public function mostrarCita(): void
    {
        $citasMedicas = [
            new Cita(30031, 2, 4000),
            new Cita(30032, 5, 5000),
            new Cita(30033, 5, 9000),
        ];

        foreach ($citasMedicas as $cita) {
            $this->vista->mostrarCita($cita);
            $this->vista->mostrarInfo();
        }
    }
}