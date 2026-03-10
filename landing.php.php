<?php
require 'config.php';

$recentOrders = [];
$customers    = [];
$menuItems    = [];

try {
    $stmtOrders = $restaurant->query("
        SELECT o.order_id, o.order_date, o.quantity,
               c.first_name, c.last_name,
               m.dish_name, m.price, m.category
        FROM orders o
        JOIN customer c ON o.customer_id = c.customer_id
        JOIN menuitems m ON o.item_id = m.item_id
        ORDER BY o.order_id DESC
    ");
    $recentOrders = $stmtOrders->fetchAll(PDO::FETCH_ASSOC);

    $customers = $restaurant->query("SELECT * FROM customer ORDER BY customer_id DESC")->fetchAll(PDO::FETCH_ASSOC);
    $menuItems = $restaurant->query("SELECT * FROM menuitems ORDER BY item_id DESC")->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
  
}

$activeTab = isset($_GET['tab']) ? $_GET['tab'] : 'orders';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Customer Management</title>
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }

    body {
      font-family: Arial, sans-serif;
      background: #f2f2f2;
    }

  
    .tab-bar {
      display: flex;
      gap: 4px;
      padding: 18px 20px 0 20px;
      background: #f2f2f2;
    }
    .tab-bar a {
      padding: 9px 22px;
      font-size: 13px;
      font-weight: bold;
      text-decoration: none;
      border-radius: 5px 5px 0 0;
      color: #333;
      background: #ddd;
    }
    .tab-bar a.active {
      background: #0e0bd5;
      color: white;
    }
    .tab-bar a:hover:not(.active) {
      background: #ccc;
    }

   
    .main-box {
      margin: 0 20px 20px 20px;
      background: white;
      border: 1px solid #ccc;
      padding: 18px;
      display: flex;
      gap: 24px;
      align-items: flex-start;
    }

   
    .table-side { flex: 1; }

    table {
      width: 100%;
      border-collapse: collapse;
      font-size: 13px;
      margin-top: 6px;
    }
    th {
      background: #14064d;
      color: white;
      padding: 8px 10px;
      text-align: left;
      font-weight: normal;
    }
    td {
      padding: 7px 10px;
      border-bottom: 1px solid #eee;
      font-size: 13px;
    }
    tr:hover td { background: #f9f9f9; }

    .btn-edit {
      background: #4922f6; color: white;
      border: none; padding: 3px 10px;
      font-size: 12px; cursor: pointer;
      text-decoration: none; display: inline-block;
      border-radius: 3px;
    }
    .btn-delete {
      background: #f44336; color: white;
      border: none; padding: 3px 10px;
      font-size: 12px; cursor: pointer;
      text-decoration: none; display: inline-block;
      border-radius: 3px;
    }
    .no-data {
      text-align: center; color: #aaa;
      padding: 20px; font-style: italic; font-size: 13px;
    }

   
    .form-side {
      width: 230px;
      flex-shrink: 0;
      border: 1px solid #ccc;
      padding: 12px;
      background: #fafafa;
    }
    .form-side h4 {
      font-size: 13px;
      font-weight: bold;
      margin-bottom: 10px;
      color: #333;
    }
    .form-side input,
    .form-side select {
      width: 100%;
      padding: 6px 8px;
      margin-bottom: 7px;
      border: 1px solid #bbb;
      font-size: 12px;
      border-radius: 2px;
    }
    .form-side input:focus,
    .form-side select:focus {
      border-color: #4208a5;
      outline: none;
    }
    .btn-submit {
      width: 100%;
      padding: 8px;
      background: #4CAF50;
      color: white;
      border: none;
      font-size: 13px;
      font-weight: bold;
      cursor: pointer;
      border-radius: 3px;
      margin-top: 2px;
    }
    .btn-submit:hover { background: #43a047; }
  </style>
</head>
<body>


<div class="tab-bar">
  <a href="?tab=orders"    class="<?= $activeTab === 'orders'    ? 'active' : '' ?>">Orders</a>
  <a href="?tab=customers" class="<?= $activeTab === 'customers' ? 'active' : '' ?>">Customers</a>
  <a href="?tab=menu"      class="<?= $activeTab === 'menu'      ? 'active' : '' ?>">Menu Items</a>
</div>


<div class="main-box">

 
  <div class="table-side">

    <?php if ($activeTab === 'orders'): ?>
    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Customer</th>
          <th>Dish</th>
          <th>Total</th>
          <th>Date</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($recentOrders)): ?>
          <tr><td colspan="6" class="no-data">No orders found.</td></tr>
        <?php else: ?>
          <?php foreach ($recentOrders as $row):
            $total = $row['price'] * $row['quantity'];
          ?>
          <tr>
            <td><?= htmlspecialchars($row['order_id']) ?></td>
            <td><?= htmlspecialchars($row['first_name'] . ' ' . $row['last_name']) ?></td>
            <td><?= htmlspecialchars($row['dish_name']) ?></td>
            <td>&#8369;<?= number_format($total, 2) ?></td>
            <td><?= htmlspecialchars($row['order_date']) ?></td>
            <td>
              <a href="update.php?order_id=<?= $row['order_id'] ?>" class="btn-edit">Edit</a>
              <a href="delete.php?order_id=<?= $row['order_id'] ?>" class="btn-delete" onclick="return confirm('Delete this order?')">Delete</a>
            </td>
          </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>

    <?php elseif ($activeTab === 'customers'): ?>
    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>First Name</th>
          <th>Last Name</th>
          <th>Phone</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($customers)): ?>
          <tr><td colspan="5" class="no-data">No customers found.</td></tr>
        <?php else: ?>
          <?php foreach ($customers as $c): ?>
          <tr>
            <td><?= htmlspecialchars($c['customer_id']) ?></td>
            <td><?= htmlspecialchars($c['first_name']) ?></td>
            <td><?= htmlspecialchars($c['last_name']) ?></td>
            <td><?= htmlspecialchars($c['phone_number']) ?></td>
            <td>
              <a href="update.php?update_customer=<?= $c['customer_id'] ?>" class="btn-edit">Edit</a>
              <a href="delete.php?customer_id=<?= $c['customer_id'] ?>" class="btn-delete" onclick="return confirm('Delete this customer?')">Delete</a>
            </td>
          </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>

    <?php elseif ($activeTab === 'menu'): ?>
    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Dish Name</th>
          <th>Category</th>
          <th>Price</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($menuItems)): ?>
          <tr><td colspan="5" class="no-data">No menu items found.</td></tr>
        <?php else: ?>
          <?php foreach ($menuItems as $item): ?>
          <tr>
            <td><?= htmlspecialchars($item['item_id']) ?></td>
            <td><?= htmlspecialchars($item['dish_name']) ?></td>
            <td><?= htmlspecialchars($item['category']) ?></td>
            <td>&#8369;<?= number_format($item['price'], 2) ?></td>
            <td>
              <a href="update.php?update_item=<?= $item['item_id'] ?>" class="btn-edit">Edit</a>
              <a href="delete.php?item_id=<?= $item['item_id'] ?>" class="btn-delete" onclick="return confirm('Delete this item?')">Delete</a>
            </td>
          </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
    <?php endif; ?>

  </div>


  <div class="form-side">

    <?php if ($activeTab === 'orders'): ?>
      <h4>Add New Order</h4>
      <form action="insert.php" method="POST">
        <input type="text"   name="first_name"   placeholder="First Name"   required>
        <input type="text"   name="last_name"    placeholder="Last Name"    required>
        <input type="text"   name="phone_number" placeholder="Phone Number" required>
        <input type="text"   name="dish_name"    placeholder="Dish Name"    required>
        <input type="number" name="price"        placeholder="Price"  step="0.01" required>
        <select name="category" required>
          <option value="">-- Category --</option>
          <option>Appetizer</option>
          <option>Main</option>
          <option>Dessert</option>
          <option>Beverage</option>
          <option>Side</option>
        </select>
        <input type="date"   name="order_date" required>
        <input type="number" name="quantity"   placeholder="Quantity" min="1" required>
        <button type="submit" name="add" class="btn-submit">Submit Order</button>
      </form>

    <?php elseif ($activeTab === 'customers'): ?>
      <h4>Add New Customer</h4>
      <form action="insert.php" method="POST">
        <input type="text" name="first_name"   placeholder="First Name"   required>
        <input type="text" name="last_name"    placeholder="Last Name"    required>
        <input type="text" name="phone_number" placeholder="Phone Number" required>
        <button type="submit" name="add_customer" class="btn-submit">Add Customer</button>
      </form>

    <?php elseif ($activeTab === 'menu'): ?>
      <h4>Add Menu Item</h4>
      <form action="insert.php" method="POST">
        <input type="text"   name="dish_name" placeholder="Dish Name" required>
        <input type="number" name="price"     placeholder="Price" step="0.01" required>
        <select name="category" required>
          <option value="">-- Category --</option>
          <option>Appetizer</option>
          <option>Main</option>
          <option>Dessert</option>
          <option>Beverage</option>
          <option>Side</option>
        </select>
        <button type="submit" name="add_item" class="btn-submit">Add Item</button>
      </form>
    <?php endif; ?>

  </div>

</div>

</body>
</html>
