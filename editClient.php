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
        <h2>Избери клиент за редакция:</h2>
        <form method="post">
        <select name="clientId">
        <?php
        include 'config.php';
        $result = mysqli_query($dbConn, "SELECT * FROM clients");
        while($row = mysqli_fetch_array($result)) 
        {
            echo "<option value='{$row['clientId']}'>{$row['firstName']} {$row['lastName']}</option>";
        }
        ?>
        </select>
        <input type="submit" name="choose" value="Избери">
        </form>
        <?php
        if (isset($_POST['choose'])) 
        {
            $clientId = $_POST['clientId'];
            $sql = "SELECT * FROM clients WHERE clientId=$clientId";
            $result = mysqli_query($dbConn, $sql);
            $client = mysqli_fetch_array($result);
        ?>
        <form method="post">
            <input type="hidden" name="clientId" value="<?php echo $client['clientId']; ?>">
            Име: <input type="text" name="firstName" value="<?php echo $client['firstName']; ?>"><br>
            Фамилия: <input type="text" name="lastName" value="<?php echo $client['lastName']; ?>"><br>
            Адрес: <input type="text" name="address" value="<?php echo $client['address']; ?>"><br>
            Телефон: <input type="text" name="phone" value="<?php echo $client['phone']; ?>"><br>
            Email: <input type="text" name="email" value="<?php echo $client['email']; ?>"><br>
            <input type="submit" name="update" value="Запази промените">
        </form>
        <?php
        }
        if (isset($_POST['update'])) 
        {
            $firstName = $_POST['firstName'];
            $lastName = $_POST['lastName'];
            $address = $_POST['address'];
            $phone = $_POST['phone'];
            $email = $_POST['email'];
            $clientId = $_POST['clientId'];
            $sql = "UPDATE clients SET
            firstName='$firstName',
            lastName='$lastName',
            address='$address',
            phone='$phone',
            email='$email'
            WHERE clientId=$clientId";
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
