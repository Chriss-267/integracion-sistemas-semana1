<?php

require_once __DIR__ . '/src/App/Dominio/Priorizable.php';
require_once __DIR__ . '/src/App/Dominio/Item.php';
require_once __DIR__ . '/src/App/Dominio/Tarea.php';

use App\Dominio\Tarea;

$hoy = new \DateTimeImmutable();

$tareaPasado = new Tarea('Entregar informe de avance', 1, $hoy->modify('-3 days'));
$tareaFuturo = new Tarea('Preparar la defensa del proyecto', 2, $hoy->modify('+5 days'));

echo "{$tareaPasado->titulo()} -> {$tareaPasado->estado()} (prioridad {$tareaPasado->prioridad()})" . PHP_EOL;
echo "{$tareaFuturo->titulo()} -> {$tareaFuturo->estado()} (prioridad {$tareaFuturo->prioridad()})" . PHP_EOL;

echo "Tarea del pasado vencida: " . ($tareaPasado->esVencida($hoy) ? "sí" : "no") . PHP_EOL;
echo "Tarea del futuro vencida: " . ($tareaFuturo->esVencida($hoy) ? "sí" : "no") . PHP_EOL;
