<!DOCTYPE html>
<!--
Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHPWebPage.php to edit this template
-->
<html>
    <head>
        <meta charset="UTF-8">
        <link rel="stylesheet" href="style.css">
        <title></title>
    </head>
    <body>
        <div class="container">
        <h2>Избери позиция за редакция:</h2>
        <form method="post">
        <select name="positionId">
        <?php
        include 'config.php';
        $result = mysqli_query($dbConn, "SELECT * FROM positions");
        while($row = mysqli_fetch_array($result)) 
        {
            echo "<option value='{$row['positionId']}'>{$row['positionName']}</option>";
        }
        ?>
        </select>
        <input type="submit" name="choose" value="Избери">
        </form>
        <?php
        if (isset($_POST['choose'])) 
        {
            $positionId = $_POST['positionId'];
            $result = mysqli_query($dbConn, "SELECT * FROM positions WHERE positionId=$positionId");
            $position = mysqli_fetch_array($result);
        ?>
        <form method="post">
            <input type="hidden" name="positionId" value="<?php echo $position['positionId']; ?>">
            Позиция: <input type="text" name="positionName" value="<?php echo $position['positionName']; ?>"><br>
            <input type="submit" name="update" value="Запази">
        </form>
        <?php
        }
        if (isset($_POST['update'])) 
        {
            $positionName = $_POST['positionName'];
            $positionId = $_POST['positionId'];
            $result = mysqli_query($dbConn, "UPDATE positions SET positionName='$positionName' WHERE positionId=$positionId");
            echo "Позицията е обновена!";
        }
        ?>
        <div class="back-button">
        <a href="index.php">Към началната страница</a>
        </div>
        </div>
    </body>
</html>
