<?php
class rectangle
{
    public $width;
    public $height;
    public function __construct($width = 1, $height = 1)
    {
        $this->width = $width;
        $this->height = $height;
    }
    public function getArea()
    {
        return $this->width * $this->height;
    }
    public function getPerimeter()
    {
        return 2 * ($this->width + $this->height);
    }
}


$rect1 = new Rectangle();
echo "Area: " . $rect1->getArea() . "\n";
echo "Perimeter: " . $rect1->getPerimeter() . "\n";


$rect2 = new Rectangle(4, 6);
echo "Area: " . $rect2->getArea() . "\n";
echo "Perimeter: " . $rect2->getPerimeter() . "\n";

?>