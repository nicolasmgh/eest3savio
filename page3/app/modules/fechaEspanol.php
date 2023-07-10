<?php

function fechaEspanol($fecha)
{
    $fecha = substr($fecha, 0, 10);

    $numeroDia = $fecha[0] . $fecha[1];
    $mes = $fecha[3] . $fecha[4];

    // $numeroDia = date('j', strtotime($numeroDia));
    // $numeroDia = date('j', strtotime($fecha));

    // $mes = date('F', strtotime($fecha));
    // $anio = date('Y', strtotime($fecha));

    $anio = $fecha[6] . $fecha[7] . $fecha[8] . $fecha[9];

    $meses_ES = array("enero", "febrero", "marzo", "abril", "mayo", "junio", "julio", "agosto", "septiembre", "octubre", "noviembre", "diciembre");
    // $meses_EN = array("January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December");
    // $nombreMes = str_replace($meses_EN, $meses_ES, $mes);

    return $numeroDia . " de " . $meses_ES[intval($mes) - 1] . " de " . $anio;
}
