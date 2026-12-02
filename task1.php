<?php

class Fraction {

    private $numerator;
  private $denominator;

    const DEFAULT_DENOMINATOR = 1;

    function __construct($numerator, $denominator) {
      $this->numerator = $numerator;

        if ($denominator == 0) {
            echo "Знаменатель не может быть 0, ставим 1\n";
        $this->denominator = self::DEFAULT_DENOMINATOR;
        } else {
      $this->denominator = $denominator;
        }
    }

    function __toString() {
    return $this->numerator . "/" . $this->denominator;
    }

    function toDecimal() {
        return $this->numerator / $this->denominator;
    }

  function __get($name) {
        switch ($name) {
            case "decimal":
        return $this->toDecimal();
            case "numerator":
                return $this->numerator;
      case "denominator":
                return $this->denominator;
            default:
                return "нет такого свойства";
        }
    }
}

$f1 = new Fraction(3, 4);
  $f2 = new Fraction(10, 0);

echo $f1 . "\n";
echo $f2 . "\n";

  echo $f1->decimal . "\n";
echo $f2->decimal . "\n";

?>