<?php
class QuadraticEquation
{
    private $a;
    private $b;
    private $c;

    public function __construct($a, $b, $c)
    {
        $this->a = $a;
        $this->b = $b;
        $this->c = $c;
    }

    public function getA()
    {
        return $this->a;
    }

    public function getB()
    {
        return $this->b;
    }

    public function getC()
    {
        return $this->c;
    }

    public function getDiscriminant()
    {
        return ($this->b ** 2) - (4 * $this->a * $this->c);
    }

    public function getRoot1()
    {
        $discriminant = $this->getDiscriminant();
        if ($discriminant < 0) {
            return null;
        }
        return (-$this->b + sqrt($discriminant)) / (2 * $this->a);
    }

    public function getRoot2()
    {
        $discriminant = $this->getDiscriminant();
        if ($discriminant < 0) {
            return null;
        }
        return (-$this->b - sqrt($discriminant)) / (2 * $this->a);
    }

}


$solve = new QuadraticEquation(1, -3, 2);
echo "Discriminant: " . $solve->getDiscriminant() . "\n";
echo "Root 1: " . $solve->getRoot1() . "\n";
echo "Root 2: " . $solve->getRoot2() . "\n";

?>