<?php
include_once("Incl/dbconnection.php");



$dbconnection=new dbconnection();
$sql = "DELETE FROM ready WHERE rea_id=:readyid";
$query = $dbconnection -> prepare($sql);
$query->bindParam(":readyid",$_GET['rea_id']);
$query ->execute();

header("Location:app/deepLogIn.php");
?>