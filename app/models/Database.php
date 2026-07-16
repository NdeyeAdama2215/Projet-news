<?php

class Database
{
    private $host = "localhost";
    private $dbname = "miabd_news";
    private $username = "miabd_user";
    private $password = "passer";

    public $connexion;

    public function connect()
    {
        $this->connexion = null;

        try {
            $this->connexion = new PDO(
                "mysql:host={$this->host};dbname={$this->dbname};charset=utf8",
                $this->username,
                $this->password
            );

            $this->connexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        } catch (PDOException $e) {

            die("Erreur : " . $e->getMessage());

        }

        return $this->connexion;
    }
}