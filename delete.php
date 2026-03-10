<?php
require 'config.php';

try {

  
    if(isset($_GET['order_id'])) {
        $stmt = $restaurant->prepare("DELETE FROM orders WHERE order_id = ?");
        $stmt->execute([$_GET['order_id']]);
        header("Location: landing.php?tab=orders&deleted=1");
        exit;
    }

  
    if(isset($_GET['customer_id'])) {
        $stmt = $restaurant->prepare("DELETE FROM orders WHERE customer_id = ?");
        $stmt->execute([$_GET['customer_id']]);

        $stmt2 = $restaurant->prepare("DELETE FROM customer WHERE customer_id = ?");
        $stmt2->execute([$_GET['customer_id']]);
        header("Location: landing.php?tab=customers&deleted=1");
        exit;
    }


    if(isset($_GET['item_id'])) {
        $stmt = $restaurant->prepare("DELETE FROM orders WHERE item_id = ?");
        $stmt->execute([$_GET['item_id']]);

        $stmt2 = $restaurant->prepare("DELETE FROM menuitems WHERE item_id = ?");
        $stmt2->execute([$_GET['item_id']]);
        header("Location: landing.php?tab=menu&deleted=1");
        exit;
    }

} catch(PDOException $e) {
    die("Error: " . $e->getMessage());
}


header("Location: landing.php");
exit;
?>
