<!DOCTYPE html>
<!--
Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
Click nbfs://nbhost/SystemFileSystem/Templates/Project/PHP/PHPProject.php to edit this template
-->
<html>
    <head>
        <meta charset="UTF-8">
        <link rel="stylesheet" href="style.css">
        <style>
        body {
            margin: 0;
            padding: 0;
            background-color: #e6ecf0;
            font-family: Arial, sans-serif;
        }

        .container {
            max-width: 900px;
            margin: 50px auto;
            background-color: #ffffff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            text-align: center;
        }

        h2 {
            color: #333;
            margin-top: 30px;
            margin-bottom: 15px;
        }

        .group {
            margin-bottom: 35px;
        }

        a {
            display: inline-block;
            margin: 5px 10px;
            padding: 8px 16px;
            background-color: #3399ff;
            color: #fff;
            text-decoration: none;
            border-radius: 6px;
            transition: background-color 0.3s ease;
        }

        a:hover {
            background-color: #267acc;
        }
        </style>
        <title></title>
    </head>
    <body>
        <div class="container">
    <h1>Автосалон</h1>

    <div class="group">
        <h2>Управление на автомобили</h2>
        <a href="addCar.php">Добавяне на автомобил</a>
        <a href="editCar.php">Редактиране на автомобил</a>
        <a href="deleteCar.php">Изтриване на автомобил</a>
        <a href="showCars.php">Таблица с автомобили</a>
    </div>

    <div class="group">
        <h2>Управление на марки</h2>
        <a href="addBrand.php">Добавяне на марка</a>
        <a href="editBrand.php">Редактиране на марка</a>
        <a href="deleteBrand.php">Изтриване на марка</a>
        <a href="showBrands.php">Таблица с марки</a>
    </div>

    <div class="group">
        <h2>Управление на клиенти</h2>
        <a href="addClient.php">Добавяне на клиент</a>
        <a href="editClient.php">Редактиране на клиент</a>
        <a href="deleteClient.php">Изтриване на клиент</a>
        <a href="showClients.php">Таблица с клиенти</a>
    </div>

    <div class="group">
        <h2>Управление на служители</h2>
        <a href="addEmployee.php">Добавяне на служител</a>
        <a href="editEmployee.php">Редактиране на служител</a>
        <a href="deleteEmployee.php">Изтриване на служител</a>
        <a href="showEmployees.php">Таблица със служители</a>
    </div>

    <div class="group">
        <h2>Управление на позиции</h2>
        <a href="addPosition.php">Добавяне на позиция</a>
        <a href="editPosition.php">Редактиране на позиция</a>
        <a href="deletePosition.php">Изтриване на позиция</a>
        <a href="showPositions.php">Таблица с позиции</a>
    </div>

    <div class="group">
        <h2>Управление на продажби</h2>
        <a href="addSale.php">Добавяне на продажба</a>
        <a href="editSale.php">Редактиране на продажба</a>
        <a href="deleteSale.php">Изтриване на продажба</a>
        <a href="showSales.php">Таблица с продажби</a>
    </div>

    <div class="group">
        <h2>Търсене на автомобили</h2>
        <a href="searchBrand.php">По марка</a>
        <a href="searchModel.php">По модел</a>
        <a href="searchColor.php">По цвят</a>
        <a href="searchYear.php">По година</a>
        <a href="searchKilometers.php">По километри</a>
        <a href="searchPrice.php">По цена</a>
    </div>

    <div class="group">
        <h2>Справки</h2>
        <a href="lastFiveSales.php">Последни 5 продажби</a>
        <a href="salesByClient.php">Продажби по клиент</a>
        <a href="salesByEmployee.php">Продажби по служител</a>
        <a href="salesByPeriod.php">Продажби по период</a>
        <a href="topFiveEmployees.php">Топ 5 служители</a>
    </div>
</div>
        <?php
        // put your code here
        ?>
    </body>
</html>
