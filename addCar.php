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
        <h2>Добавяне на автомобил:</h2>
        <form method="post">
            Марка:
            <select name="brandId">
            <?php
            include 'config.php';
            $result = mysqli_query($dbConn, "SELECT * FROM brands");
            while($row = mysqli_fetch_array($result))
            {
                echo "<option value='{$row['brandId']}'>{$row['brandName']}</option>";
            }
            ?>
            </select><br>
            Модел: <input type="text" name="model" id="model" required><br>
            Година: <input type="number" name="year" id="year" required><br>
            Цвят: <input type="text" name="color" id="color" required><br>
            Километри: <input type="number" name="kilometers" id="kilometres" required><br>
            Цена: <input type="number" name="price" id="price" required><br>
            Статус:
            <select name="status">
                <option value="available">available</option>
                <option value="sold">sold</option>
            </select><br>
            <input type="submit" value="Добави автомобил" name="submit">
        </form>
        <?php
        if (isset($_POST["submit"])) 
        {
            $brandID = $_POST['brandId'];
            $model = $_POST['model'];
            $year = $_POST['year'];
            $color = $_POST['color'];
            $kilometres = $_POST['kilometers'];
            $price = $_POST['price'];
            $status = $_POST['status'];
            $sql = "INSERT INTO cars (brandId, model, year, color, kilometers, price, status)
            VALUES ($brandID, '$model', $year, '$color', '$kilometres', $price, '$status')";
            if ($result = mysqli_query($dbConn, $sql)) 
            {
                echo "Автомобилът е добавен успешно!";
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
