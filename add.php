<?php

require 'connect.php';

$festname = $_POST['festname'] ?? '';
$days = $_POST['days'] ?? '';
$cid = $_POST['cid'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
$stmt = $pdo -> prepare('INSERT INTO exam_festivals(festival_name,days,city_id) values(:festname,:days,:cid);');
$stmt -> bindparam(':festname',$festname,PDO::PARAM_STR);
$stmt -> bindvalue(':days',(int)$days,PDO::PARAM_INT);
$stmt -> bindvalue(':cid',(int)$cid,PDO::PARAM_INT);
$stmt -> execute();
}
header('Location: index.php')
?>
