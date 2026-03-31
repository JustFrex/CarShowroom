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
        <h2>Избери продажба:</h2>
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
            <input type="submit" name="choose" value="Избери">
        </form>
        <?php
        if (isset($_POST['choose'])) 
        {
            $saleId = $_POST['saleId'];
            $result = mysqli_query($dbConn, "SELECT * FROM sales WHERE saleId=$saleId");
            $sale = mysqli_fetch_array($result);
        ?>
        <form method="post">
            <input type="hidden" name="saleId" value="<?php echo $sale['saleId']; ?>">
            <input type="hidden" name="oldCarId" value="<?php echo $sale['carId']; ?>">
            Клиент:
            <select name="clientId">
                <?php
                $clients = mysqli_query($dbConn, "SELECT * FROM clients");
                while($c = mysqli_fetch_array($clients))
                {
                    $selected = ($c['clientId'] == $sale['clientId']) ? "selected" : "";
                    echo "<option value='{$c['clientId']}' $selected>{$c['firstName']} {$c['lastName']}</option>";
                }
                ?>
            </select><br>
            Автомобил:
            <select name="carId">
                <?php
                $cars = mysqli_query($dbConn, "SELECT * FROM cars WHERE status='available' OR carId={$sale['carId']}");
                while($car = mysqli_fetch_array($cars)) 
                {
                    $selected = ($car['carId'] == $sale['carId']) ? "selected" : "";
                    echo "<option value='{$car['carId']}' $selected>{$car['model']} ({$car['year']})</option>";
                }
                ?>
            </select><br>
            Служител:
            <select name="employeeId">
                <?php
                $employees = mysqli_query($dbConn, "SELECT * FROM employees
                    JOIN positions ON employees.positionId = positions.positionId  
                    WHERE positions.positionName = 'Salesman'");
                while($e = mysqli_fetch_array($employees)) 
                {
                    $selected = ($e['employeeId'] == $sale['employeeId']) ? "selected" : "";
                    echo "<option value='{$e['employeeId']}' $selected>{$e['firstName']} {$e['lastName']}</option>";
                }
                ?>
            </select><br>
            Дата на продажба: <input type="date" name="saleDate" value="<?php echo $sale['saleDate']; ?>"><br>
            <input type="submit" name="update" value="Запази">
        </form>
        <?php
        }
        if (isset($_POST['update'])) 
        {
            $clientId = $_POST['clientId'];
            $oldCarId = $_POST['oldCarId'];
            $newCarId = $_POST['carId'];
            $employeeId = $_POST['employeeId'];
            $saleDate = $_POST['saleDate'];
            $saleId = $_POST['saleId'];
            $result = mysqli_query($dbConn, "UPDATE cars SET status='available' WHERE carId=$oldCarId");
            $result = mysqli_query($dbConn, "UPDATE cars SET status='sold' WHERE carId=$newCarId");
            $sql = "UPDATE sales SET 
            clientId=$clientId,
            carId=$newCarId,
            employeeId=$employeeId,
            saleDate='$saleDate'
            WHERE saleId=$saleId";
            if ($result = mysqli_query($dbConn, $sql))
            {
                echo "Данните са обновени успешно!";
            } 
            else 
            {
                echo "Грешка";
            }
        }
        ?>
        <div class="back-button">
        <a href="index.php">Към началната страница</a>
        </div>
        </div>
    </body>
</html>
