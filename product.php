<?php 
    $username = 'Leewel';

    $greeting = 'Greetings';

    $product = "LC Foundation"; 

    $cost = "599";

    

?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Lee Cosmetics</title>
        <link rel="stylesheet" href="css/styles.css"/>
    </head>


    <h1>Lee Cosmetics</h1>
    
    <nav class="main-nav">
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="index.php">About</a></li>
            <li><a href="product.php">Product</a></li>
            <li><a href="index.php">Contact</a></li>
        </ul>
    </nav>

    <h2><?php echo $greeting . ',' . " " . $username ?></h2>

    <div class='page-container'>";
        <h2 class='page-title'>Our Best-Selling Products</h2>
        <table class='products-table'>";
            <tr>
                <th>Product</th>
                <th>Price</th>
            </tr>;
            


        </table>;
    </div>;





    </html> 

