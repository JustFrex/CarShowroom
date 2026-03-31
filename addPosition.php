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
        <h2>Добавяне на позиция:</h2>
        <form method="post">
            Позиция: <input type="text" name="positionName" id="positionName" required><br>
            <input type="submit" value="Добави" name="submit">
        </form>
        <?php
        include 'config.php';
        if (isset($_POST["submit"])) 
        {
            $positionName = $_POST['positionName'];
            $sql = "INSERT INTO positions (positionName) VALUES ('$positionName')";
            if ($result = mysqli_query($dbConn, $sql)) 
            {
                echo "Позицията е добавена успешно!";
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
