<?php
include_once('Incl/session.php');

$error = 0;
if(isset($_GET['error']))
    $error = $_GET['error'];
$verified = -1;
if(isset($_GET['verified']))
    $verified = $_GET['verified'];

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/css/bootstrap.min.css" integrity="sha384-TX8t27EcRE3e/ihU7zmQxVncDAy5uIKz4rEkgIXeMed4M0jlfIDPvg6uqKI2xXr2" crossorigin="anonymous">
    <style>
        body{
            background:url("images/signUp.jpg");

        }
        label {
            color:green;
        }

    </style>
    <title>LogIn</title>
</head>
<body>


<div class="container">
    <div class="row">
        <div class="col-sm">
        </div>
        <br>
        <br>
        <div class="col-sm" >


            <h3>LogIn</h3>
            <div class="card" style="width: 18rem;">
               <!-- <img src="..." class="card-img-top" alt="...">-->
                <div class="card-body">
                    
                    <h5 class="card-title">LogIn</h5>
                    <?php
                    if ($error == 1)
                    {
                        echo "<div class='alert alert-danger' role='alert'>";
                        echo "the combination of email and password not found please try again or create a new account!!!";
                        echo "</div>";
                    }
                    elseif ($error== 2)
                    {
                        echo "<div class='alert alert-danger' role='alert'>";
                        echo "your login is not verified so please verify your registration via your email message";
                        echo "</div>";
                    }
                    elseif ($error == 3)
                    {
                        echo "<div class='alert alert-danger' role='alert'>";
                        echo "You must first log in to visit the requested page";
                        echo "</div>";

                    }
                    if ($verified == 1)
                    {
                        echo "<div class='alert alert-success' role='alert'>";
                        echo "your registration is verified you can login now";
                        echo "</div>";
                    }
                    elseif ($verified == 0)
                    {
                        echo "<div class='alert alert-info' role='alert'>";
                        echo "Your registration has been successfully received: check your e-mail to finalize your registration";
                        echo "</div>";
                    }
                    ?>
                    <form method="POST" action="app/processesLogIn.php">
                        <div class="form-group">
                            <label for="email">Email address</label>
                            <input type="email" class="form-control" id="email" aria-describedby="emailHelp" name="email" placeholder="example@example.com" required>
                            <small id="emailHelp" class="form-text text-muted"></small>
                        </div>
                        <div class="form-group">

                            <label for="Password1">Password</label>
                            <input type="password" class="form-control" id="Password1" name="password1" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{6,}" title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters"  required>

                        </div>
                        <button type="submit" class="btn btn-primary">LogIn</button>
                    </form>
                  <!--<a href="forgotPassword.php">Forgot your Password</a>-->
                    <br>
                    <small>Not a Member Yet</small>
                    <a href="signUp.php">sign up now</a>
                </div>
            </div>
        </div>
        <div class="col-sm">
        </div>
    </div>
</div>

</body>
</html>
