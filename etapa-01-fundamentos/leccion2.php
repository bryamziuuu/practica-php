<?php
/**
 * Etapa 1 - Lección 2: Arreglos asociativos y foreach.
 * Contexto: filtrado de reportes de falla con prioridad alta (OUTKARGO).
 */

// En esta leccion se aprende a recorrer los arrays o arreglos
//para recorrer un arreglo, se usa la palabra reservada "foreach", es necesario que cuando se recorra, llamar el elemento de forma singular 
//se uso una condicional el cual permitiera filtrar el equipo que tiene falla alta

// Lista de reportes; cada elemento es un arreglo asociativo con los campos del caso
    $reportes = [
        ["equipo" => "001", "falla" => "No prende el equipo", "prioridad" => "Alta"],
        ["equipo" => "002", "falla" => "Pantalla dañada", "prioridad" => "Alta"],
        ["equipo" => "003", "falla" => "Teclado no responde", "prioridad" => "Baja"],
    ];

// Recorremos el arreglo usando singular para cada reporte individual
    foreach ($reportes as $reporte) {
        if ($reporte["prioridad"] === "Alta") {
         echo "Prioridad alta: El equipo "
             . $reporte["equipo"]
             . " tiene la falla: "
             . $reporte["falla"]
             . " ATENDER DE FORMA INMEDIATA<br>";
     }
    }
?>