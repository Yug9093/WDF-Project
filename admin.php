<?php
require __DIR__.'/database-config.php';

if (!is_admin()) { http_response_code(403); exit('Forbidden'); }

if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['delete_email'])) {
    $del = $conn->prepare('DELETE FROM users WHERE email=? LIMIT 1');
    $del->bind_param('s', $_POST['delete_email']);
    $del->execute();
    header('Location: admin.php'); exit;
}

// Fetch users newest first
$res = $conn->query('SELECT name,email,phone,is_admin FROM users ORDER BY  email ASC');
$rownum = 0;
?>
<!doctype html>
<html lang="en"><head><meta charset="utf-8"><title>Admin - Users</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">

<style>
  body{font-family:system-ui,Segoe UI,Roboto,Arial;margin:20px;background:#f7f9fc}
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
  h1{margin:10px 0 ; text-align:center;}
  table{width:100%;border-collapse:collapse;background:#fff}
  th,td{padding:10px;border-bottom:1px solid #e5e7eb;text-align:left}
  th{background:#4b5563;color:#fff}
  .badge{padding:3px 8px;border-radius:10px;font-size:12px}
  .admin{background:#ef4444;color:#fff}
  .user{background:#10b981;color:#fff}
  .btn{border:0;padding:6px 10px;border-radius:4px;color:#fff;cursor:pointer}
  .edit{background:#06b6d4}
  .delete{background:#ef4444}
  form{display:inline}
</style></head><body>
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
  <h1>ADMIN DASHBOARD</h1>
  <table>
    <tr>
      <th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Actions</th>
    </tr>
    <?php while($u = $res->fetch_assoc()): $rownum++; ?>
      <tr>
        <td><?php echo $rownum; ?></td>
        <td><?php echo htmlspecialchars($u['name']); ?></td>
        <td><?php echo htmlspecialchars($u['email']); ?></td>
        <td><span class="badge <?php echo $u['is_admin']?'admin':'user'; ?>"><?php echo $u['is_admin']?'Admin':'User'; ?></span></td>
        <td>
          <!-- Optional Edit button can link to your existing edit page if any -->
          <!-- <a class="btn edit" href="edit-user.php?email=<?php echo urlencode($u['email']); ?>">Edit</a> -->
          <form method="post" onsubmit="return confirm('Delete this user?');">
            <input type="hidden" name="delete_email" value="<?php echo htmlspecialchars($u['email']); ?>">
            <button class="btn delete" type="submit">Delete</button>
          </form>
        </td>
      </tr>
    <?php endwhile; ?>
  </table>
</body></html>
