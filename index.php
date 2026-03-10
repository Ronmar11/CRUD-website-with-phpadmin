<?php 
    session_start();

    header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
    header("Cache-Control: post-check=0, pre-check=0", false);
    header("Pragma: no-cache");
    header("Expires: Thu, 01 Jan 1970 00:00:00 GMT");

    if(isset($_SESSION['username'])){
        header("Location: /project/myshop/home.php");
        exit();
    }

    $error = "";

    if(isset($_POST["login"])){
        if(!empty($_POST["username"]) && !empty($_POST["password"])){
            if($_POST["username"] == "ronmar" && $_POST["password"] == "1234"){
                $_SESSION["username"] = $_POST["username"];
                $_SESSION["password"] = $_POST["password"];
                header("location: /project/myshop/home.php");
                exit();
            } else {
                $error = "Invalid username or password!";
            }
        } else {
            $error = "Please fill in all fields!";
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Login</title>
</head>
<body>
    <div class="container">
    <form class="form" method="post" action="index.php">
        <div class="form_front">
            <div class="form_details Login">
                <span class="actual-text">&nbsp;Welcome&nbsp;</span>
                <span aria-hidden="true" class="hover-text">&nbsp;Welcome&nbsp;</span>
            </div>
            <?php if($error != ""): ?>
                <p class="error" style="color: red; text-align: center;"><?php echo $error; ?></p>
            <?php endif; ?>
            <input placeholder="Username" name="username" class="input" type="text">
            <input placeholder="Password" name="password" class="input" type="password">
            <button class="button" name="login" type="submit">Login</button>
        </div>
    </form>
</div>
</body>
</html>