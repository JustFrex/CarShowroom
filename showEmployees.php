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
        <h2>Таблица: Служители</h2>
        <?php
        include 'config.php';
        $query = "SELECT employees.employeeId, employees.firstName, employees.lastName, employees.phone, positions.positionName FROM employees
                JOIN positions ON employees.positionId = positions.positionId";
        $result = mysqli_query($dbConn, $query);
        echo "<table border ='1'>";
        echo "<tr><th>ID</th><th>Име</th><th>Фамилия</th><th>Позиция</th><th>Телефон</th></tr>";
        while($row = mysqli_fetch_array($result)) 
        {
            echo "<tr><td>{$row['employeeId']}</td><td>{$row['firstName']}</td><td>{$row['lastName']}</td><td>{$row['positionName']}</td><td>{$row['phone']}</td></tr>";
        }
        echo "</table>";
        ?>
        <div class="back-button">
        <a href="index.php">Към началната страница</a>
        </div>
        </div>
    </body>
</html>
