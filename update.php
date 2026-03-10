<?php
require 'config.php';

// ── UPDATE CUSTOMER ──
if(isset($_POST['update_customer'])){
    $customer_id  = $_POST['customer_id'];
    $first_name   = $_POST['first_name'];
    $last_name    = $_POST['last_name'];
    $phone_number = $_POST['phone_number'];

    $stmt = $restaurant->prepare("UPDATE customer SET first_name = ?, last_name = ?, phone_number = ? WHERE customer_id = ?");
    $stmt->execute([$first_name, $last_name, $phone_number, $customer_id]);
    header("Location: landing.php?tab=customers");
    exit;
}

// ── UPDATE MENU ITEM ──
if(isset($_POST['update_item'])){
    $item_id   = $_POST['item_id'];
    $dish_name = $_POST['dish_name'];
    $price     = $_POST['price'];
    $category  = $_POST['category'];

    $stmt = $restaurant->prepare("UPDATE menuitems SET dish_name = ?, price = ?, category = ? WHERE item_id = ?");
    $stmt->execute([$dish_name, $price, $category, $item_id]);
    header("Location: landing.php?tab=menu");
    exit;
}

// ── UPDATE ORDER ──
if(isset($_POST['update_order'])){
    $order_id   = $_POST['order_id'];
    $order_date = $_POST['order_date'];
    $quantity   = $_POST['quantity'];

    $stmt = $restaurant->prepare("UPDATE orders SET order_date = ?, quantity = ? WHERE order_id = ?");
    $stmt->execute([$order_date, $quantity, $order_id]);
    header("Location: landing.php?tab=orders");
    exit;
}

// ── FETCH RECORD TO EDIT ──
$edit_customer = null;
if(isset($_GET['update_customer'])){
    $stmt = $restaurant->prepare("SELECT * FROM customer WHERE customer_id = ?");
    $stmt->execute([$_GET['update_customer']]);
    $edit_customer = $stmt->fetch(PDO::FETCH_ASSOC);
}

$edit_menuitems = null;
if(isset($_GET['update_item'])){
    $stmt = $restaurant->prepare("SELECT * FROM menuitems WHERE item_id = ?");
    $stmt->execute([$_GET['update_item']]);
    $edit_menuitems = $stmt->fetch(PDO::FETCH_ASSOC);
}

