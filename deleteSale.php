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
        <h2>Изтриване на продажба:</h2>
        <form method="post">
            <select name="saleId">
                <?php
                include 'config.php';
                $result = mysqli_query($dbConn, "SELECT sales.saleId, clients.firstName, clients.lastName, cars.model FROM sales
                                JOIN clients ON sales.clientId=clients.clientId
                                JOIN cars ON sales.carId=cars.carId");
                while($row = mysqli_fetch_array($result)) 
                {
                    echo "<option value='{$row['saleId']}'>Продажба #{$row['saleId']} - {$row['firstName']} {$row['lastName']} ({$row['model']})</option>";
                }
                ?>
            </select>
            <input type="submit" name="delete" value="Изтрий">
        </form>
        <?php
        if (isset($_POST['delete'])) 
        {
            $saleId = $_POST['saleId'];
            $result = mysqli_query($dbConn, "SELECT carId FROM sales WHERE saleId=$saleId");
            $row = mysqli_fetch_array($result);
            $carId = $row['carId'];
            $result = mysqli_query($dbConn, "UPDATE cars SET status='available' WHERE carId=$carId");
            $result = mysqli_query($dbConn, "DELETE FROM sales WHERE saleId=$saleId");
            echo "Продажбата е изтрита!";
        }
        ?>
        <div class="back-button">
        <a href="index.php">Към началната страница</a>
        </div>
        </div>
    </body>
</html>
