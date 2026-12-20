<?php

    function calcularMantenimiento($horas_uso) {

    if ($horas_uso >= 250) {
        return " Mantenimiento requerido";
    } else {
        return " Equipo operativo ";
    }    
  }

  echo "Equipo con 120h" . calcularMantenimiento(120) . "<br>";
  echo "Equipo con 200h" . calcularMantenimiento(300) . "<br>";
?>