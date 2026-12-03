<?php

require_once __DIR__ . '/autoload.php';

if (PHP_SAPI !== 'cli') {
    header('Content-Type: text/html; charset=UTF-8');
}

$hotel = new Hotel('Hotel de práctica', new GeneradorCodigo());

$hotel->registrarHabitacion(new Habitacion(101, TipoHabitacion::Sencilla, 80.00));
$hotel->registrarHabitacion(new Habitacion(102, TipoHabitacion::Doble, 120.00));
$hotel->registrarHabitacion(new Habitacion(103, TipoHabitacion::Suite, 200.00));

$habitacionEnMantenimiento = new Habitacion(104, TipoHabitacion::Doble, 120.00);
$habitacionEnMantenimiento->enMantenimiento();
$hotel->registrarHabitacion($habitacionEnMantenimiento);

echo "=== Habitaciones disponibles al inicio ===<br>";
foreach ($hotel->consultarDisponibles() as $habitacion) {
    echo '- ' . $habitacion->getNumero();
    echo ' | ' . $habitacion->getTipo()->value;
    echo ' | $' . number_format($habitacion->getTarifaPorNoche(), 2);
    echo ' por noche<br>';
}

$huesped = new Huesped('CC-123456', 'Ana Perez', '3001234567');
$reserva = $hotel->crearReserva(102, $huesped, 3);

echo "<br>=== Reserva confirmada ===<br>";
echo nl2br(htmlspecialchars($reserva->generarResumen(), ENT_QUOTES, 'UTF-8')) . '<br>';

echo "<br>=== Intentar reservar de nuevo la habitación ocupada ===<br>";
try {
    $hotel->crearReserva(102, $huesped, 1);
    echo "ERROR: se permitió reservar una habitación ocupada.<br>";
} catch (HabitacionNoDisponibleException $exception) {
    echo 'Error esperado: ' . htmlspecialchars($exception->getMessage(), ENT_QUOTES, 'UTF-8') . '<br>';
}

echo "<br>=== Intentar crear una estadía de cero noches ===<br>";
try {
    $hotel->crearReserva(101, $huesped, 0);
    echo "ERROR: se permitió una estadía de cero noches.<br>";
} catch (EstadiaInvalidaException $exception) {
    echo 'Error esperado: ' . htmlspecialchars($exception->getMessage(), ENT_QUOTES, 'UTF-8') . '<br>';
}

echo "<br>=== Intentar buscar una habitación inexistente ===<br>";
try {
    $hotel->crearReserva(999, $huesped, 1);
    echo "ERROR: se permitió reservar una habitación inexistente.<br>";
} catch (HabitacionNoEncontradaException $exception) {
    echo 'Error esperado: ' . htmlspecialchars($exception->getMessage(), ENT_QUOTES, 'UTF-8') . '<br>';
}

$hotel->cancelarReserva($reserva->getCodigo());

echo "<br>=== Habitaciones disponibles después de cancelar ===<br>";
foreach ($hotel->consultarDisponibles() as $habitacion) {
    echo '- ' . $habitacion->getNumero();
    echo ' | ' . $habitacion->getTipo()->value;
    echo ' | $' . number_format($habitacion->getTarifaPorNoche(), 2);
    echo ' por noche<br>';
}

echo "<br>=== Intentar cancelar la misma reserva otra vez ===<br>";
try {
    $hotel->cancelarReserva($reserva->getCodigo());
    echo "ERROR: se permitió cancelar una reserva ya cancelada.<br>";
} catch (ReservaNoCancelableException $exception) {
    echo 'Error esperado: ' . htmlspecialchars($exception->getMessage(), ENT_QUOTES, 'UTF-8') . '<br>';
}
