<?php
class Student {
    private string $name;
    private float $cgpa;

    function __construct(string $name, float $cgpa) {
        $this->name = $name;
        $this->cgpa = $cgpa;
    }
    function getName(): string {
        return $this->name;
    }
    function getCgpa(): float {
        return $this->cgpa;
    }
    function isHonors(): bool {
        return $this->cgpa >= 3.5;
    }
}

$s1 = new Student("Nadia", 3.8);
$s2 = new Student("Karim", 3.5);

echo $s1->getName() . ": " . $s1->getCgpa() . "<br>";
echo $s2->getName() . ": " . $s2->getCgpa() . "<br>";

// Part C
echo $s1->getName() . " honors: " . ($s1->isHonors() ? "Yes" : "No") . "<br>";
echo $s2->getName() . " honors: " . ($s2->isHonors() ? "Yes" : "No") . "<br>";
?>
