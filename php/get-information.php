<?php
require 'config.php';
require './database.php';

$db = new Database();
$con = $db->conectar();
//echo '<script>console.log('+$row['monto']+')</script>';
$busqueda = $con->prepare("SELECT * FROM `transactions`;");
$busqueda->execute();
$resultado = $busqueda->fetchAll();
foreach ($resultado as $res) {
    $arr[] = $res;
}
echo json_encode($arr);
?>