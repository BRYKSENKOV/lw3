<?php

abstract class Animal {
    protected string $name;
    protected int $age;
    protected string $species;

    public function __construct(string $name, int $age, string $species) {
        $this->name = $name;
        $this->age = $age;
        $this->species = $species;
    }

    abstract public function makeSound();

    public function getName(): string {
        return $this->name;
    }

    public function getAge(): int {
        return $this->age;
    }

    public function getSpecies(): string {
        return $this->species;
    }
}

class Dog extends Animal {
    private string $breed;

    public function __construct(string $name, int $age, string $species, string $breed) {
        parent::__construct($name, $age, $species);
        $this->breed = $breed;
    }

    public function makeSound() {
        echo "Гав\n";
    }
}

class Cat extends Animal {
    private string $color;

    public function __construct(string $name, int $age, string $species, string $color) {
        parent::__construct($name, $age, $species);
        $this->color = $color;
    }

    public function makeSound() {
        echo "Мяу\n";
    }
}

class Zoo {
    private array $animals = [];

    public function addAnimal(Animal $animal) {
        $this->animals[] = $animal;
    }

    public function listAnimals() {
        foreach ($this->animals as $animal) {
            echo "Имя: " . $animal->getName() . ", Вид: " . $animal->getSpecies() . ", Возраст: " . $animal->getAge() . "\n";
        }
    }

    public function animalSounds() {
        foreach ($this->animals as $animal) {
            $animal->makeSound();
        }
    }
}

$dog1 = new Dog("Шарик", 5, "Собака", "Овчарка");
$dog2 = new Dog("Бобик", 3, "Собака", "Лабрадор");
$cat1 = new Cat("Мурка", 2, "Кошка", "Серый");
$cat2 = new Cat("Барсик", 4, "Кошка", "Черный");

$zoo = new Zoo();

$zoo->addAnimal($dog1);
$zoo->addAnimal($dog2);
$zoo->addAnimal($cat1);
$zoo->addAnimal($cat2);

echo "Информация о животных в зоопарке:\n";
$zoo->listAnimals();

echo "\nЗвуки животных:\n";
$zoo->animalSounds();
?>