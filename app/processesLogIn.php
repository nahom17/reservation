<?php
//ckecked 2
include_once("../Incl/session.php");
include_once("../Incl/dbconnection.php");

$dbconnect = new dbconnection();
$password=$dbconnect->takeThepassword($_POST['email']);

if ($password == "don't mess with developer"){
    //the user should verified to be login
    $_SESSION['loggedin'] = 0;
    //the user must be verify to login
    header("Location:../LogIn.php?error=2");
}
else {
    if (password_verify($_POST['password1'] , $password )) {
        //the session varaible fills that you logged
        $_SESSION['loggedin'] = 1;
        $_SESSION['user_email'] =  $_POST['email'];
        // the user_id also saved in the session data

        $_SESSION['user_id']=$dbconnect->takeUserId($_POST['email']);
        header("Location:../app/deepLogIn.php");
    } else {
        $_SESSION['loggedin']= 0;
        header("Location:../LogIn.php?error=1");
    }

}
//all checked

?>
