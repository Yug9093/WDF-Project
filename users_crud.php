<?php
// Include DB connection
require_once "database-config.php";

// --- Handle Create ---
if (isset($_POST['add_user'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $phone = $_POST['phone'];
    $is_admin = isset($_POST['is_admin']) ? 1 : 0;

    $sql = "INSERT INTO users (name, email, password, phone, is_admin) 
            VALUES ('$name','$email','$password','$phone','$is_admin')";

    if ($conn->query($sql) === TRUE) {
        $msg = "✅ User added successfully";
    } else {
        $msg = "❌ Error: " . $conn->error;
    }
}

// --- Handle Update ---
if (isset($_POST['update_user'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $is_admin = isset($_POST['is_admin']) ? 1 : 0;

    // Update password only if provided
    if (!empty($_POST['password'])) {
        $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
        $sql = "UPDATE users SET name='$name', email='$email', password='$password', phone='$phone', is_admin='$is_admin' WHERE id='$id'";
    } else {
        $sql = "UPDATE users SET name='$name', email='$email', phone='$phone', is_admin='$is_admin' WHERE id='$id'";
    }

    if ($conn->query($sql) === TRUE) {
        $msg = "✅ User updated successfully";
    } else {
        $msg = "❌ Error: " . $conn->error;
    }
}

// --- Handle Delete ---
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $sql = "DELETE FROM users WHERE id='$id'";
    if ($conn->query($sql) === TRUE) {
        $msg = "✅ User deleted successfully";
    } else {
        $msg = "❌ Error: " . $conn->error;
    }
}

// --- Fetch Users ---
$result = $conn->query("SELECT * FROM users");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Users CRUD Management</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <style>
        header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 30px;
            background-color: #F0F4FC;
            flex-wrap: wrap;
            gap: 15px;
        }

        .logo img {
            height: 50px;
            display: block;
        }

        .head {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            justify-content: center;
        }

        .search {
            border: 2px solid #ccc;
            font-size: 15px;
            padding: 7px;
            border-radius: 6px;
            background-color: rgba(241, 235, 235, 0.753);
            min-width: 200px;
        }

        .button {
            border: none;
            padding: 9px 15px;
            font-size: 15px;
            border-radius: 4px;
            background-color: #0066CC;
            color: white;
            cursor: pointer;
            transition: 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .button:hover {
            background-color: #0056b3;
            box-shadow: 0px 4px 12px rgba(0, 0, 0, 0.2);
            transform: translateY(-2px);
        }
        
        .head a {
            text-decoration: none;
        }
    </style>
</head>
<body class="p-4">
<header>
        <div class="logo">
            <a href="home.php"><img src="hp.png" alt="logo"></a>
        </div>
        <div class="head">
            <label>
                <input type="text" placeholder="🔍What are you looking for?" class="search">
            </label>
            <?php if (!empty($_SESSION['is_admin'])): ?>
                <a href="admin.php" class="button" style="margin-left:10px;">Admin</a>
            <?php endif; ?>
            <a href="users_crud.php" class="button">Manage Users</a>
            <a href="login.php" class="button">Login/Sign Up</a>
            <a href="logout.php" class="btn btn-danger" style="margin-left:10px;">Logout</a>
            <a href="product.html" class="button">Products</a>
            <a href="cart.html" class="button">Cart</a>
            <a href="support.html" class="button support">Support</a>
            <a href="faq.html" class="button">FAQ</a>
        </div>
    </header>
<div class="container">
    <h2>User Management (CRUD)</h2>

    <!-- Messages -->
    <?php if (isset($msg)): ?>
        <div class="alert alert-info"><?= $msg ?></div>
    <?php endif; ?>

    <!-- Add User Form -->
    <div class="card p-3 mb-4">
        <h4>Add New User</h4>
        <form method="POST">
            <input type="text" name="name" placeholder="Name" class="form-control mb-2" required>
            <input type="email" name="email" placeholder="Email" class="form-control mb-2" required>
            <input type="password" name="password" placeholder="Password" class="form-control mb-2" required>
            <input type="text" name="phone" placeholder="Phone" class="form-control mb-2" required>
            <label><input type="checkbox" name="is_admin"> Admin</label><br>
            <button type="submit" name="add_user" class="btn btn-success mt-2">Add User</button>
        </form>
    </div>

    <!-- User Table -->
    <table class="table table-bordered">
        <tr>
            <th>Name</th><th>Email</th><th>Phone</th><th>Role</th><th>Actions</th>
        </tr>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['name'] ?></td>
            <td><?= $row['email'] ?></td>
            <td><?= $row['phone'] ?></td>
            <td><?= $row['is_admin'] ? 'Admin' : 'User' ?></td>
            <td>
                <!-- Inline Edit Form -->
                <form method="POST" style="display:inline-block;">
                    <input type="text" name="name" value="<?= $row['name'] ?>" class="form-control mb-1">
                    <input type="email" name="email" value="<?= $row['email'] ?>" class="form-control mb-1">
                    <input type="password" name="password" placeholder="New password (optional)" class="form-control mb-1">
                    <input type="text" name="phone" value="<?= $row['phone'] ?>" class="form-control mb-1">
                    <label><input type="checkbox" name="is_admin" <?= $row['is_admin'] ? 'checked' : '' ?>> Admin</label><br>
                    <button type="submit" name="update_user" class="btn btn-primary btn-sm mt-1">Update</button>
                </form>
                <a href="users_crud.php?delete=<?= $row['email'] ?>" 
                   class="btn btn-danger btn-sm mt-1"
                   onclick="return confirm('Delete this user?')">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

</body>
</html>
