<?php
include('db.php');
session_start();

$error = "";

if (isset($_POST['submit'])) {

    $user_name  = $_POST['name'];
    $user_email = $_POST['email'];
    $user_phone = $_POST['phone'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $check = $conn->prepare("SELECT id FROM user_information WHERE email = ?");
    $check->bind_param("s", $user_email);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        $error = "Email already registered";
    } else {

        $stmt = $conn->prepare(
            "INSERT INTO user_information (name, email, password, phone_number) 
             VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param("ssss", $user_name, $user_email, $password, $user_phone);

        if ($stmt->execute()) {
            header("Location: login.php");
            exit();
        } else {
            $error = "Registration failed";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Seatify - Register</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">

<style>
body{
    background:#f5f7fa;
}
.container{
    display:flex;
    justify-content:center;
    align-items:center;
    height:85vh;
}

.register-box{
    width:380px;
    background:#fff;
    padding:30px;
    border-radius:12px;
    box-shadow:0 5px 15px rgba(0,0,0,0.05);
}

.register-box h2{
    text-align:center;
    margin-bottom:20px;
}

.form-group{
    margin-bottom:15px;
}

input{
    width:100%;
    padding:10px;
    border:1px solid #ddd;
    border-radius:8px;
}
.btn{
    width:100%;
    padding:12px;
    background:#000;
    color:#fff;
    border:none;
    border-radius:8px;
    cursor:pointer;
}

.btn:hover{
    background:#333;
}
.error{
    color:red;
    text-align:center;
    margin-bottom:10px;
}
.login-link{
    text-align:center;
    margin-top:15px;
    font-size:14px;
    color:#555;
}

.login-link a{
    color:#000;
    text-decoration:none;
    font-weight:500;
}

.login-link a:hover{
    text-decoration:underline;
}
</style>
</head>

<body>

<!-- NAVBAR -->
<nav class="nav">
    <div class="logo">Seatify</div>
    <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="create.php">Chairs</a></li>

        <?php if(isset($_SESSION['id'])) { ?>
            <li><a href="logout.php">Logout</a></li>
        <?php } else { ?>
            <li><a href="login.php">Login</a></li>
        <?php } ?>
    </ul>
</nav>

<!-- REGISTER FORM -->
<div class="container">
    <div class="register-box">
        <h2>Create Account</h2>

        <?php if($error != "") { ?>
            <div class="error"><?php echo $error; ?></div>
        <?php } ?>

        <form method="POST">

            <div class="form-group">
                <input type="text" name="name" placeholder="Full Name" required>
            </div>

            <div class="form-group">
                <input type="email" name="email" placeholder="Email" required>
            </div>

            <div class="form-group">
                <input type="text" name="phone" placeholder="Phone Number" required>
            </div>

            <div class="form-group">
                <input type="password" name="password" placeholder="Password" required>
            </div>

            <button type="submit" name="submit" class="btn">Register</button>
        </form>

        <p class="login-link">
            Already registered? <a href="login.php">Login</a>
        </p>
    </div>
</div>

</body>
</html>