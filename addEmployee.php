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
        <h2>Добавяне на служител:</h2>
        <form method="post">
            Име: <input type="text" name="firstName" id="firstName" required><br>
            Фамилия: <input type="text" name="lastName" id="lastName" required><br>
            Позиция:
            <select name="positionId">
            <?php
            include 'config.php';
            $result = mysqli_query($dbConn, "SELECT * FROM positions");
            while($row = mysqli_fetch_array($result)) 
            {
                echo "<option value='{$row['positionId']}'>{$row['positionName']}</option>";
            }
            ?>
            </select><br>
            Телефон: <input type="text" name="phone" id="phone" required><br>
            <input type="submit" value="Добави служител" name="submit">
        </form>
        <?php
        if (isset($_POST["submit"])) 
        {
            $firstName = $_POST['firstName'];
            $lastName = $_POST['lastName'];
            $positionId = $_POST['positionId'];
            $phone = $_POST['phone'];
            $sql = "INSERT INTO employees (firstName, lastName, positionId, phone)
            VALUES ('$firstName', '$lastName', $positionId, '$phone')";
            if ($result = mysqli_query($dbConn, $sql)) 
            {
                echo "Служителят е добавен успешно!";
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
