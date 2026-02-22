<?php 
mysqli_report(MYSQLI_REPORT_OFF);
error_reporting(E_ALL & ~E_WARNING);

$con = mysqli_connect('localhost', 'root', '', 'szczyty'); //polaczenie z baza
$res = mysqli_query($con, 'SELECT * FROM szczyty');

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
</head>
<body>
    <?php while($rows = mysqli_fetch_assoc($res)){ ?>
        <p><?= $rows['nazwa'] ?></p>
        <?php } ?>
</body>
</html>