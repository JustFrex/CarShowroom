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
        <h2>Последни 5 продажби по цена:</h2>
        <?php
        include 'config.php';
        $query = "SELECT sales.saleDate, cars.model, cars.year, cars.price, clients.firstName, clients.lastName, employees.firstName AS empFirst, employees.lastName AS empLast FROM sales
                JOIN cars ON sales.carId = cars.carId
                JOIN clients ON sales.clientId = clients.clientId
                JOIN employees ON sales.employeeId = employees.employeeId
                ORDER BY cars.price DESC, sales.saleDate DESC LIMIT 5";
        $result = mysqli_query($dbConn, $query);
        echo "<table border='1'>";
        echo "<tr><th>Служител</th><th>Клиент</th><th>Модел</th><th>Година</th><th>Цена</th><th>Дата на продажба</th></tr>";
        $hasSales = false;
        while($row = mysqli_fetch_array($result)) 
        {
            $hasSales = true;
            echo "<tr><td>{$row['empFirst']} {$row['empLast']}</td><td>{$row['firstName']} {$row['lastName']}</td><td>{$row['model']}</td><td>{$row['year']}</td><td>{$row['price']}</td><td>{$row['saleDate']}</td></tr>";      
        }
        echo "</table>";
        if (!$hasSales) 
        {
            echo "Няма продажби в системата.";
        }
        ?>
        <div class="back-button">
        <a href="index.php">Към началната страница</a>
        </div>
        </div>
    </body>
</html>
