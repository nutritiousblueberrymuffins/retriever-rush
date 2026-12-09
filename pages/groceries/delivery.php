<?php
//Author: Erick
//This file purpose is to display the delivery information 
//and the users order

//starts the session
session_start();

//gets the cart and total from groceries.php
$cart = $_SESSION["grocery_cart"] ?? [];
$total = $_SESSION["grocery_total"] ?? 0;

if (empty($cart)){
    echo "<h2>Your grocery cart is empty.</h2>";
    echo '<p><a href="groceries.html">Go back to groceries</a></p>';
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Delivery Page php</title>
    <link rel="stylesheet" href="styles.css">

</head>
<body>

<h1>UMBC Online Grocery</h1>
<h2>Delivery Location</h2>
<h3>Your Grocery Order</h3>

<table border="1" cellpadding="8">
    <tr>
        <th>Product</th>
        <th>Price</th>
        <th>Quantity</th>
        <th>Subtotal</th>
    </tr>

    <?php foreach ($cart as $item): ?>
    <tr>
        <td><?php echo htmlspecialchars($item["name"]); ?></td>
        <td>$<?php echo number_format($item["price"], 2); ?></td>
        <td><?php echo $item["quantity"]; ?></td>
        <td>$<?php echo number_format($item["subtotal"], 2); ?></td>
    </tr>

    <?php endforeach; ?>
</table>

    <h3>Total: $<?php echo number_format($total, 2); ?></h3>

    <!--Gets delivery info-->
    <form action="payment.php" method="POST">

        <label for="name">Enter Your Full Name: </label>
        <input type="text" id="name" name="name" required>
        <br/>

        <label for="location">Delivery Location: </label>
        <select id="location" name="location" required>
            <option value="">Choose A Location For Delivery</option>
            <option value="Dorm">Campus Dorms</option>
            <option value="Apartment">Off-Campus apartment</option>
            <option value="Other">Other Address</option>
        </select>
        <br/>

        <label for="address">Street Address or Building: </label>
        <input type="text" id="address" name="address" required>
        <br/>

        <label for="room">Room or Apartment Number: </label>
        <input type="text" id="room" name="room">
        <br/>

        <label for="time">Preferred Delivery Time: </label>
        <input type="number" id="time" name="time"
            min="1" max="12" placeholder="Hour" required>

        <label for="minutes">:</label>
        <input type="number" id="minutes" name="minutes"
            min="0" max="59" placeholder="Minutes" required>

        <select id="ampm" name="ampm" required>
            <option value="">AM or PM</option>
            <option value="AM">AM</option>
            <option value="PM">PM</option>
        </select>

        <br/>

        <input type="submit" value="Proceed to Payment">

        <p><a href="groceries.html">Back to Groceries</a></p>

    </form>


</body>
</html>