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
        <h2>Топ 5 служители с най-много продажби:</h2>
        <?php
        include 'config.php';
        $query = "SELECT employees.employeeId, employees.firstName, employees.lastName, COUNT(sales.saleId) AS saleCount FROM employees
                LEFT JOIN sales ON employees.employeeId = sales.employeeId
                JOIN positions ON employees.positionId = positions.positionId 
                WHERE positions.positionName = 'Salesman'
                GROUP BY employees.employeeId
                ORDER BY saleCount DESC LIMIT 5";
        $result = mysqli_query($dbConn, $query);
        $hasData = false;
        echo "<table border='1'>";
        echo "<tr><th>Служител</th><th>Брой продажби</th></tr>";
        while($row = mysqli_fetch_array($result)) 
        {
            $hasData = true;
            echo "<tr><td>{$row['firstName']} {$row['lastName']}</td><td>{$row['saleCount']}</td></tr>";
        }
        echo "</table>";
        if (!$hasData) 
        {
            echo "Все още няма регистрирани продажби.";
        }
        ?>
        <div class="back-button">
        <a href="index.php">Към началната страница</a>
        </div>
        </div>
    </body>
</html>
