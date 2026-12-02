<?php

// трейт для форматирования
trait Formatter {

    public $uppercase = false;

    function format($text) {
        $date = date("d.m.Y H:i");
        $result = "[$date] $text";

        if ($this->uppercase) {
            $result = mb_strtoupper($result);
        }

        return $result;
    }
}

// интерфейс уведомлений
interface Notifiable {
    function send($message);
    function getChannel();
}

// абстрактный класс
abstract class Notification implements Notifiable {

    protected $recipient;

    function __construct($recipient) {
        $this->recipient = $recipient;
    }

    function log($message) {
        echo $this->format($message) . " | канал: " . $this->getChannel() . " | получатель: $this->recipient\n";
    }

    abstract function send($message);
}

// email уведомление
class EmailNotification extends Notification {

    function send($message) {
        echo "Письмо отправлено на $this->recipient: $message\n";
        $this->log($message);
    }

    function getChannel() {
        return "Email";
    }
}

// sms уведомление
class SmsNotification extends Notification {

    function send($message) {
        echo "SMS на номер $this->recipient: $message\n";
        $this->log($message);
    }

    function getChannel() {
        return "SMS";
    }
}

// push уведомление
class PushNotification extends Notification {

    function send($message) {
        echo "Push для $this->recipient: $message\n";
        $this->log($message);
    }

    function getChannel() {
        return "Push";
    }
}

// функция рассылки
function notifyAll(array $channels, $message) {
    foreach ($channels as $ch) {
        $ch->send($message);
    }
}

// демонстрация
$email = new EmailNotification("dima@mail.ru");
  $sms = new SmsNotification("+79001234567");
$push = new PushNotification("Dmitry");

notifyAll([$email, $sms, $push], "Завтра переносится пара по информатике");

?>