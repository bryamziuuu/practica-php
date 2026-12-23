<?php
/**
 * Etapa 1 - Lección 1: Variables, salida y condicionales.
 * Contexto: control rápido de batería para montacargas (OUTKARGO).
 */

//Con este ejercicio se busca retomar el el habito de uso de condicionales y retomar la sintaxys de Php 

// En php, al declarar una variable se hace con el signo "$"
// para imprimir se usa la palabra reservada "echo"
//toda sentencia se cierra con punto y coma (;)



// Datos base del turno y del equipo
$operador = "Bryam";
$sede = "Bogotá";
$nivel_bateria = 7;

// Saludo inicial (las comillas dobles interpolan variables en PHP)
echo "Hola $operador, bienvenido a la sede de $sede.<br>";

// Evaluación del estado de batería
if ($nivel_bateria < 20) {
    echo "CRÍTICO: Enviar equipo a zona de carga de inmediato.";
} elseif ($nivel_bateria < 50) {
    echo "PRECAUCIÓN: Batería media, planificar carga.";
} else {
    echo "ÓPTIMO: Equipo listo para operar.";
}

// Notas de repaso (fuera de la lógica principal):
// - Las variables inician con '$'.
// - La concatenación de cadenas usa '.' (y las sentencias cierran con ';').
?>