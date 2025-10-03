<?php

// Interfaz común
interface Personaje {
    public function atacar();
    public function velocidad();
}

// Implementaciones concretas
class Esqueleto implements Personaje {
    public function atacar() {
        echo "El Esqueleto lanza una flecha.\n";
    }

    public function velocidad() {
        echo "Velocidad del Esqueleto: Media.\n";
    }
}

class Zombi implements Personaje {
    public function atacar() {
        echo "El Zombi muerde ferozmente.\n";
    }

    public function velocidad() {
        echo "Velocidad del Zombi: Lenta.\n";
    }
}

// Fábrica
class PersonajeFactory {
    public static function crearPersonaje(string $nivel): Personaje {
        if ($nivel === 'facil') {
            return new Esqueleto();
        } elseif ($nivel === 'dificil') {
            return new Zombi();
        } else {
            throw new Exception("Nivel no válido");
        }
    }
}

// Ejecución
$nivel = 'dificil'; // Cambia a 'facil' o 'dificil'

$personaje = PersonajeFactory::crearPersonaje($nivel);
$personaje->atacar();
$personaje->velocidad();
