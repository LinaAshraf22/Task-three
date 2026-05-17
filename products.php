<?php

// Task 3.2 => Read API with PHP
$url = "http://pstore.amairia.com/api/products";
$json = file_get_contents($url);
$products = json_decode($json, true);

?>

<!-- Task 3.3 => Display Products In Html -->
<h1>Our Products</h1>
<?php foreach($products as $product):?>
    <li>
        <ul><?php echo $product['name'];?></ul>
        <ul><?php echo $product['price'];?></ul>
    </li>
<?php endforeach;?>

<!-- Task 3.4 => Add product link  -->
<li>
    <a href="product.php?id=<?php echo $product['id'];?>">
        <?php echo $product['name'];?>
    </a>
    -<?php echo $product['id'];?> $
</li>

