<?php
class Category
{
    public $id;
    public $name;

    public function __construct($id, $name)
    {
        $this->id = $id;
        $this->name = $name;
    }
    public function displayInfo()
    {
        echo "<b>Category ID:</b> {$this->id}<br>";
        echo "<b>Name:</b> {$this->name}<br>";
    }
}
