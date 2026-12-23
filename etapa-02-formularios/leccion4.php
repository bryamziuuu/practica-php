<?php
$mensaje = "";

// el method="POST" sirve para ocultar el cuerpo de la peticion (sirve para registrar informacion o contraseñas)
// el "name" delinput sirve para el nombre que se le da al atributo el cual php atrapa el dato en $_POST["horas_uso"]


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $operador = $_POST["operador"] ?? "";
    $sede = $_POST["sede"] ?? "";
    $horas_uso = $_POST["horas_uso"];
  


    // Validamos que no vengan vacíos
    if (!empty($operador) && !empty($horas_uso)) {
        if ($horas_uso >= 250) {
        $mensaje = "Inspeccion registrada: El operador $operador registro: $horas_uso horas de uso desde la sede de $sede. Necesario hacer un mantenimiento preventivo.";
    } else{
        $mensaje = "Inspeccion registrada: El operador $operador registro: $horas_uso horas de uso desde la sede de $sede. Operacion normal.";
        }
    } else {
        $mensaje = "Error: Campos obligatorios";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Inspección de Montacargas - OUTKARGO</title>
</head>
<body>
    <h2>Registrar Inspección de Montacargas</h2>

    <form method="POST" action="">
        <label>Operador:</label><br>
        <input type="text" name="operador" placeholder="Ej: Javier Martinez"><br><br>

        <label>Sede</label><br>
        <select name="sede">
         <option value="Bogotá">Bogotá</option>
         <option value="Medelli">Medellin</option>
         <option value="Cali">Cali</option>
         </select><br><br>

        <label>Horas de uso</label><br>
        <input type="number" name="horas_uso" min="0" placeholder="Ej: 250 horas"><br><br>

        <button type="submit">Registrar inspección</button>
    </form>

    <?php if ($mensaje != ""): ?>
        <p><strong><?php echo $mensaje; ?></strong></p>
    <?php endif; ?>
</body>
</html>