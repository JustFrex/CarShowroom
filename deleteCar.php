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
        <h2>Изтриване на автомобил:</h2>
        <form method="post">
            <select name="carId">
                <?php
                include 'config.php';
                $result = mysqli_query($dbConn, "SELECT * FROM cars");
                while($row = mysqli_fetch_array($result)) 
                {
                    echo "<option value='{$row['carId']}'>{$row['model']} ({$row['year']})</option>";
                }
                ?>
            </select>
            <input type="submit" name="delete" value="Изтрий">
        </form>
        <?php
        if (isset($_POST['delete'])) 
        {
            $carId = $_POST['carId'];
            $result = mysqli_query($dbConn, "DELETE FROM cars WHERE carId=$carId");
            echo "Автомобилът е изтрит!";
        }
        ?>
        <div class="back-button">
        <a href="index.php">Към началната страница</a>
        </div>
        </div>
    </body>
</html>
