<?php
/**
 * Etapa 1 - Lección 3: Funciones y retorno de valores (return).
 * Contexto: regla de mantenimiento preventivo según horas de uso (OUTKARGO).
 */

//Aqui se conocen las funciones, utilizando nuevamente las condicionales segun la hora de uso

// Recibe las horas acumuladas del equipo y devuelve el estado correspondiente
function calcularMantenimiento($horas_uso) {
    if ($horas_uso >= 250) {
        return "Mantenimiento requerido";
    } else {
        return "Equipo operativo";
    }
}

// Llamadas de prueba (se concatena con '.' porque la función retorna texto, no lo imprime)
echo "Equipo con 120h: " . calcularMantenimiento(120) . "<br>";
echo "Equipo con 300h: " . calcularMantenimiento(300) . "<br>";

?>