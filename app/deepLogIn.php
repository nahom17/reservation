<?php
include_once('../Incl/dbconnection.php');
include_once('../Incl/top.php');

if($_SESSION['loggedin'] == 0) {
    header("Location:../LogIn.php?error=3");
    }
$reservedappid = 0;
if(isset($_GET['devid']))
    $reservedappid=$_GET['devid'];

?>
<!---contect section---->
    <section>
        <h1>U bent in gelogd, reserveer hier uw apparaat</h1>
    </section>
<section>
    ready for reservation
<br>
    <section>





<div class="accordion" id="accordionExample">

<?php
$dbconnect = new dbconnection();

$sql = "SELECT * FROM devices ";
$query = $dbconnect -> prepare($sql);
$query->execute();
$teller=1;

while ($recset = $query->fetch(PDO::FETCH_ASSOC)){
    $showclass="";
    $truefalsecollapse="false";
    //when collaps closed
    $collapsedstate="collapsed";
    if($recset['dev_id'] == $reservedappid){
        $showclass="show";
        $truefalsecollapse="true";
        $collapsedstate="";
    }
    ?>

    <div class="accordion-item" id="accordionExample">
        <!---this code should be repeated -->
        <div class="card">
            <div class="accordion-header" id="heading<?=$teller?>">
                <h2 class="mb-0">
                    <button class="btn btn-link btn-block text-left" type="button" data-toggle="collapse" data-target="#collapse<?=$teller?>" aria-expanded="false" aria-controls="collapse<?php echo $teller ?>">
                        <?php echo $recset['dev_name']." <br> <b>op te halen in</b>  : ".$recset['dev_place'].")"; ?>
                    </button>
                </h2>
            </div>

            <div id="collapse<?=$teller?>" class="accordion-collapse collapse<?=$showclass?>" aria-labelledby="heading<?=$teller?>" data-bs-parent="#accordionExample">
                <div class="accordion-body">
                    <?php
                    // in de variable $nu staat de datum en het tijdstip van het laden van dde pagina
                            $nu=date('y-m-d H:i:s');
                            $sql2 = "SELECT * FROM ready WHERE rea_devid=:devid AND (rea_from >:now1 OR rea_to >:now2)";
                            $query2=$dbconnect -> prepare($sql2);
                            $query2->bindParam(":devid", $recset['dev_id']);
                            $query2->bindParam(":now1", $nu);
                            $query2->bindParam(":now2", $nu);
                            $query2->execute();

                            while ($noah=$query2->fetch(PDO::FETCH_ASSOC)) {
                                echo "<div>" . "gereserveered    vanaf" . strftime(" %A %e %B  %Y om  %H:%M uur", strtotime($noah['rea_from'])) . " tot" . strftime(" %A %e %B %Y om %H:%M uur", strtotime($noah['rea_to'])) . "</div>" . "&nbsp";
                                if ($_SESSION['user_id'] == $noah['rea_userid']) {


                                    echo "<a class='btn btn-danger btn-sm' href='Delete_Reserved.php?reaid={$noah['rea_id']}&devid={$recset['dev_id']}'>Wis</a>";
                                    if ($_SESSION['user_id'] == $noah['rea_userid']) {
                                        echo "<button type='button' class='btn btn-info btn-sm' onclick='Edit_Reserved({$noah['rea_id']})'>Edit</button>";

                                       /* $dayteller=0;
                                        while(strtotime($noah['rea_from'].' + '.$dayteller.'days') <= strtotime($noah['rea_to'])){
                                            if($disableddays <> "")
                                                $disableddays.=",";
                                            $disableddays.="moment('".date('m/d/y',strtotime($noah['rea_from'].' +' .$dayteller.' days'))."')";
                                            $dayteller++;*/

                                        }

                                    }


                            }

                                ?>
                    <!---here form to reserve the devices--->
                    <section>
                        <form action="readyreserve.php?devid=<?=$recset['dev_id']?>" method="post">
                            <div class="row">
                                <div class="col">
                                    <input type="hidden" class="form-control" name="devid<?=$recset['dev_id']?>" value="<?=$recset['dev_id']?>">
                                    <input type="hidden" class="form-control" name="userid<?=$recset['dev_id']?>" value="<?=$_SESSION['user_id']?>">

                                </div>
                                <div class="col">
                                    <label>
                                        <input type="datetime-local" class="form-control" name="datumvanaf_<?=$recset['dev_id']?>" placeholder="">
                                    </label>
                                </div>
                                <div class="col">
                                    <label>
                                        <input type="datetime-local" class="form-control" name="datumtot_<?=$recset['dev_id']?>" placeholder="">
                                    </label>
                                </div>
                                <div class="col">
                                    <input type="submit" class="btn btn-success" name="submit_<?=$recset['dev_id']?>" value="reserveer">
                                    <input type="reset" class="btn btn-outline-warning" name="reset_<?=$recset['dev_id']?>" value="Reset">
                                </div>





                            </div>
                        </form>

                    </section>


                </div>
            </div>
        </div>
<?php
    $teller++;

} ?>
    </div
</section>
<br>

    <?php
    include_once('../Incl/bottom.php');

    ?>