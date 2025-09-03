<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Form</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    
    <div class="container">

        <?php
            if(isset($_POST["submitButton"])){
                
                $fullName = $_POST["full_name"];
                $email = $_POST["email"];
                $password = $_POST["password"];
                $repeatPassword = $_POST["repeatPassword"];

                $passwordHash = password_hash($password, PASSWORD_DEFAULT);
                $errors = array();

                require("database.php");

                $sql = "SELECT * FROM users WHERE email = ?";
                $stmt = mysqli_stmt_init($conn);
                if (mysqli_stmt_prepare($stmt, $sql)) {
                    mysqli_stmt_bind_param($stmt, "s", $email);
                    mysqli_stmt_execute($stmt);
                    mysqli_stmt_store_result($stmt);

                    if (mysqli_stmt_num_rows($stmt) > 0) {
                        array_push($errors, "E-Mail is already taken!");
                    }
                }

                if(empty($fullName) || empty($email) || empty($password) || empty($repeatPassword)){
                    array_push($errors,"All Fields have to be filled!");
                }

                if($password != $repeatPassword){
                    array_push($errors,"Password does not match!");
                }

                if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
                    array_push($errors,"E-Mail is not correct!");
                }

                if(strlen($password) < 8){
                    array_push($errors,"Password, - minimum requirement 8 characters long!");
                }

                if(count($errors) > 0){
                    foreach($errors as $error){
                        echo "<div>$error</div>";
                    }
                } else {
                    $sql = "INSERT INTO users (full_name, email, `password`) VALUES (?,?,?)";
                    $stmt = mysqli_stmt_init( $conn );
                    $prepareStm = mysqli_stmt_prepare($stmt, $sql);

                    if($prepareStm){
                        mysqli_stmt_bind_param($stmt, "sss", $fullName, $email, $passwordHash);
                        mysqli_stmt_execute($stmt);
                        echo "<div>Successfully Registered!</div>";

                    } else {
                        die("Something went wrong!");
                    }
                }

            }
        ?>

        <form action="registration.php" method="post">
            <div class="form-holder">
                <input type="text" class="input_input" name="full_name" placeholder="Enter Full Name">
            </div>
            <div class="form-holder">
                <input type="email" class="input_input" name="email" placeholder="Enter E-Mail">
            </div>
            <div class="form-holder">
                <input type="password" class="input_input" name="password" placeholder="Enter Password">
            </div>
            <div class="form-holder">
                <input type="password" class="input_input" name="repeatPassword" placeholder="Repeat Password">
            </div>
            <div class="form-holder">
                <input type="submit" class="input_input_button" name="submitButton" value="Register">
            </div>
            <div><a href="login.php">Already Registered?</a></div>
        </form>
    </div>
</body>
</html>
