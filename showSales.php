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
        <h2>Таблица: Продажби</h2>
        <?php
        include 'config.php';
        $query = "SELECT sales.saleId, sales.saleDate, cars.model, CONCAT(clients.firstName, ' ', clients.lastName) AS clientName, CONCAT(employees.firstName, ' ', employees.lastName) AS employeeName FROM sales
                JOIN cars ON sales.carId = cars.carId
                JOIN clients ON sales.clientId = clients.clientId
                JOIN employees ON sales.employeeId = employees.employeeId
                ORDER BY sales.saleDate DESC";
        $result = mysqli_query($dbConn, $query);
        echo "<table border = '1'>";
        echo "<tr><th>ID</th><th>Служител</th><th>Клиент</th><th>Модел</th><th>Дата</th></tr>";
        while($row = mysqli_fetch_array($result)) 
        {
            echo "<tr><td>{$row['saleId']}</td><td>{$row['employeeName']}</td><td>{$row['clientName']}</td><td>{$row['model']}</td><td>{$row['saleDate']}</td></tr>";
        }
        echo "</table>";
        ?>
        <div class="back-button">
        <a href="index.php">Към началната страница</a>
        </div>
        </div>
    </body>
</html>
