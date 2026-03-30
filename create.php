<?php 
include ('db.php');
session_start();

$media = 'uploads/';
if(!is_dir($media)) {
    mkdir($media);
}

if(isset($_POST['submit'])) {

    $name = $_POST['name'];
    $price = $_POST['price'];
    $description = $_POST['description'];
    $image = null;

    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0){
        $imageName = time() . "_" . basename($_FILES['image']['name']);
        $target = $media . $imageName;

        move_uploaded_file($_FILES['image']['tmp_name'], $target);
        $image = $imageName;
    }

    $stmt = $conn->prepare("INSERT INTO product (name, price, description, image) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $price, $description, $image);
    $stmt->execute();

    header("Location: create.php");
    exit();
}

$counter = 1;
$products = $conn->query("SELECT * FROM product ORDER BY id ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Seatify - Manage Chairs</title>
<link rel="stylesheet" href="css/style.css">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>

.container{
    padding:40px 60px;
}
.add-btn{
    padding:12px 20px;
    background:#000;
    color:#fff;
    border:none;
    border-radius:8px;
    cursor:pointer;
    margin-bottom:20px;
}
.table-box{
    background:#fff;
    padding:20px;
    border-radius:12px;
    box-shadow:0 5px 15px rgba(0,0,0,0.05);
}
table{
    width:100%;
    border-collapse:collapse;
}

th, td{
    padding:14px;
    border-bottom:1px solid #eee;
}

th{
    background:#fafafa;
    font-weight:600;
    text-align:center;
}

td{
    text-align:center;
}
td:nth-child(7){
    text-align:left;
}
img{
    width:60px;
    height:60px;
    object-fit:cover;
    border-radius:8px;
}
.action-btn{
    padding:6px 12px;
    border:none;
    border-radius:6px;
    text-decoration:none;
    color:#fff;
    font-size:14px;
    margin:2px;
}

.edit{
    background:#3498db;
}

.delete{
    background:#e74c3c;
}
.modal{
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background:rgba(0,0,0,0.5);
    display:none;
    justify-content:center;
    align-items:center;
}

.modal-content{
    background:#fff;
    padding:25px;
    border-radius:12px;
    width:400px;
}

.modal-content h2{
    margin-bottom:15px;
}

.form-group{
    margin-bottom:12px;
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

.close{
    float:right;
    cursor:pointer;
    font-size:18px;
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

<div class="container">

    <button class="add-btn" onclick="openModal()"> Add Chair</button>

    <!-- TABLE -->
    <div class="table-box">
        <h2>All Chairs</h2>
        <table>
            <tr>
                <th>#</th>
                <th>Image</th>
                <th>Name</th>
                <th>Price</th>
                <th>Description</th>
                <th>Action</th>
            </tr>

            <?php while($row = $products->fetch_assoc()) { ?>
            <tr>
                <td><?php echo $counter++; ?></td>

                <td>
                    <?php if($row['image']) { ?>
                        <img src="uploads/<?php echo $row['image']; ?>">
                    <?php } ?>
                </td>

                <td><?php echo $row['name']; ?></td>
                <td><?php echo $row['price']; ?></td>
                <td><?php echo $row['description']; ?></td>

                <td>
                    <a href="update.php?id=<?php echo $row['id']; ?>" class="action-btn edit">Edit</a>
                    <a href="delete.php?id=<?php echo $row['id']; ?>" class="action-btn delete">Delete</a>

                    
                </td>
            </tr>
            <?php } ?>

        </table>
    </div>
</div>

<!-- MODAL -->
<div class="modal" id="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal()">✖</span>
        <h2>Add Chair</h2>

<form id="productForm" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                <input type="text" name="name" placeholder="Chair Name" required>
            </div>

            <div class="form-group">
                <input type="number" name="price" placeholder="Price" required>
            </div>

            <div class="form-group">
                <textarea name="description" placeholder="Description"></textarea>
            </div>

            <div class="form-group">
                <input type="file" name="image">
            </div>

            <button type="submit" name="submit" class="add-btn">Save</button>
        </form>
    </div>
</div>
<script>
function openModal() {
    document.getElementById("modal").style.display = "flex";
}

function closeModal() {
    document.getElementById("modal").style.display = "none";
}
document.getElementById("productForm").addEventListener("submit", function() {
    closeModal();
});

</script>

</body>
</html>