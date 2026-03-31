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
        <h2>Добавяне на марка:</h2>
        <form method="post">
            Марка: <input type="text" name="brandName" id="brandName" required><br>
            <input type="submit" value="Добави марка" name="submit">
        </form>
        <?php
        include 'config.php';
        if (isset($_POST["submit"])) 
        {
            $brandName = $_POST['brandName'];
            $sql = "INSERT INTO brands (brandName) VALUES ('$brandName')";
            if ($result = mysqli_query($dbConn, $sql)) 
            {
                echo "Марката е добавена успешно!";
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
