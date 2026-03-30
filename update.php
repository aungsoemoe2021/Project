<?php
include('db.php');
session_start();

if (!isset($_GET['id'])) {
    header("Location: create.php");
    exit();
}

$id = intval($_GET['id']);

$stmt = $conn->prepare("SELECT * FROM product WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();

if (!$product) {
    echo "Product not found.";
    exit();
}

if (isset($_POST['update'])) {

    $name = $_POST['name'];
    $price = $_POST['price'];
    $description = $_POST['description'];

    $updateStmt = $conn->prepare("UPDATE product SET name=?, price=?, description=? WHERE id=?");
    $updateStmt->bind_param("sdsi", $name, $price, $description, $id);

    if ($updateStmt->execute()) {
        header("Location: create.php");
        exit();
    } else {
        echo "Error updating record.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Seatify - Update Chair</title>
    <link rel="stylesheet" href="css/style.css">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>
body{
    background:#f5f7fa;
}

.container{
    display:flex;
    justify-content:center;
    align-items:center;
    padding:60px;
}

.form-box{
    width:400px;
    background:#fff;
    padding:30px;
    border-radius:12px;
    box-shadow:0 5px 15px rgba(0,0,0,0.05);
}

.form-box h2{
    margin-bottom:20px;
    text-align:center;
}

.form-group{
    margin-bottom:15px;
}

input, textarea{
    width:100%;
    padding:10px;
    border:1px solid #ddd;
    border-radius:8px;
}

textarea{
    height:80px;
}

.btn{
    width:100%;
    padding:12px;
    background:#000;
    color:#fff;
    border:none;
    border-radius:8px;
    cursor:pointer;
    margin-top:10px;
}

.btn:hover{
    background:#333;
}

.back{
    display:block;
    margin-top:15px;
    text-align:center;
    text-decoration:none;
    color:#555;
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

<!-- FORM -->
<div class="container">
    <div class="form-box">
        <h2>Update Chair</h2>

        <form method="POST">

            <div class="form-group">
                <input type="text" name="name" value="<?php echo $product['name']; ?>" required>
            </div>

            <div class="form-group">
                <input type="number" name="price" value="<?php echo $product['price']; ?>" required>
            </div>

            <div class="form-group">
                <textarea name="description"><?php echo $product['description']; ?></textarea>
            </div>

            <button type="submit" name="update" class="btn">Update</button>
        </form>

        <a href="create.php" class="back">← Back to Chairs</a>
    </div>
</div>

</body>
</html>