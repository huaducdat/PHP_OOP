<?php
class Product
{
    public $id;
    public $cat_id;
    public $title;
    public $thumbnail;
    public $price;

    public function __construct($id, $cat_id, $title, $thumbnail, $price)
    {
        $this->id = $id;
        $this->cat_id = $cat_id;
        $this->title = $title;
        $this->thumbnail = $thumbnail;
        $this->price = $price;
    }
    public function displayInfo()
    {
        echo "<b>Product ID:</b> {$this->id}<br>";
        echo "<b>Category:</b> {$this->cat_id}<br>";
        echo "<b>Title:</b> {$this->title}<br>";
        echo "<b>Thumbnail:</b> <img src='{$this->thumbnail}' width='80'><br>";
        echo "<b>Price:</b>" . number_format($this->price) . "VND<br><br>";
    }
}