$edit_order = null;
if(isset($_GET['order_id'])){
    $stmt = $restaurant->prepare("
        SELECT o.order_id, o.order_date, o.quantity,
               c.first_name, c.last_name,
               m.dish_name, m.price, m.category
        FROM orders o
        JOIN customer c ON o.customer_id = c.customer_id
        JOIN menuitems m ON o.item_id = m.item_id
        WHERE o.order_id = ?
    ");
    $stmt->execute([$_GET['order_id']]);
    $edit_order = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Update Record</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f0f0f0;
      margin: 0; padding: 0;
    }
    .navbar {
      background-color: #333;
      padding: 10px 20px;
      display: flex; align-items: center; gap: 15px;
    }
    .navbar a {
      color: white; text-decoration: none;
      font-size: 14px; padding: 5px 10px;
    }
    .navbar a:hover { background-color: #555; border-radius: 4px; }

    .container {
      max-width: 500px;
      margin: 40px auto;
      padding: 0 20px;
    }
    .card {
      background: white;
      border: 1px solid #aaa;
      padding: 25px;
    }
    .card h3 {
      margin: 0 0 20px 0;
      font-size: 16px;
      color: #333;
      border-bottom: 2px solid #4CAF50;
      padding-bottom: 8px;
    }
    label {
      display: block;
      font-size: 13px;
      color: #555;
      margin-bottom: 4px;
      font-weight: bold;
    }
    input[type="text"],
    input[type="number"],
    input[type="date"],
    select {
      width: 100%;
      padding: 8px;
      margin-bottom: 14px;
      border: 1px solid #ccc;
      font-size: 13px;
      box-sizing: border-box;
    }
    input:focus, select:focus {
      border-color: #4CAF50;
      outline: none;
    }
    .btn-row { display: flex; gap: 10px; margin-top: 5px; }
    .btn-save {
      background: #4CAF50; color: white;
      border: none; padding: 9px 24px;
      font-size: 13px; cursor: pointer; flex: 1;
    }
    .btn-save:hover { background: #45a049; }
    .btn-cancel {
      background: #aaa; color: white;
      border: none; padding: 9px 24px;
      font-size: 13px; cursor: pointer;
      text-decoration: none; text-align: center;
    }
    .btn-cancel:hover { background: #999; }
    .no-record {
      text-align: center; color: #999;
      padding: 40px; font-style: italic;
    }
    .readonly-info {
      background: #f9f9f9; border: 1px solid #ddd;
      padding: 8px 10px; margin-bottom: 14px;
      font-size: 13px; color: #555;
    }
    .info-label { font-size: 11px; color: #999; margin-bottom: 2px; }
  </style>
</head>
<body>

<div class="navbar">
  <a href="landing.php">Home</a>
  <a href="insert.php">Add Order</a>
  <a href="landing.php">View Orders</a>
  <a href="update.php">Update</a>
  <a href="delete.php">Delete</a>
</div>

<div class="container">

  <!-- ── EDIT ORDER ── -->
  <?php if($edit_order): ?>
  <div class="card">
    <h3>✏️ Edit Order #<?= htmlspecialchars($edit_order['order_id']) ?></h3>

    <div class="info-label">Customer</div>
    <div class="readonly-info"><?= htmlspecialchars($edit_order['first_name'] . ' ' . $edit_order['last_name']) ?></div>

    <div class="info-label">Dish</div>
    <div class="readonly-info"><?= htmlspecialchars($edit_order['dish_name']) ?> — ₱<?= number_format($edit_order['price'], 2) ?></div>

    <form method="POST" action="update.php">
      <input type="hidden" name="order_id" value="<?= htmlspecialchars($edit_order['order_id']) ?>">

      <label>Order Date</label>
      <input type="date" name="order_date" value="<?= htmlspecialchars($edit_order['order_date']) ?>" required />

      <label>Quantity</label>
      <input type="number" name="quantity" value="<?= htmlspecialchars($edit_order['quantity']) ?>" min="1" required />

      <div class="btn-row">
        <button type="submit" name="update_order" class="btn-save">Save Changes</button>
        <a href="landing.php?tab=orders" class="btn-cancel">Cancel</a>
      </div>
    </form>
  </div>

  <!-- ── EDIT CUSTOMER ── -->
  <?php elseif($edit_customer): ?>
  <div class="card">
    <h3>✏️ Edit Customer #<?= htmlspecialchars($edit_customer['customer_id']) ?></h3>
    <form method="POST" action="update.php">
      <input type="hidden" name="customer_id" value="<?= htmlspecialchars($edit_customer['customer_id']) ?>">

      <label>First Name</label>
      <input type="text" name="first_name" value="<?= htmlspecialchars($edit_customer['first_name']) ?>" required />

      <label>Last Name</label>
      <input type="text" name="last_name" value="<?= htmlspecialchars($edit_customer['last_name']) ?>" required />

      <label>Phone Number</label>
      <input type="text" name="phone_number" value="<?= htmlspecialchars($edit_customer['phone_number']) ?>" required />

      <div class="btn-row">
        <button type="submit" name="update_customer" class="btn-save">Save Changes</button>
        <a href="landing.php?tab=customers" class="btn-cancel">Cancel</a>
      </div>
    </form>
  </div>

  <!-- ── EDIT MENU ITEM ── -->
  <?php elseif($edit_menuitems): ?>
  <div class="card">
    <h3>✏️ Edit Menu Item #<?= htmlspecialchars($edit_menuitems['item_id']) ?></h3>
    <form method="POST" action="update.php">
      <input type="hidden" name="item_id" value="<?= htmlspecialchars($edit_menuitems['item_id']) ?>">

      <label>Dish Name</label>
      <input type="text" name="dish_name" value="<?= htmlspecialchars($edit_menuitems['dish_name']) ?>" required />

      <label>Price</label>
      <input type="number" name="price" value="<?= htmlspecialchars($edit_menuitems['price']) ?>" step="0.01" min="0" required />

      <label>Category</label>
      <select name="category" required>
        <?php foreach(['Appetizer','Main','Dessert','Beverage','Side'] as $cat): ?>
          <option value="<?= $cat ?>" <?= $edit_menuitems['category'] === $cat ? 'selected' : '' ?>><?= $cat ?></option>
        <?php endforeach; ?>
      </select>

      <div class="btn-row">
        <button type="submit" name="update_item" class="btn-save">Save Changes</button>
        <a href="landing.php?tab=menu" class="btn-cancel">Cancel</a>
      </div>
    </form>
  </div>

  <!-- ── NO RECORD SELECTED ── -->
  <?php else: ?>
  <div class="card">
    <div class="no-record">
      No record selected.<br><br>
      <a href="landing.php" style="color:#4CAF50;">← Go back to Dashboard</a>
    </div>
  </div>
  <?php endif; ?>

</div>
</body>
</html>
