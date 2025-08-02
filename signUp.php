<?php
include_once('Incl/session.php');

$error = 0 ;
if(isset($_GET['error']))
    $error = $_GET['error'];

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
        label ,h3 {
            color: white;
        }
    </style>
    <title>SignUp</title>
</head>
<body>


<div class="container">
    <div class="row">
        <div class="col-sm">
        </div>
        <br>
        <br>
        <div class="col-sm" >
            <?php
            if ($error == 1)
            {
                echo "<div class='alert alert-danger' role='alert'>";
                echo "You have Entered two different passwords!!!";
                echo "</div>";
            } elseif ($error == 2)
            {
                echo "<div class='alert alert-danger' role='alert'>";
                echo "the email is exist use another email";
                echo "</div>";
            }
            ?>
            <br>
            <br>
            <br>
            <svg class="bi" width="32" height="32" fill="currentColor">
                <use xlink:href="bootstrap-icons.svg#heart-fill"/>
            </svg>

            <h3>Create an account</h3>
            <form method="post" action="app/processesRegistration.php">
                <div class="form-group">
                    <label for="email">Email address</label>
                    <input type="email" class="form-control" id="email" aria-describedby="emailHelp" name="email" placeholder="example@example.com" required>
                </div>
                <div class="form-group">

                    <label for="Password1">Password</label>

                    <input type="password" class="form-control" id="Password1" name="password1" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{6,}" title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters"  required>

                </div>
                <div class="form-group">
                    <label for="Password2">Confirm Password</label>
                    <input type="password" class="form-control" id="Password2" name="password2" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{6,}" title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters"  required>
                </div>

                <button type="submit" class="btn btn-primary">SignUp</button>
            </form>
            <a href="passwordforgotten.php" style="color:white;">password forgotten?</a>
        </div>
        <div class="col-sm">
        </div>
    </div>
</div>

</body>
</html>