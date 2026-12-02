<?php

class GameCharacter {

    const MAX_HP = 100;
  const MIN_DAMAGE = 5;
    const MAX_DAMAGE = 25;

    private $name;
    private $hp;
  private $level;
    private $log = [];

    function __construct($name) {
      $this->name = $name;
        $this->hp = self::MAX_HP;
    $this->level = 1;
        $this->log[] = "Персонаж $name создан";
    }

    function takeDamage($dmg) {
        $this->hp -= $dmg;
      if ($this->hp < 0) {
            $this->hp = 0;
        }
        $this->log[] = "$this->name получил урон $dmg, HP: $this->hp";
    }

  function heal($amount) {
        $this->hp += $amount;
    $this->log[] = "$this->name вылечился на $amount, HP: $this->hp";
    }

    function levelUp() {
      $this->level++;
        $this->log[] = "$this->name повысил уровень до $this->level";
    }

    function __toString() {
        return "Герой $this->name: HP $this->hp/" . self::MAX_HP . ", уровень $this->level";
    }

  function __call($name, $args) {
        if (str_starts_with($name, "attackWith")) {
      $weapon = substr($name, 10);
            $enemy = $args[0];
            $damage = rand(self::MIN_DAMAGE, self::MAX_DAMAGE);
      $this->log[] = "Атака оружием $weapon: урон $damage по $enemy";
            echo "Атака оружием $weapon: урон $damage по $enemy\n";
        } else {
            echo "Такой способности нет\n";
        }
    }

    function printLog() {
      echo "<ol>\n";
        foreach ($this->log as $entry) {
            echo "<li>$entry</li>\n";
        }
    echo "</ol>\n";
    }
}

$hero = new GameCharacter("s1mple ");

  $hero->attackWithSword("spirit");
$hero->attackWithBow("falcons");
  $hero->attackWithAxe("vitality");

$hero->takeDamage(30);

  $hero->heal(50);

$hero->levelUp();

  echo $hero . "\n";

$hero->printLog();

?>