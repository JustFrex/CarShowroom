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
        if(!$dbConn = mysqli_connect($host, $dbUser, $dbPass))
        {
            die('Can not connect to the server.');
        }
        $sql = "CREATE DATABASE carsnd";
        $result = mysqli_query($dbConn, $sql);
        if(!$result)
            die('Error on creating the database');
        if(!mysqli_select_db($dbConn, $dbName))
        {
            die('Can not select the database.');
        }
        $sql = "CREATE TABLE positions (
        positionId INT AUTO_INCREMENT PRIMARY KEY,
        positionName VARCHAR(100) NOT NULL
        )";
        $result = mysqli_query($dbConn, $sql);
        $sql = "CREATE TABLE clients (
        clientId INT AUTO_INCREMENT PRIMARY KEY,
        firstName VARCHAR(100),
        lastName VARCHAR(100),
        address VARCHAR(100),
        phone VARCHAR(20),
        email VARCHAR(100)
        )";
        $result = mysqli_query($dbConn, $sql);
        $sql = "CREATE TABLE employees (
        employeeId INT AUTO_INCREMENT PRIMARY KEY,
        firstName VARCHAR(100),
        lastName VARCHAR(100),
        positionId INT,
        phone VARCHAR(20),
        FOREIGN KEY (positionId) REFERENCES positions(positionId)
        )";
        $result = mysqli_query($dbConn, $sql);
        $sql = "CREATE TABLE brands (
        brandId INT AUTO_INCREMENT PRIMARY KEY,
        brandName VARCHAR(100) NOT NULL
        )";
        $result = mysqli_query($dbConn, $sql);
        $sql = "CREATE TABLE cars (
        carId INT AUTO_INCREMENT PRIMARY KEY,
        brandId INT,
        model VARCHAR(100),
        year YEAR NOT NULL,
        color VARCHAR(50),
        kilometers INT,
        price DOUBLE,
        status VARCHAR(50),
        FOREIGN KEY (brandId) REFERENCES brands(brandId)
        )";
        $result = mysqli_query($dbConn, $sql);
        $sql = "CREATE TABLE sales (
        saleId INT AUTO_INCREMENT PRIMARY KEY,
        clientId INT,
        carId INT,
        employeeId INT,
        saleDate DATE,
        FOREIGN KEY (clientId) REFERENCES clients(clientId),
        FOREIGN KEY (carId) REFERENCES cars(carId),
        FOREIGN KEY (employeeId) REFERENCES employees(employeeId)
        )";
        $result = mysqli_query($dbConn, $sql);
        echo "Tables created successfully";
        ?>
    </body>
</html>
