<?php
session_start();
session_destroy();
unset($_SESSION['Loggedin']);
unset($_SESSION['user_email']);
header("Location: index.php");
