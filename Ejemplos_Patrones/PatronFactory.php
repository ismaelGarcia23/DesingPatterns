<?php

#interface que va contener las clases que van

interface INotificacion{
    public function send($message);
}

#clases concretas Productos
class EmailNotificacion implements INotificacion{
    public function send($message){
        echo "Notificacion por email: " .$message;
    }
}


class SMSNotificacion implements INotificacion{
    public function send($message){
        echo "Notificacion por SMS: " .$message;
    }   
}

class PushNotificacion implements INotificacion{
    public function send($message){
        echo "Morificacion por push: " .$message;
    }
}

#creando nuestra fabrica
class NotificacionFactory{
    // Metodo estatico

    public static function crearNotificacion( $type){
        return match($type){
            'email' => new EmailNotificacion(),
            'sms' => new SMSNotificacion(),
            'push' => new PushNotificacion()

        };

    }
}

$email = NotificacionFactory::crearNotificacion('email');
print_r($email);
