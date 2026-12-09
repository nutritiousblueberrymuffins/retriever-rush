<?php
//author: Erick
//This file will process the selected groceries items from groceries.html
// and display the checkout summary

//creates session and connects to my UMBC database
session_start();
$conn = mysqli_connect("studentdb-maria.gl.umbc.edu", "ME62770"
    , "ME62770", "ME62770");

//checks if connection to database works
if (!$conn){
    die("Database connection failed: " . mysqli_connect_error());
}

//list of groceries and prices
$products = [
    "Pineapples" => 8.00,
    "Strawberries" => 6.70,
    "Grapes" => 5.90,
    "Milk" => 4.99,
    "Eggs" => 5.99,
    "Cheese" => 3.89,
    "Doritos" => 3.39,
    "Pocky" => 4.39,
    "Pringles" => 4.39
];

//stores selected products data
$cart = [];
$total = 0;

//checks if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["item"])){

    $quantityFields = [
        "Pineapples" => "pineapple_quantity",
        "Strawberries" => "strawberry_quantity",
        "Grapes" => "grapes_quantity",
        "Milk" => "milk_quantity",
        "Eggs" => "eggs_quantity",
        "Cheese" => "cheese_quantity",
        "Doritos" => "doritos_quantity",
        "Pocky" => "pocky_quantity",
        "Pringles" => "pringles_quantity"
    ];

    //gets selected check boxes
    $selectedItems = $_POST["item"];

    foreach ($selectedItems as $item){
        //finds the quantity for each product
        if (isset($quantityFields[$item])){
            $quantityName = $quantityFields[$item];
        }
        else{
            continue;
        }

        if (isset($_POST[$quantityName])){
            $quantity = (int) $_POST[$quantityName];
        }
        else{
            $quantity = 0;
        }
        
        //checks if quantity is greater than 0 to add to cart
        if(isset($products[$item]) && $quantity > 0) {
            $price = $products[$item];
            $subtotal = $price * $quantity;

            $cart[] = [
                "name" => $item,
                "price" => $price,
                "quantity" => $quantity,
                "subtotal" => $subtotal
            ];

            $total += $subtotal;

        }
    }

}

//makes sure user selects a product
if (empty($cart)){
    ?>
    
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="utf-8">
        <title>Grocery Checkout</title>
        <link rel="stylesheet" href="styles.css">
    </head>
    <body>
    
        <h1>No Groceries were selected.</h1>
    
        <p>
            <a href="groceries.html">
                Go get some groceries. Your body needs nutrients
            </a>
        </p>
    
    </body>
    </html>
    
    <?php
        exit;
    }
    
    //saves cart data and total for the next page
    $_SESSION["grocery_cart"] = $cart;
    $_SESSION["grocery_total"] = $total;
    
    ?>
    
    <!DOCTYPE html>
    <html lang="en">
        <head>
            <meta charset="utf-8">
            <title>Grocery Checkout</title>
            <link rel="stylesheet" href="styles.css">
        </head>
    <body>
    
    <h1>Grocery Checkout</h1>
    
    <h2>Your Selected Groceries</h2>
    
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
    
    <h2>Total: $<?php echo number_format($total, 2); ?></h2>
    
    <form action="delivery.php" method="GET">
        <input type="submit" value="Continue to Delivery">
    </form>
    
    <p><a href="groceries.html">Go Back to Groceries</a></p>
    
    </body>
    </html>