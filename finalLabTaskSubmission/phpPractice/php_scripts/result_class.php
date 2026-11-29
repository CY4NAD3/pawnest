<?php
class Student {
    private string $name;
    private array $marks;

    public function __construct(string $name, array $marks) {
        $this->name = $name;
        $this->marks = $marks;
    }
    public function getAverage(): float {
        return array_sum($this->marks) / count($this->marks);
    }
}

$s = new Student("Nadia Rahman", [78, 85, 69, 74, 81]);
echo "Average: " . $s->getAverage();
?>
