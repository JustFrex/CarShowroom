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
        <h2>Избери служител за редакция:</h2>
        <form method="post">
        <select name="employeeId">
        <?php
        include 'config.php';
        $result = mysqli_query($dbConn, "SELECT * FROM employees");
        while($row = mysqli_fetch_array($result)) 
        {
            echo "<option value='{$row['employeeId']}'>{$row['firstName']} {$row['lastName']}</option>";
        }
        ?>
        </select>
        <input type="submit" name="choose" value="Избери">
        </form>
        <?php
        if (isset($_POST['choose'])) 
        {
            $employeeId = $_POST['employeeId'];
            $result = mysqli_query($dbConn, "SELECT * FROM employees WHERE employeeId=$employeeId");
            $employee = mysqli_fetch_array($result);
        ?>
        <form method="post">
            <input type="hidden" name="employeeId" value="<?php echo $employee['employeeId']; ?>">
            Име: <input type="text" name="firstName" value="<?php echo $employee['firstName']; ?>"><br>
            Фамилия: <input type="text" name="lastName" value="<?php echo $employee['lastName']; ?>"><br>
            Позиция:
            <select name="positionId">
            <?php
            $positions = mysqli_query($dbConn, "SELECT * FROM positions");
            while($pos = mysqli_fetch_array($positions)) 
            {
                $selected = ($pos['positionId'] == $emp['positionId']) ? "selected" : "";
                echo "<option value='{$pos['positionId']}' $selected>{$pos['positionName']}</option>";
            }
            ?>
            </select><br>
            Телефон: <input type="text" name="phone" value="<?php echo $employee['phone']; ?>"><br>
            <input type="submit" name="update" value="Запази">
        </form>
        <?php
        }
        if (isset($_POST['update'])) 
        {
            $firstName = $_POST['firstName'];
            $lastName = $_POST['lastName'];
            $positionId = $_POST['positionId'];
            $phone = $_POST['phone'];
            $employeeId = $_POST['employeeId'];
            $sql = "UPDATE employees SET 
            firstName='$firstName',
            lastName='$lastName',
            positionId=$positionId,
            phone='$phone'
            WHERE employeeId=$employeeId";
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
