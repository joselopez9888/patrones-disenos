<?php

// Estrategia (interfaz)
interface EstrategiaSalida {
    public function mostrar(string $mensaje): void;
}

// Estrategia concreta: Consola
class SalidaConsola implements EstrategiaSalida {
    public function mostrar(string $mensaje): void {
        echo "Consola: $mensaje\n";
    }
}

// Estrategia concreta: JSON
class SalidaJSON implements EstrategiaSalida {
    public function mostrar(string $mensaje): void {
        echo json_encode(["mensaje" => $mensaje]) . "\n";
    }
}

// Estrategia concreta: TXT
class SalidaTXT implements EstrategiaSalida {
    private $archivo;

    public function __construct(string $archivo = "salida.txt") {
        $this->archivo = $archivo;
    }

    public function mostrar(string $mensaje): void {
        file_put_contents($this->archivo, "Archivo TXT: $mensaje\n", FILE_APPEND);
        echo "Mensaje guardado en archivo: {$this->archivo}\n";
    }
}

// Contexto
class Mensajero {
    private EstrategiaSalida $estrategia;

    public function __construct(EstrategiaSalida $estrategia) {
        $this->estrategia = $estrategia;
    }

    public function setEstrategia(EstrategiaSalida $estrategia): void {
        $this->estrategia = $estrategia;
    }

    public function enviar(string $mensaje): void {
        $this->estrategia->mostrar($mensaje);
    }
}