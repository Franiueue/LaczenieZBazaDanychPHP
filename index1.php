<?php 
$con = mysqli_connect('localhost', 'root', '','szczyty');
$res = mysqli_query($con, 'SELECT * FROM szczyty');
if(!$con){
    die('Bład polaczenia z baza danych'.mysqli_connect_errno($con));
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        html{
            background-color: #3a3838;
            color: white;
        }
        .container{
            background-color: black;
            color: white;
            margin: 0 auto;
            height: 150px;
            width: 350px;
            text-align: center;
            align-content: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <form action="index1.php" method="post">

            <label for="id">Wybierz id:</label>
            <select name="id" id="id">
                <?php while($rows=mysqli_fetch_array($res)){?>
                <option value="<?= $rows[0] ?>"> <?= $rows[0] ?></option>
                <?php } ?>
            </select>
            <button>wyslij</button>
            <!-- <pre><?= var_dump($_POST) ?></pre> -->
        </form>
        <?php 
        // $id=$_POST['id'];
        $rez2 = mysqli_prepare($con, 'SELECT nazwa FROM szczyty WHERE id= ?');
        mysqli_stmt_bind_param($rez2, 's', $_POST['id']);
        mysqli_stmt_execute($rez2);
        $rez3 = mysqli_stmt_get_result($rez2);
        $row = mysqli_fetch_assoc($rez3);
        // $rez3 = mysqli_fetch_assoc($rez2);
        ?>
        <p><?= $row['nazwa'] ?></p>
    </div>
</body>
</html>