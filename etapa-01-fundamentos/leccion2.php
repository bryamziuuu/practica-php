<?php

$reportes = [
    ["equipo" => "001", "falla" => "No prende el equipo", "prioridad" => "Alta"],
    ["equipo" => "002", "falla" => "Pantalla dañada", "prioridad" => "Alta"],
    ["equipo" => "003", "falla" => "Teclado no responde", "prioridad" => "Baja"]
];
    foreach($reportes as $reportes)
        if ($reportes["prioridad"] == "Alta"){
            echo "Prioridad alta: El equipo " . $reportes["equipo"] . " tiene la falla: " . $reportes["falla"] . " ATENDER DE FORMA INMEDIATA" . "<br>";
        }
?> 