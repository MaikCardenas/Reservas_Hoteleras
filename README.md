# Sistema de gestión hotelera de reservas

Proyecto de práctica para administrar habitaciones y reservas de un hotel usando PHP y programación orientada a objetos (POO). El ejemplo se ejecuta en el navegador y muestra el resultado con una salida sencilla.

## Requisitos

- PHP 8.1 o superior (el proyecto utiliza enumeraciones).
- PHP CLI para iniciar el servidor local.

En Ubuntu, si PHP todavía no está instalado:

```bash
sudo apt update
sudo apt install php-cli
```

## Ejecutar en el navegador

Abre una terminal en la carpeta raíz del proyecto, donde está `index.php`, e inicia el servidor:

```bash
php -S 127.0.0.1:8000
```

Luego visita [http://127.0.0.1:8000/index.php](http://127.0.0.1:8000/index.php). Mantén abierta la terminal mientras lo usas. Para detener el servidor, presiona `Ctrl+C`.

Si el puerto 8000 está ocupado, puedes usar otro, por ejemplo:

```bash
php -S 127.0.0.1:8001
```

En ese caso, abre [http://127.0.0.1:8001/index.php](http://127.0.0.1:8001/index.php).

## Estructura del proyecto

```text
.
├── index.php
├── autoload.php
└── src/
    ├── Contratos/
    │   └── Resumible.php
    ├── Enums/
    │   ├── EstadoHabitacion.php
    │   ├── EstadoReserva.php
    │   └── TipoHabitacion.php
    ├── Excepciones/
    │   ├── DatoInvalidoException.php
    │   ├── EstadiaInvalidaException.php
    │   ├── HabitacionNoDisponibleException.php
    │   ├── HabitacionNoEncontradaException.php
    │   ├── HotelException.php
    │   └── ReservaNoCancelableException.php
    ├── Modelos/
    │   ├── Habitacion.php
    │   ├── Huesped.php
    │   └── Reserva.php
    └── Servicios/
        ├── GeneradorCodigo.php
        └── Hotel.php
```

## ¿Qué hace el ejercicio?

- Registra habitaciones sencillas, dobles y suites.
- Marca una habitación como disponible, ocupada o en mantenimiento.
- Crea reservas con un código consecutivo, huésped y cantidad de noches.
- Calcula el costo de la estadía.
- Valida habitaciones inexistentes o no disponibles y estadías inválidas.
- Cancela reservas activas y vuelve a liberar la habitación.
- Muestra los errores esperados durante el escenario de demostración en `index.php`.

Los datos se guardan en memoria únicamente mientras se ejecuta el ejemplo; no se utiliza una base de datos.

## Pilares de POO utilizados

- **Encapsulamiento:** los atributos de las clases se mantienen privados y se modifican mediante sus métodos.
- **Abstracción:** `Hotel` ofrece operaciones sencillas para administrar habitaciones y reservas; `Resumible` define el contrato para generar un resumen.
- **Herencia:** las excepciones específicas heredan de `HotelException`, que a su vez hereda de `Exception`.
- **Polimorfismo:** `Reserva` implementa `Resumible`, por lo que puede generar su resumen a través de ese contrato.

Los tipos de habitación se representan con enumeraciones; no se crean subclases distintas para sencilla, doble y suite porque en este ejercicio solo cambia el tipo, no su comportamiento.
