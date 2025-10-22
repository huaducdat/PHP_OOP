<?php
require_once 'category.php';
require_once 'product.php';

$cat1 = new Category(1, "Cell Phone");
$cat2 = new Category(2, "Laptop");

$prod1 = new Product(1, 1, "Iphone 15", "https://via.placeholder.com/80", 25000000);
$prod2 = new Product(2, 2, "MacBook Pro", "https://via.placeholder.com/80", 42000000);

echo "<h2>Sample Category</h2>";
$cat1->displayInfo();
$cat2->displayInfo();
echo "<h2>Sample Product</h2>";
$prod1->displayInfo();
$prod2->displayInfo();

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    if (isset($_POST['submit_category'])) {
        $id = $_POST['cat_id'];
        $name = $_POST['cat_name'];
        $newCat = new Category($id, $name);
        echo "<h2>Category saved.</h2>";
        $newCat->displayInfo();
    }
    if (isset($_POST['submit_product'])) {
        $id = $_POST['prod_id'];
        $cat_id = $_POST['prod_cat_id'];
        $title = $_POST['prod_title'];
        $thumbnail = $_POST['prod_thumb'];
        $price = $_POST['prod_price'];
        $newProd = new Product($id, $cat_id, $title, $thumbnail, $price);
        echo "<h2>Inputed Product</h2>";
        $newProd->displayInfo();
    }
}
?>
<!-- Input Category -->
<h2>Input Category info</h2>
<form action="" method="post">
    ID: <input type="number" name="cat_id" required><br><br>
    Category's name: <input type="text" name="cat_name" required><br><br>
    <button type="submit" name="submit_category">Create</button>
</form>
<!-- Input Product -->
<h2>Input Product info</h2>
<form action="" method="post">
    ID: <input type="number" name="prod_id" required><br><br>
    Category ID: <input type="number" name="prod_cat_id" required><br><br>
    Title: <input type="text" name="prod_title" required><br><br>
    Image(URL): <input type="text" name="prod_thumb" value="https://via.placeholder.com/80"><br><br>
    Price: <input type="number" name="prod_price" required><br><br>
    <button type="submit" name="submit_product">Create</button>
</form>