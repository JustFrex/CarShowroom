<!DOCTYPE html>
<!--
Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHPWebPage.php to edit this template
-->
<html>
    <head>
        <meta charset="UTF-8">
        <title></title>
    </head>
    <body>
        <?php
        $host = 'localhost';
        $dbUser = 'root';
        $dbPass = '';
        $dbName = 'carsnd';
        if(!$dbConn = mysqli_connect($host, $dbUser, $dbPass))
        {
            die('Can not connect to the server.');
        }
        if(!mysqli_select_db($dbConn, $dbName))
        {
            die('Can not select the database.');
        }
        ?>
    </body>
</html>
