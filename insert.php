<?php  
    require 'config.php';

    if(isset($_POST['add'])) {

        $first_name   = isset($_POST['first_name'])   ? trim($_POST['first_name'])   : '';
        $last_name    = isset($_POST['last_name'])     ? trim($_POST['last_name'])    : '';
        $phone_number = isset($_POST['phone_number'])  ? trim($_POST['phone_number']) : '';
        $dish_name    = isset($_POST['dish_name'])     ? trim($_POST['dish_name'])    : '';
        $price        = isset($_POST['price'])         ? $_POST['price']              : '';
        $category     = isset($_POST['category'])      ? trim($_POST['category'])     : '';
        $order_date   = isset($_POST['order_date'])    ? $_POST['order_date']         : '';
        $quantity     = isset($_POST['quantity'])      ? $_POST['quantity']           : '';

        // Validation
        if(empty($first_name) || empty($last_name) || empty($phone_number) || empty($dish_name)
            || empty($price) || empty($category) || empty($order_date) || empty($quantity)) {
            echo "All fields are required!";
            exit;
        }

        try {

            // 1. Check if customer already exists, if not insert
            $chkCustomer = $restaurant->prepare("SELECT customer_id FROM customer WHERE first_name = ? AND last_name = ? AND phone_number = ?");
            $chkCustomer->execute([$first_name, $last_name, $phone_number]);
            $existingCustomer = $chkCustomer->fetch(PDO::FETCH_ASSOC);

            if($existingCustomer) {
                // Customer already exists, reuse their ID
                $customer_id = $existingCustomer['customer_id'];
            } else {
                // New customer, insert them
                $stmt = $restaurant->prepare("INSERT INTO customer (first_name, last_name, phone_number) VALUES (?, ?, ?)");
                $stmt->execute([$first_name, $last_name, $phone_number]);
                $customer_id = $restaurant->lastInsertId();
            }

            // 2. Check if menu item already exists, if not insert
            $chkItem = $restaurant->prepare("SELECT item_id FROM menuitems WHERE dish_name = ? AND category = ?");
            $chkItem->execute([$dish_name, $category]);
            $existingItem = $chkItem->fetch(PDO::FETCH_ASSOC);

            if($existingItem) {
                // Menu item already exists, reuse its ID
                $item_id = $existingItem['item_id'];
            } else {
                // New menu item, insert it
                $stmt2 = $restaurant->prepare("INSERT INTO menuitems (dish_name, price, category) VALUES (?, ?, ?)");
                $stmt2->execute([$dish_name, $price, $category]);
                $item_id = $restaurant->lastInsertId();
            }

            // 3. Insert the order (always new)
            $stmt3 = $restaurant->prepare("INSERT INTO orders (customer_id, item_id, order_date, quantity) VALUES (?, ?, ?, ?)");
            $stmt3->execute([$customer_id, $item_id, $order_date, $quantity]);

            // 4. Redirect back to dashboard
            header("Location: landing.php?tab=orders&success=1");
            exit;

        } catch(PDOException $e) {
            echo "Error: " . $e->getMessage();
        }
    }
?>
