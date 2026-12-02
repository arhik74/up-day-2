<?php
// класс товара
class Product {
    public $name; // сюда записываем название
    public $price; // сюда записываем цену

    // при создании объекта  сохраняем название и цену в поля
    public function __construct($name, $price) {
        $this->name = $name;
        $this->price = $price;
    }

    // возвращает строку с названием и ценой этого товара
    public function getInfo() {
        return $this->name . " — " . $this->price . " руб.";
    }
}

// класс корзины
class Cart {
    private $items = []; // сюда добавляем товары
    public static $totalCarts = 0; // считаем сколько всего корзин создано

    // при создании новой корзины увеличиваем общий счетчик на единицу
    public function __construct() {
        self::$totalCarts++;
    }

    // добавляет товар в массив корзины тип Product запрещает передать что-то кроме объекта Product
    public function addProduct(Product $p) {
        $this->items[] = $p;
    }

    // проходит по всем товарам и складывает их цены в одну переменную
    public function getTotal() {
        $sum = 0;
        foreach ($this->items as $item) {
            $sum += $item->price;
        }
        return $sum;
    }

    // возвращает количество элементов в массиве товаров
    public function getCount() {
        return count($this->items);
    }

    // выводит список товаров считает сумму и применяет скидку если сумма больше 10к
    public function printReceipt() {
        echo "=== ЧЕК ===<br>";
        foreach ($this->items as $item) {
            echo $item->getInfo() . "<br>";
        }
        echo "Товаров: " . $this->getCount() . "<br>";

        $total = $this->getTotal();
        echo "Сумма: " . $total . " руб.<br>";

        // если сумма больше 10к считаем скидку и вычитаем из суммы
        if ($total > 10000) {
            $discount = $total * 0.05;
            echo "Скидка 5%: -" . $discount . " руб.<br>";
            echo "Итого: " . ($total - $discount) . " руб.<br>";
        }
        echo "===========<br>";
    }
}

// создаем объект корзины
$cart = new Cart();

// создаем четыре объекта товаров и сразу кладем их в корзину
$cart->addProduct(new Product("Ноутбук", 45000));
$cart->addProduct(new Product("Мышь", 1500));
$cart->addProduct(new Product("Клавиатура", 3000));
$cart->addProduct(new Product("Монитор", 15000));

// печатаем чек 
$cart->printReceipt();

// выводим общее количество созданных корзин обращаясь к статическому свойству через имя класса
echo "Всего корзин создано: " . Cart::$totalCarts . "<br>";
?>