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
        <h2>Справка за закупени автомобили от клиент:</h2>
        <form method="post">
            <select name="clientId">
                <?php
                include 'config.php';
                $result = mysqli_query($dbConn, "SELECT * FROM clients");
                while($row = mysqli_fetch_array($result)) 
                {
                    echo "<option value='{$row['clientId']}'>{$row['firstName']} {$row['lastName']}</option>";
                }
                ?>
            </select>
            <input type="submit" name="view" value="Покажи справка">
        </form>
        <?php
        if (isset($_POST['view'])) 
        {
            $clientId = $_POST['clientId'];
            $query = "SELECT sales.saleDate, cars.model, cars.year, cars.price, employees.firstName AS empFirst, employees.lastName AS empLast FROM sales
                JOIN cars ON sales.carId = cars.carId
                JOIN employees ON sales.employeeId = employees.employeeId
                WHERE sales.clientId = $clientId
                ORDER BY sales.saleDate DESC";
            $result = mysqli_query($dbConn, $query);
            $hasSales = false;
            echo "<h3>Закупени автомобили:</h3>";
            echo "<table border='1'>";
            echo "<tr><th>Служител</th><th>Модел</th><th>Година</th><th>Цена</th><th>Дата на покупка</th></tr>";
            while($row = mysqli_fetch_array($result)) 
            {
                $hasSales = true;
                echo "<tr><td>{$row['empFirst']} {$row['empLast']}</td><td>{$row['model']}</td> <td>{$row['year']}</td><td>{$row['price']}</td><td>{$row['saleDate']}</td></tr>";
            }
            echo "</table>";
            if (!$hasSales) 
            {
                echo "Няма направени покупки от този клиент.";
            }
        }
        ?>
        <div class="back-button">
        <a href="index.php">Към началната страница</a>
        </div>
        </div>
    </body>
</html>
