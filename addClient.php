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
        <h2>Добавяне на клиент:</h2>
        <form method="post">
            Име: <input type="text" name="firstName" id="firstName" required><br>
            Фамилия: <input type="text" name="lastName" id="lastName" required><br>
            Адрес: <input type="text" name="address" id="address" required><br>
            Телефон: <input type="text" name="phone" id="phone" required><br>
            Email: <input type="text" name="email" id="email" required><br>
            <input type="submit" value="Добави клиент" name="submit">
        </form>
        <?php
        include 'config.php';
        if (isset($_POST["submit"])) 
        {
            $firstName = $_POST['firstName'];
            $lastName = $_POST['lastName'];
            $address = $_POST['address'];
            $phone = $_POST['phone'];
            $email = $_POST['email'];
            $sql = "INSERT INTO clients (firstName, lastName, address, phone, email)
            VALUES ('$firstName', '$lastName', '$address', '$phone', '$email')";
            if ($result = mysqli_query($dbConn, $sql)) 
            {
                echo "Клиентът е добавен успешно!";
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
