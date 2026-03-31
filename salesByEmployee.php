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
        <h2>Справка за продадени автомобили от служител:</h2>
        <form method="post">
            <select name="employeeId">
                <?php
                include 'config.php';
                $result = mysqli_query($dbConn, "SELECT * FROM employees
                    JOIN positions ON employees.positionId = positions.positionId  
                    WHERE positions.positionName = 'Salesman'");
                while($row = mysqli_fetch_array($result)) 
                {
                    echo "<option value='{$row['employeeId']}'>{$row['firstName']} {$row['lastName']} ({$row['phone']})</option>";
                }
                ?>
            </select>
            <input type="submit" name="view" value="Покажи справка">
        </form>
        <?php
        if (isset($_POST['view'])) 
        {
            $employeeId = $_POST['employeeId'];
            $query = "SELECT sales.saleDate, cars.model, cars.year, cars.price, clients.firstName, clients.lastName FROM sales
                    JOIN cars ON sales.carId = cars.carId
                    JOIN clients ON sales.clientId = clients.clientId
                    WHERE sales.employeeId = $employeeId
                    ORDER BY sales.saleDate DESC";
            $result = mysqli_query($dbConn, $query);
            $hasSales = false;
            echo "<h3>Продажби:</h3>";
            echo "<table border='1'>";
            echo "<tr><th>Клиент</th><th>Модел</th><th>Година</th><th>Цена</th><th>Дата на продажба</th></tr>";
            while($row = mysqli_fetch_array($result)) 
            {
                $hasSales = true;
                echo "<tr><td>{$row['firstName']} {$row['lastName']}</td><td>{$row['model']}</td><td>{$row['year']}</td><td>{$row['price']}</td><td>{$row['saleDate']}</td></tr>";
            }
            echo "</table>";
            if (!$hasSales) 
            {
                echo "Няма продажби от този служител.";
            }
        }
        ?>
        <div class="back-button">
        <a href="index.php">Към началната страница</a>
        </div>
        </div>
    </body>
</html>
