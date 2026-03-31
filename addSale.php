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
        <h2>Добавяне на продажба:</h2>
        <form method="post">
            Клиент:
            <select name="clientId">
            <?php
            include 'config.php';
            $result = mysqli_query($dbConn, "SELECT * FROM clients");
            while($row = mysqli_fetch_array($result)) 
            {
                echo "<option value='{$row['clientId']}'>{$row['firstName']} {$row['lastName']}</option>";
            }
            ?>
            </select><br>
            Автомобил:
            <select name="carId">
            <?php
            $result = mysqli_query($dbConn, "SELECT * FROM cars WHERE status='available'");
            while($row = mysqli_fetch_array($result)) 
            {
                echo "<option value='{$row['carId']}'>{$row['model']} ({$row['year']})</option>";
            }
            ?>
            </select><br>
            Служител:
            <select name="employeeId">
            <?php
            $result = mysqli_query($dbConn, "SELECT * FROM employees
                    JOIN positions ON employees.positionId = positions.positionId  
                    WHERE positions.positionName = 'Salesman'");
            while($row = mysqli_fetch_array($result)) 
            {
                echo "<option value='{$row['employeeId']}'>{$row['firstName']} {$row['lastName']}</option>";
            }
            ?>
            </select><br>
            Дата на продажба: <input type="date" name="saleDate" id="saleDate" required><br>
            <input type="submit" value="Добави продажба" name="submit">
        </form>
        <?php
        if (isset($_POST["submit"])) 
        {
            $clientId = $_POST['clientId'];
            $carId = $_POST['carId'];
            $employeeId = $_POST['employeeId'];
            $saleDate = $_POST['saleDate'];
            $sql = "INSERT INTO sales (clientId, carId, employeeId, saledate)
            VALUES ($clientId, $carId, $employeeId, '$saleDate')";
            if ($result = mysqli_query($dbConn, $sql))
            {
                $result = mysqli_query($dbConn, "UPDATE cars SET status='sold' WHERE carId=$carId");
                echo "Продажбата е записана успешно!";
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
