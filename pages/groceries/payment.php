<?php 
//Author: Erick
//This file processes payment and the order

//starts the session
session_start();

//gets cart and total from groceries.php
$cart = $_SESSION["grocery_cart"] ?? [];
$total = $_SESSION["grocery_total"] ?? 0;

//delivery fee and final total calculations
$deliveryFee = 3.00;
$finalTotal = $total + $deliveryFee;

//checks if cart exists
if (empty($cart)){
    echo "<h2>Your grocery cart is empty.</h2>";
    echo '<p><a href="groceries.html">Go back to choose groceries</a></p>';
    exit;
}

//checks submitted order and retrieves delivery info from delivery.php
$orderPlaced = ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["payment"]));
if (!$orderPlaced){
    $_SESSION["delivery_info"] = [
        "name" => $_POST["name"] ?? "",
        "location" => $_POST["location"] ?? "",
        "address" => $_POST["address"] ?? "",
        "room" => $_POST["room"] ?? "",
        "time" => $_POST["time"] ?? "",
        "minutes" => $_POST["minutes"] ?? "",
        "ampm" => $_POST["ampm"] ?? ""
    ];
}

//gets saved delivery info
$delivery = $_SESSION["delivery_info"] ?? [];

//stores database order info
$orderSaved = false;
$orderId = 0;
$dbError = "";

//saves the customer order into MySQL database
if ($orderPlaced){
    //connects to UMBC database
    $conn = mysqli_connect("studentdb-maria.gl.umbc.edu", "ME62770", "ME62770", "ME62770");


    if (!$conn){
        $dbError = "Database connection failed.";
    }
    else{

        try {

            //starts a database transaction
            mysqli_begin_transaction($conn);

            //gets delivery information
            $customerName = $delivery["name"] ?? "";
            $deliveryLocation = $delivery["location"] ?? "";
            $address = $delivery["address"] ?? "";
            $room = $delivery["room"] ?? "";

            //combines delivery time
            $deliveryTime = ($delivery["time"] ?? "") . ":"
                . ($delivery["minutes"] ?? "") . " "
                . ($delivery["ampm"] ?? "");

            //gets selected payment method
            $paymentMethod = $_POST["payment"];

            //inserts the main order into grocery_orders
            $sql = "INSERT INTO grocery_orders
                (customer_name, delivery_location, address, room,
                delivery_time, subtotal, delivery_fee, total,
                payment_method)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

            $stmt = mysqli_prepare($conn, $sql);

            mysqli_stmt_bind_param(
                $stmt,
                "sssssddds",
                $customerName,
                $deliveryLocation,
                $address,
                $room,
                $deliveryTime,
                $total,
                $deliveryFee,
                $finalTotal,
                $paymentMethod
            );

            mysqli_stmt_execute($stmt);

            //gets the order ID 
            $orderId = mysqli_insert_id($conn);

            mysqli_stmt_close($stmt);

            //inserts each grocery item into grocery_order_items
            $itemSQL = "INSERT INTO grocery_order_items
                (order_id, product_name, price, quantity, subtotal)
                VALUES (?, ?, ?, ?, ?)";

            $itemStmt = mysqli_prepare($conn, $itemSQL);

            foreach ($cart as $item){

                $productName = $item["name"];
                $price = $item["price"];
                $quantity = $item["quantity"];
                $itemSubtotal = $item["subtotal"];

                mysqli_stmt_bind_param(
                    $itemStmt,
                    "isdid",
                    $orderId,
                    $productName,
                    $price,
                    $quantity,
                    $itemSubtotal
                );

                mysqli_stmt_execute($itemStmt);
            }

            mysqli_stmt_close($itemStmt);

            //saves all database changes
            mysqli_commit($conn);

            $orderSaved = true;

            mysqli_close($conn);

        }
        catch (mysqli_sql_exception $e){

            //undoes database changes if something goes wrong
            mysqli_rollback($conn);

            $dbError = "Unable to save your order. Please try again.";

            mysqli_close($conn);
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Payment Page php</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <h1>UMBC Online Groceries</h1>
    <a href="login.html">Logout</a>

    <!--Returns cart delivery location and total price -->
    <?php if ($orderPlaced && $orderSaved): ?>
        
        <h2>Order Confirmation Number: <?php echo $orderId; ?></h2>
        <p>Thank you for placing your order, <?php echo htmlspecialchars($delivery["name"] ?? "Customer"); ?>!</p>

        <h3>Payment Method: <?php echo htmlspecialchars($_POST["payment"]); ?></h3>
        <h3>Delivery Information</h3>
        <p>Name: <?php echo htmlspecialchars($delivery["name"] ?? ""); ?></p>
        <p>Delivery Location: <?php echo htmlspecialchars($delivery["location"] ?? ""); ?></p>
        <p>Address: <?php echo htmlspecialchars($delivery["address"] ?? ""); ?></p>
        <p>Room or Apartment: <?php echo htmlspecialchars($delivery["room"] ?? ""); ?></p>
        <p>
            Delivery Time: <?php echo htmlspecialchars($delivery["time"] ?? ""); ?>:
            <?php echo htmlspecialchars($delivery["minutes"] ?? ""); ?>
            <?php echo htmlspecialchars($delivery["ampm"] ?? ""); ?>
        </p>

        <h3>Total Paid: $<?php echo number_format($finalTotal, 2); ?></h3>
        <p><a href="groceries.html">Return to Groceries</a></p>

        <?php elseif($orderPlaced && !$orderSaved): ?>
            <h2>Order Could Not Be Saved</h2>
            <p><?php echo htmlspecialchars($dbError); ?></p>
            <p><a href="groceries.html">Return to Groceries</a></p>


        <?php else: ?>
            <h2>Payment Information</h2>
            <h3>Order Summary:</h3>
            <p>Review your cart before placing an order</p>
            <p>
                Subtotal: $<?php echo number_format($total, 2); ?><br/>
                Delivery Fee: $<?php echo number_format($deliveryFee, 2); ?><br/>
                <strong>Total: $<?php echo number_format($finalTotal, 2); ?></strong>
            </p>
        
        <!--Collects payment info-->
        <form action="payment.php" method="POST">
            <h3>Select Payment Method:</h3>
            <input type="radio" id="card" name="payment" value="Card" required>
            <label for="card">Credit or Debit Card</label><br/>

            <input type="radio" id="campuscard" name="payment" value="Campuscard">
            <label for="campuscard">Campus Card Payment</label><br/>

            <label for="expiration">Expiration Date:</label>
            <input type="month" id="expiration" name="expiration"><br/>

            <input type="submit" value="Place Order">
            <p><a href="groceries.html">Back to Groceries</a></p>
        </form>
    
    <?php endif; ?>



</body>
</html>

