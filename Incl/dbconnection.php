<?php
// checked
class dbconnection extends PDO
{
    private string $host = "localhost";
    private string $dbname ="reservation";
    private string $user = "xampp";
    private string $pass = "80sKqZQZKuy9zKFo";

    public function __construct()
    {
        parent::__construct("mysql:host=".$this->host.";dbname=".$this->dbname."; charset=utf8",$this->user,$this->pass);
        $this->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
        //always disable emulated prepared statement when the MYSQL driver
        $this->setAttribute(PDO::ATTR_EMULATE_PREPARES,false );


    }
    public function checkEmailadres($email)
    {   $dbconnect = new dbconnection();
        $sql = "SELECT COUNT(*) FROM user WHERE user_email=:email";
        $query =$dbconnect -> prepare($sql);
        $query->bindParam(":email", $email);
        $query->execute();
        return $query->fetchColumn();
    }
    public function insertUser($email,$password): string
    {   $dbconnect = new dbconnection();
        $sql = "INSERT INTO  user(user_email,user_password)VALUES (:email,:password)";
        $query = $dbconnect->prepare($sql);
        $query->bindParam(":email", $email);
        $query->bindParam(":password",$password);
        $query->execute();
        return $dbconnect ->lastInsertId();
    }

    public function takeThepassword ($email): string
    {
        $dbconnect = new dbconnection();
        $sql = "SELECT user_password , user_status FROM user WHERE user_email=:email AND user_status=1";
        $query =$dbconnect -> prepare($sql);
        $query->bindParam(":email", $email);
        $query->execute();
        $recset= $query->fetch(PDO::FETCH_ASSOC);
        if ($recset['user_status'] == 1){
            //then the user verifyed and it can be the password directed to user
            return $recset['user_password'];
        }
        else {
            return "don't mess with developer ";
        }
    }
    public function takeUserId($email):int
    {   $dbconnect = new dbconnection();
        $sql = "SELECT user_id FROM user WHERE user_email=:email";
        $query =$dbconnect -> prepare($sql);
        $query->bindParam(":email", $email);
        $query->execute();
        return $query->fetchColumn();

    }
    public function verifyUser($id,$hash)
    {
        $dbconnect = new dbconnection();
        $pass = "%" . $hash . "%";
        $sql = "SELECT COUNT(*) FROM user WHERE user_id=:id AND user_password LIKE  :pass";
        $query =$dbconnect -> prepare($sql);
        $query->bindParam(":id", $id);
        $query->bindParam(":pass",$pass);
        $query->execute();
        $numberfound = $query->fetchColumn();
        switch ($numberfound) {
            case 1:
                //user satatus from 0 to 1
                $sql = "UPDATE user SET  user_status = 1 WHERE user_id=:id ";
                $query = $dbconnect->prepare($sql);
                $query->bindParam(":id", $id);
                $query->execute();

                break;
        }
        return $numberfound;
    }
}
?>;
