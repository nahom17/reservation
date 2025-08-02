<?php
include_once('../Incl/session.php');
include_once('../Incl/dbconnection.php');

$devid = $_GET['devid'];
$dbconnection = new dbconnection();
$sql = "INSERT INTO ready (rea_userid, rea_devid, rea_from, rea_to)VALUES(:uid,:did,:ufrom,:uto)";
$query = $dbconnection -> prepare($sql);
$query->bindParam(":uid",$_SESSION['user_id']);
$query->bindParam(":did",$devid);
$query->bindParam(":ufrom",$_POST['rea_from'.$devid]);
$query->bindParam(":uto",$_POST['rea_to'.$devid]);
$query->execute();

header('Location:deepLogIn.php');
