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
        <h2>Избери автомобил:</h2>
        <form method="post">
            <select name="carId">
            <?php
            include 'config.php';
            $result = mysqli_query($dbConn, "SELECT * FROM cars");
            while($row = mysqli_fetch_array($result)) 
            {
                echo "<option value='{$row['carId']}'>{$row['model']} ({$row['year']})</option>";
            }
            ?>
            </select>
            <input type="submit" name="choose" value="Избери">
        </form>
        <?php
        if (isset($_POST['choose'])) 
        {
            $carId = $_POST['carId'];
            $result = mysqli_query($dbConn, "SELECT * FROM cars WHERE carId=$carId");
            $car = mysqli_fetch_array($result);
        ?>
        <form method="post">
            <input type="hidden" name="carId" value="<?php echo $car['carId']; ?>">
            Марка:
            <select name="brandId">
                <?php
                $brands = mysqli_query($dbConn, "SELECT * FROM brands");
                while($b = mysqli_fetch_array($brands)) 
                {
                    $selected = ($b['brandId'] == $car['brandId']) ? "selected" : "";
                    echo "<option value='{$b['brandId']}' $selected>{$b['brandName']}</option>";
                }
                ?>
            </select><br>
            Модел: <input type="text" name="model" value="<?php echo $car['model']; ?>"><br>
            Година: <input type="number" name="year" value="<?php echo $car['year']; ?>"><br>
            Цвят: <input type="text" name="color" value="<?php echo $car['color']; ?>"><br>
            Километри: <input type="number" name="kilometers" value="<?php echo $car['kilometers']; ?>"><br>
            Цена: <input type="number" step="0.01" name="price" value="<?php echo $car['price']; ?>"><br>
            Статус:
            <select name="status">
                <option value="available" <?php if($car['status']=="available") echo "selected"; ?>>available</option>
                <option value="sold" <?php if($car['status']=="sold") echo "selected"; ?>>sold</option>
            </select><br>
            <input type="submit" name="update" value="Запази">
        </form>
        <?php
        }
        if (isset($_POST['update'])) 
        {
            $brandID = $_POST['brandId'];
            $model = $_POST['model'];
            $year = $_POST['year'];
            $color = $_POST['color'];
            $kilometres = $_POST['kilometers'];
            $price = $_POST['price'];
            $status = $_POST['status'];
            $carId = $_POST['carId'];
            $sql = "UPDATE cars SET 
            brandId=$brandID,
            model='$model',
            year=$year,
            color='$color',
            kilometers=$kilometres,
            price=$price,
            status='$status'
            WHERE carId=$carId";
            if ($result = mysqli_query($dbConn, $sql))
            {
                echo "Данните са обновени успешно!";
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
