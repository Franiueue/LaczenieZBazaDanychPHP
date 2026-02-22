<?php 
mysqli_report(MYSQLI_REPORT_OFF);
error_reporting(E_ALL & ~E_WARNING);

$con = mysqli_connect('localhost', 'root', '', 'przepisy'); //polaczenie z baza
$res = mysqli_query($con, 'SELECT * FROM potrawy');

if(!$con){ // sprawdzanie polaczenia z baza
    echo "<p id='err'>Bład polaczenia z baza danych. kod(".mysqli_connect_errno().")</p>";
}else{
    echo "<p id='con'>Połaczono z baza danych</p>";
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        #err, #con{
            width: 350px;
            background-color: green;
            color: white;
            text-align: center;
            margin: 10px auto;
        }

        #err{
            background-color: red;
        }

        div{
            border: 1px solid black;
            width: 400px;
            text-align: center;
            margin: 10px auto;
        }
    </style>
</head>
<body>
    <div>
        <?php 
        //     $num_rows = mysqli_num_rows($res);
        // if(mysqli_num_rows($res)>0){
        //     while($rows = mysqli_fetch_assoc($res)){ //wyswietlenie danych z bazy
        //         echo "<p>".$rows['idPotrawy']." ".$rows['nazwa']." ".$rows['kalorie']."</p>";
        //     }
        // }
        
        // echo "<p>Ilosc rekordow pobranych z db: ".$num_rows."</p>";
        ?>

        <!-- zapis krotki -->
        <?php while($rows = mysqli_fetch_assoc($res)){ ?>
        <p><?= $rows['nazwa'] ?></p>
        <?php } ?>
        <p><?= $num_rows ?></p>
    </div>
    <?php mysqli_close($con); //zamkniecie polaczenia z baza ?>
</body>
</html>