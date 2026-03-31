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
        <h2>Таблица: Клиенти</h2>
        <?php
        include 'config.php';
        $result = mysqli_query($dbConn, "SELECT * FROM clients");
        echo "<table border='1'>";
        echo "<tr><th>ID</th><th>Име</th><th>Фамилия</th><th>Адрес</th><th>Телефон</th><th>Email</th></tr>";
        while($row = mysqli_fetch_array($result)) 
        {
            echo "<tr><td>{$row['clientId']}</td><td>{$row['firstName']}</td><td>{$row['lastName']}</td><td>{$row['address']}</td><td>{$row['phone']}</td><td>{$row['email']}</td></tr>";
        }
        echo "</table>";
        ?>
        <div class="back-button">
        <a href="index.php">Към началната страница</a>
        </div>
        </div>
    </body>
</html>
