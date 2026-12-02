<?php
class Book {
    public $title;   
    public $author;  
    private $year;   
    private $pages;  

    public function __construct($title, $author, $year, $pages) {
        $this->title = $title;
        $this->author = $author;
        $this->setYear($year);  
        $this->pages = $pages;
    }

    // проверяем год 
    private function validateYear($y) {
        $current = (int)date("Y");
        if ($y < 1450 || $y > $current) {
            return 0;
        }
        return $y;
    }
    public function getYear() {
        return $this->year;
    }

    public function setYear($y) {
        $this->year = $this->validateYear($y);
    }

    // инфа о книге 
    public function getInfo() {
        return '"' . $this->title . '", ' . $this->author . ', ' . $this->year . ' г., ' . $this->pages . ' стр.';
    }

    // если стр больше 500 то true
    public function isThick() {
        return $this->pages > 500;
    }
}

$book1 = new Book("Война и мир", "Л. Н. Толстой", 1869, 1225);
$book2 = new Book("Мастер и Маргарита", "М. Булгаков", 1967, 480);
$book3 = new Book("Старинная книга", "Неизвестный", 1200, 300); 

// если книга толстая то выводим это
echo $book1->getInfo();
if ($book1->isThick()) echo " — объёмное издание";
echo "<br>";

echo $book2->getInfo();
if ($book2->isThick()) echo " — объёмное издание";
echo "<br>";

echo $book3->getInfo();
if ($book3->isThick()) echo " — объёмное издание";
echo "<br>";
?>