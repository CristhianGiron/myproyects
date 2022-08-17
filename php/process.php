<?php
require 'config.php';
require './database.php';

$db = new Database();
$con = $db->conectar();
$json = file_get_contents('php://input');
$datos = json_decode($json, true);

print_r($datos);
if (is_array($datos)) {
    $id_transaccion = $datos['orderData']['id'];
    $monto = $datos['orderData']['purchase_units'][0]['amount']['value'];
    $status = $datos['orderData']['status'];
    $fecha = $datos['orderData']['update_time'];
    $fecha_nueva = date('Y-m-d H:i:s', strtotime($fecha));
    $email = $datos['orderData']['payer']['email_address'];
    $id_client = $datos['orderData']['payer']['payer_id'];
    $first_name = $datos['orderData']['payer']['name']['given_name'];
    $last_name = $datos['orderData']['payer']['name']['surname'];


    $busqueda = $con->prepare("SELECT * FROM `personas` WHERE `id`='$id_client';");
    $busqueda->execute();
    $resultado = $busqueda->fetchAll();
    $iscontent=0;
    foreach ($resultado as $res) {
        $iscontent++;
    }
    if ($iscontent> 0) {
        $sql = $con->prepare("INSERT INTO `transactions`(`id_transaccion`, `fecha`, `status`,`id_client`,`monto`) VALUES (?,?,?,?,?);");
        $sql->execute([$id_transaccion, $fecha_nueva, $status, $id_client, $monto]);
        $id = $con->lastInsertId();
    } else {
        #INSERT INTO `transactions`(`id`, `id_transaccion`, `fecha`, `status`, `email`, `id_client`, `monto`) VALUES ('[value-1]','[value-2]','[value-3]','[value-4]','[value-5]','[value-6]','[value-7]')
        $sql = $con->prepare("INSERT INTO `personas`(`id`, `firstName`, `lastName`, `Email`) VALUES (?,?,?,?);");
        $sql->execute([$id_client, $first_name, $last_name, $email]);
        //$id=$con->lastInsertId();
        $sql = $con->prepare("INSERT INTO `transactions`(`id_transaccion`, `fecha`, `status`,`id_client`,`monto`) VALUES (?,?,?,?,?);");
        $sql->execute([$id_transaccion, $fecha_nueva, $status, $id_client, $monto]);
        $id = $con->lastInsertId();
    }
}
//include 'enviar_email.php';
