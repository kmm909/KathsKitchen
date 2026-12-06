<?php

function Conectar()
{
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
return new mysqli("127.0.0.1:3308","root","7208","kathskitchen_bd");
}

function Cerrar($context)
{
    $context -> close();
}

function RegistrarError($exc, $accion)
{
    $context = Conectar();

    $error = $context -> real_escape_string($exc -> getMessage());
    $idUsuario = isset($_SESSION['ConsecutivoUsuario']) ? (int) $_SESSION['ConsecutivoUsuario'] : 'NULL';

    $sql = "CALL spRegistrarError('$error','$accion',$idUsuario)";
    $response = $context -> query($sql);

    Cerrar($context);
}
