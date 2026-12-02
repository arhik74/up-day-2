<?php

// абстрактный класс Animal
abstract class Animal {

    protected $name;

    function __construct($name) {
      $this->name = $name;
    }

    // абстрактный метод — каждый потомок делает свой звук
    abstract function makeSound();

    // обычное представление
    function introduce() {
        echo "Меня зовут $this->name, и я говорю: " . $this->makeSound() . "\n";
    }
}

// интерфейс для домашних животных
interface Pet {
    function play();
}

// собака
class Dog extends Animal implements Pet {

    function makeSound() {
        return "Гав!";
    }

    function play() {
        echo "$this->name играет с мячом\n";
    }
}

// кот
  class Cat extends Animal implements Pet {

    function makeSound() {
        return "Мяу!";
    }

    function play() {
        echo "$this->name играет с клубком\n";
    }
}

// корова — НЕ реализует Pet
class Cow extends Animal {

    function makeSound() {
        return "Му-у!";
    }
}

// создаём массив животных
$animals = [
    new Dog("Шарик"),
    new Cat("Мурка"),
  new Cow("Бурёнка")
];

// выводим всех
foreach ($animals as $animal) {
    $animal->introduce();
}

echo "\n";

// играем только с домашними
foreach ($animals as $animal) {
    $animal->play();
}

?>