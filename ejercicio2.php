<?php

// Interfaz esperada por Windows 10
interface Archivo {
    public function abrir();
}

// Clase incompatible (Windows 7)
class ArchivoWindows7 {
    public function abrirArchivoAntiguo() {
        echo "Abriendo archivo con formato antiguo de Windows 7.\n";
    }
}

// Adaptador
class AdaptadorWindows7 implements Archivo {
    private $archivoWin7;

    public function __construct(ArchivoWindows7 $archivoWin7) {
        $this->archivoWin7 = $archivoWin7;
    }

    public function abrir() {
        // Adapta la llamada al método antiguo
        $this->archivoWin7->abrirArchivoAntiguo();
    }
}

// Cliente
function abrirArchivoEnWindows10(Archivo $archivo) {
    $archivo->abrir();
}

// Uso
$archivoAntiguo = new ArchivoWindows7();
$adaptador = new AdaptadorWindows7($archivoAntiguo);

abrirArchivoEnWindows10($adaptador);
