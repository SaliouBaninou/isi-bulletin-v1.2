<?php
namespace App;

use PDO;

class Connection{

    public static function getPDO(): PDO
    {
        return new PDO(
            'mysql:host=localhost;dbname=isi_bulletin',
            'root',
            '',
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
            ]
        );
    }


    public static function sessionStarted()
    {   
        if(session_status() !== PHP_SESSION_ACTIVE){
            return session_start();
        }
        
    }
}