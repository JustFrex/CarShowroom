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
        <h2>Избери марка за редакция:</h2>
        <form method="post">
        <select name="brandId">
        <?php
        include 'config.php';
        $result = mysqli_query($dbConn, "SELECT * FROM brands");
        while($row = mysqli_fetch_array($result)) 
        {
            echo "<option value='{$row['brandId']}'>{$row['brandName']}</option>";
        }
        ?>
        </select>
        <input type="submit" name="choose" value="Избери">
        </form>
        <?php
        if (isset($_POST['choose'])) 
        {
            $brandId = $_POST['brandId'];
            $result = mysqli_query($dbConn, "SELECT * FROM brands WHERE brandId=$brandId");
            $brand = mysqli_fetch_array($result);
        ?>
        <form method="post">
        <input type="hidden" name="brandId" value="<?php echo $brand['brandId']; ?>">
        Марка: <input type="text" name="brandName" value="<?php echo $brand['brandName']; ?>"><br>
        <input type="submit" name="update" value="Запази">
        </form>
        <?php
        }
        if (isset($_POST['update'])) 
        {
            $brandID = $_POST['brandId'];
            $brandName = $_POST['brandName'];
            $result = mysqli_query($dbConn, "UPDATE brands SET brandName='$brandName' WHERE brandId=$brandID");
            echo "Марката е обновена успешно!";
        }
        ?>
        <div class="back-button">
        <a href="index.php">Към началната страница</a>
        </div>
        </div>
    </body>
</html>
