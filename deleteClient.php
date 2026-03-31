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
        <h2>Изтриване на клиент:</h2>
        <form method="post">
            <select name="clientId">
                <?php
                include 'config.php';
                $result = mysqli_query($dbConn, "SELECT * FROM clients");
                while($row = mysqli_fetch_array($result)) 
                {
                    echo "<option value='{$row['clientId']}'>{$row['firstName']} {$row['lastName']} ({$row['phone']})</option>";
                }
                ?>
            </select>
            <input type="submit" name="delete" value="Изтрий">
        </form>
        <?php
        if (isset($_POST['delete'])) 
        {
            $clientId = $_POST['clientId'];
            $result = mysqli_query($dbConn, "DELETE FROM clients WHERE clientId=$clientId");
            echo "Клиентът е изтрит!";
        }
        ?>
        <div class="back-button">
        <a href="index.php">Към началната страница</a>
        </div>
        </div>
    </body>
</html>
