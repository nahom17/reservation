<?php
include_once('../Incl/session.php');
include_once('../Incl/dbconnection.php');

$verificationcode = $_GET['id'];

$verificationcode_explode = explode("ftsnt",$verificationcode);
$userid = $verificationcode_explode[0];
$hashpart = $verificationcode_explode[1];


$dbconnect=new dbconnection();
$numberfound = $dbconnect->verifyUser($userid,$hashpart);
if ($numberfound == 1){
    header("Location:../LogIn.php?verified=1");
}else{
    header("Location:../signUp.php?error=3");
}
