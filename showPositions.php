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
        <h2>Таблица: Позиции</h2>
        <?php
        include 'config.php';
        $result = mysqli_query($dbConn, "SELECT * FROM positions");
        echo "<table border = '1'>";
        echo "<tr><th>ID</th><th>Име на позиция</th></tr>";
        while($row = mysqli_fetch_array($result)) 
        {
            echo "<tr><td>{$row['positionId']}</td><td>{$row['positionName']}</td></tr>";
        }
        echo "</table>";
        ?>
        <div class="back-button">
        <a href="index.php">Към началната страница</a>
        </div>
        </div>
    </body>
</html>
