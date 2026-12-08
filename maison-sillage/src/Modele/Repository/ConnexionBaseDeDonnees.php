<?php
namespace App\MaisonSillage\Modele\Repository;

use PDO;

class ConnexionBaseDeDonnees
{
    private static ?ConnexionBaseDeDonnees $instance = null;
    private PDO $pdo;

    public static function getPdo(): PDO
    {
        return static::getInstance()->pdo;
    }

    private function __construct()
    {
        $configuration = parse_ini_file(__DIR__ . '/../../Configuration/ConfigurationBaseDeDonnees.ini');
        $this->pdo = new PDO(
            "mysql:host={$configuration['nomHote']};port={$configuration['port']};"
            . "dbname={$configuration['nomBaseDeDonnees']}",
            $configuration['login'],
            $configuration['motDePasse'],
            [PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"]
        );
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }

    private static function getInstance(): ConnexionBaseDeDonnees
    {
        if (is_null(static::$instance)) {
            static::$instance = new ConnexionBaseDeDonnees();
        }
        return static::$instance;
    }
}
