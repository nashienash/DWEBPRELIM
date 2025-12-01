<?php
    $username = 'Leewel';

    $greeting = 'Greetings';

    $offer = ["LC Foundation", 2, 599, 349];

    $usual_price = ($offer[1] * $offer[2]);

    $offer_price = ($offer[1] * $offer[3]);

    $saving = $offer_price - $usual_price;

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
    <p><?php echo "To get our limited product at a friendly price, you must purchase" . " " . $offer[1] . " " . "of our LC Foundation to get our best selling product at" . " " . "₱" . $offer[3] . "!" ?></p>

    <div class=button>
        <?php echo  "Save up" . " " . "₱" . $saving;  ?>
    </div>

    <? include_once "includes/footer.php";?>
    </html> 

