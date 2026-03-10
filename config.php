<?php
$host     = "localhost";
$dbname   = "restaurant";
$username = "root";
$password = "";

try {
   
    $restaurant = new PDO("mysql:host=$host", $username, $password);
    $restaurant->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $restaurant->exec("CREATE DATABASE IF NOT EXISTS `$dbname`");

    
    $restaurant->exec("USE `$dbname`");

    
    $restaurant->exec("
        CREATE TABLE IF NOT EXISTS customer (
            customer_id  INT AUTO_INCREMENT PRIMARY KEY,
            first_name   VARCHAR(50) NOT NULL,
            last_name    VARCHAR(50) NOT NULL,
            phone_number VARCHAR(20) NOT NULL
        )
    ");

    $restaurant->exec("
        CREATE TABLE IF NOT EXISTS menuitems (
            item_id   INT AUTO_INCREMENT PRIMARY KEY,
            dish_name VARCHAR(100) NOT NULL,
            price     DECIMAL(10,2) NOT NULL,
            category  VARCHAR(50) NOT NULL
        )
    ");

    $restaurant->exec("
        CREATE TABLE IF NOT EXISTS orders (
            order_id    INT AUTO_INCREMENT PRIMARY KEY,
            customer_id INT NOT NULL,
            item_id     INT NOT NULL,
            order_date  DATE NOT NULL,
            quantity    INT NOT NULL,
            FOREIGN KEY (customer_id) REFERENCES customer(customer_id),
            FOREIGN KEY (item_id)     REFERENCES menuitems(item_id)
        )
    ");

} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>
