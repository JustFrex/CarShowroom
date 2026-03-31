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
        <h2>Справка за продажби по период:</h2>
        <form method="post">
            От дата: <input type="date" name="startDate" required>
            До дата: <input type="date" name="endDate" required>
            <input type="submit" name="view" value="Покажи справка">
        </form>
        <?php
        include 'config.php';
        if (isset($_POST['view'])) 
        {
            $startDate = $_POST['startDate'];
            $endDate = $_POST['endDate'];
            $query = "SELECT sales.saleDate, cars.model, cars.year, cars.price, 
                    clients.firstName AS clientFirst, clients.lastName AS clientLast,
                    employees.firstName AS empFirst, employees.lastName AS empLast FROM sales
                    JOIN cars ON sales.carId = cars.carId
                    JOIN clients ON sales.clientId = clients.clientId
                    JOIN employees ON sales.employeeId = employees.employeeId
                    WHERE sales.saleDate BETWEEN '$startDate' AND '$endDate'
                    ORDER BY sales.saleDate DESC";
            $result = mysqli_query($dbConn, $query);
            $hasSales = false;
            echo "<h3>Продажби за периода $startDate - $endDate:</h3>";
            echo "<table border='1'>";
            echo "<tr><th>Служител</th><th>Клиент</th><th>Модел</th><th>Година</th><th>Цена</th><th>Дата на продажба</th></tr>";
            while($row = mysqli_fetch_array($result)) 
            {
                $hasSales = true;
                echo "<tr><td>{$row['empFirst']} {$row['empLast']}</td><td>{$row['clientFirst']} {$row['clientLast']}</td><td>{$row['model']}</td><td>{$row['year']}</td><td>{$row['price']} лв.</td> <td>{$row['saleDate']}</td></tr>";
            }
            echo "</table>";
            if (!$hasSales) 
            {
                echo "Няма продажби за зададения период.";
            }
        }
        ?>
        <div class="back-button">
        <a href="index.php">Към началната страница</a>
        </div>
        </div>
    </body>
</html>
