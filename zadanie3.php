<?php

// Базовый абстрактный класс Animal
abstract class Animal
{
    protected string $name;
    protected int $age;
    protected string $species;

    public function __construct(string $name, int $age, string $species)
    {
        $this->name = $name;
        $this->age = $age;
        $this->species = $species;
    }

    // Абстрактный метод: должен быть реализован в дочерних классах
    abstract public function makeSound(): void;

    // Геттеры для отображения информации
    public function getName(): string
    {
        return $this->name;
    }

    public function getAge(): int
    {
        return $this->age;
    }

    public function getSpecies(): string
    {
        return $this->species;
    }
}

// Класс Dog — наследник Animal
class Dog extends Animal
{
    private string $breed;

    public function __construct(string $name, int $age, string $breed)
    {
        parent::__construct($name, $age, 'Собака');
        $this->breed = $breed;
    }

    public function makeSound(): void
    {
        echo "Гав-гав!\n";
    }
}

// Класс Cat — наследник Animal
class Cat extends Animal
{
    private string $color;

    public function __construct(string $name, int $age, string $color)
    {
        parent::__construct($name, $age, 'Кошка');
        $this->color = $color;
    }

    public function makeSound(): void
    {
        echo "Мяу!\n";
    }
}

// Класс Zoo
class Zoo
{
    private array $animals = [];

    public function addAnimal(Animal $animal): void
    {
        $this->animals[] = $animal;
    }

    public function listAnimals(): void
    {
        if (empty($this->animals)) {
            echo "В зоопарке пока нет животных.\n";
            return;
        }

        foreach ($this->animals as $animal) {
            echo "Имя: {$animal->getName()}, Вид: {$animal->getSpecies()}, Возраст: {$animal->getAge()}\n";
        }
    }

    public function animalSounds(): void
    {
        foreach ($this->animals as $animal) {
            $animal->makeSound();
        }
    }
}

// Пример использования
$dog1 = new Dog("Барбос", 3, "Овчарка");
$cat1 = new Cat("Мурка", 2, "Рыжий");
$dog2 = new Dog("Рекс", 5, "Бульдог");

$zoo = new Zoo();
$zoo->addAnimal($dog1);
$zoo->addAnimal($cat1);
$zoo->addAnimal($dog2);

echo "=== Информация о животных в зоопарке ===\n";
$zoo->listAnimals();

echo "\n=== Звуки животных ===\n";
$zoo->animalSounds();