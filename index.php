<?php
include('db.php');
session_start();

$result = $conn->query("SELECT * FROM product ORDER BY id DESC LIMIT 4");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seatify - Modern Chairs</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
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

<!-- HERO -->
<section class="hero">
    <div class="hero-text">
        <h1>Modern Chairs for Your Comfort</h1>
        <p>Discover stylish and comfortable chairs perfect for your home, office, and lifestyle.</p>
        <a href="#shop" class="btn">Shop Now</a>
    </div>

    <img src="c1.png" alt="Chair">
</section>

<section class="section" id="shop">
    <h2>Featured Chairs</h2>

    <div class="chairs">
<?php while($row = $result->fetch_assoc()) { ?>
    <div class="card">

        <?php if (!empty($row['image'])) { ?>
            <img src="uploads/<?php echo $row['image']; ?>" alt="<?php echo $row['name']; ?>">
        <?php } ?>

        <h3><?php echo $row['name']; ?></h3>

        <p class="price">$<?php echo number_format($row['price'], 2); ?></p>

        <a href="#" class="btn"> Shop </a>

    </div>
<?php } ?>


    </div>
</section>

<!-- FOOTER -->
<div class="footer">
    © <?php echo date("Y"); ?> Seatify. All rights reserved.
</div>

</body>
</html>