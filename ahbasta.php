<?php
include 'db.php';

if(!isset($_GET['id'])) die ("No ID specified.");

$id = intval($_GET['id']);

$sql = "SELECT product_img FROM products WHERE product_id=$id";
$result = $conn->query($sql);

if($result->num_rows == 0) die ("No image found.");

$row = $result->fetch_assoc();

$finfo = finfo_open();
$type = finfo_buffer($finfo, $row['product_img'], FILEINFO_MIME_TYPE);
finfo_close($finfo);

header("Content-Type: $type");
echo $row['product_img'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <button onclick="openBuyNow(<?php echo $product['product_id']; ?>, 
    '<?php echo addslashes($product['product_name']); ?>',
    <?php echo $product['product_price']; ?>, 
    <?php echo $product['product_stocks']; ?> )">Click Me</button>


<script>
    function openBuyNow(id, name, price, stocks) {
        currentPrice = price;
        document.getElementById('product_id').value = id;
        document.getElementById('product_name').innerText = name;
        document.getElementById('product_price').innerText = price;
        document.getElementById('product_stocks').innerText = stocks;

        document.getElementById('product_image').src = "image.php?id=" + id;

        document.getElementById('quantity').value = 1;
        computeTotal();
    }
    function computeTotal {
        let quantity = document.getElementById('quantity').value;
        let totalPrice = currentPrice * quantity;

        document.getElementById('total_price').value = totalPrice;
        document.getElementById('quantity').addEventListener("input", computeTotal)
    }
</script>
</body>
</html>

