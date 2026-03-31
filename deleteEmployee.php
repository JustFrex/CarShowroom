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
        <h2>Изтриване на служител:</h2>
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
            <input type="submit" name="delete" value="Изтрий">
        </form>
        <?php
        if (isset($_POST['delete'])) 
        {
            $employeeId = $_POST['employeeId'];
            $result = mysqli_query($dbConn, "DELETE FROM employees WHERE employeeId=$employeeId");
            echo "Служителят е изтрит!";
        }
        ?>
        <div class="back-button">
        <a href="index.php">Към началната страница</a>
        </div>
        </div>
    </body>
</html>
