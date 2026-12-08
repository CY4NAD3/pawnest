<?php
class Student {
    private string $name;
    private float $cgpa;

    public function __construct(string $name, float $cgpa) {
        $this->name = $name;
        $this->cgpa = $cgpa;
    }
    public function getName(): string {
        return $this->name;
    }
    public function getCgpa(): float {
        return $this->cgpa;
    }
    public function isHonors(): bool {
        return $this->cgpa >= 3.5;
    }
}

$s1 = new Student("Nadia", 3.8);
$s2 = new Student("Karim", 3.5);

echo $s1->getName() . ": " . ($s1->isHonors() ? "Yes" : "No") . "<br>";
echo $s2->getName() . ": " . ($s2->isHonors() ? "Yes" : "No");
?>
