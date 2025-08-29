<?php
session_start();
require("database.php");

if(isset($_POST["submitButton"])){
    $email = $_POST["email"];
    $password = $_POST["password"];
    $errors = array();

    if(empty($email) || empty($password)){
        array_push($errors,"Both fields are required!");
    }

    if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        array_push($errors,"E-Mail is not valid!");
    }

    if(count($errors) === 0){
        $sql = "SELECT * FROM users WHERE email = ?";
        $stmt = mysqli_stmt_init($conn);
        $prepareStm = mysqli_stmt_prepare($stmt, $sql);

        if($prepareStm){
            mysqli_stmt_bind_param($stmt,"s", $email);

            mysqli_stmt_execute($stmt);

            $result = mysqli_stmt_get_result($stmt);

            if($row = mysqli_fetch_assoc($result)){
                //check password 
                if(password_verify($password, $row["password"])){
                    $_SESSION["user"] = $row["id"];
                    $_SESSION["name"] = $row["full_name"];

                    header("Location: welcome.php");
                    exit();
                } else{
                    array_push($errors, "Incorrect password!");
                }
            } else {
                array_push($errors,"E-Mail not found!");
            }
        } else{
            die("Something went wrong!");
        }
    }


}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Form</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">

    <?php
        if(!empty($errors)){
            foreach($errors as $error){
                echo "<div>$error<div>";
            }
        }
    ?>

        <form action="login.php" method="post">
            <div class="form-holder">
                <input type="email" class="input_input" name="email" placeholder="Enter E-Mail">
            </div>
            <div class="form-holder">
                <input type="password" class="input_input" name="password" placeholder="Enter Password">
            </div>
            <div class="form-holder">
                <input type="submit" class="input_input_button" name="submitButton" value="Log in">
            </div>
            <a href="registration.php">Register Here!</a></div>
        </form>
        <div>
    </div>
</body>
</html>