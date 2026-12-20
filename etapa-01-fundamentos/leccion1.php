<?php
 $operador = "Bryam";
 $sede = "Bogotá";
 $nivel_bateria = 7;

    echo "Hola $operador, bienvenido a la sede de $sede.";

    if ($nivel_bateria <20){
        echo "CRÍTICO: Enviar equipo a zona de carga de inmediato.";
    } else {
        if ($nivel_bateria >= 20 && $nivel_bateria < 50){
            echo "PRECAUCIÓN: Batería media, planificar carga.";
        } else {
            echo "ÓPTIMO: Equipo listo para operar.";
        }
    }

?>