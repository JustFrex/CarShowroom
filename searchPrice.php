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
        <h2>Търсене по ценови диапазон:</h2>
        <form method="post">
            От: <input type="number" name="min" required>
            До: <input type="number" name="max" required>
            <input type="submit" name="search" value="Търси">
        </form>
        <?php
        include 'config.php';
        if (isset($_POST['search'])) 
        {
            $min = $_POST['min'];
            $max = $_POST['max'];
            $result = mysqli_query($dbConn, "SELECT brands.brandName, cars.model, cars.year, cars.color, cars.kilometers, cars.price, cars.status FROM cars
                                    JOIN brands ON cars.brandId=brands.brandId
                                    WHERE cars.price BETWEEN $min AND $max");
            echo '<table border ="1">';
            echo "<tr><th>Марка</th><th>Модел</th><th>Година</th><th>Цвят</th><th>Километри</th><th>Цена</th><th>Статус</th></tr>";
            while($row = mysqli_fetch_array($result)) 
            {
                echo "<tr><td>{$row['brandName']}</td><td>{$row['model']}</td><td>{$row['year']}</td><td>{$row['color']}</td><td>{$row['kilometers']}</td><td>{$row['price']}</td><td>{$row['status']}</td></tr>";
            }
            echo '</table>';
        }
        ?>
        <div class="back-button">
        <a href="index.php">Към началната страница</a>
        </div>
        </div>
    </body>
</html>
