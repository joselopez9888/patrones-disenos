<?php

// Interfaz base
interface Personaje {
    public function descripcion();
}

// Clases base
class Guerrero implements Personaje {
    public function descripcion() {
        return "Guerrero";
    }
}

class Mago implements Personaje {
    public function descripcion() {
        return "Mago";
    }
}

// Decorador base
abstract class ArmaDecorator implements Personaje {
    protected $personaje;

    public function __construct(Personaje $personaje) {
        $this->personaje = $personaje;
    }
}

// Decoradores concretos
class Espada extends ArmaDecorator {
    public function descripcion() {
        return $this->personaje->descripcion() . " con Espada";
    }
}

class BastonMagico extends ArmaDecorator {
    public function descripcion() {
        return $this->personaje->descripcion() . " con Bastón Mágico";
    }
}

// Uso
$guerrero = new Guerrero();
$guerreroArmado = new Espada($guerrero);
echo $guerreroArmado->descripcion() . "\n"; // Guerrero con Espada

$mago = new Mago();
$magoArmado = new BastonMagico($mago);
echo $magoArmado->descripcion() . "\n"; // Mago con Bastón Mágico
