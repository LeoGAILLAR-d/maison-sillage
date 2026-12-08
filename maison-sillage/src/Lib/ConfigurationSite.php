<?php
namespace App\MaisonSillage\Lib;

class ConfigurationSite
{
    private static ?array $configuration = null;

    private static function lire(string $cle): string
    {
        if (is_null(self::$configuration)) {
            self::$configuration = parse_ini_file(__DIR__ . '/../Configuration/ConfigurationSite.ini');
        }
        return self::$configuration[$cle];
    }

    public static function getPoivre(): string
    {
        return self::lire("poivre");
    }

    public static function getURLAbsolue(): string
    {
        return self::lire("url_absolue");
    }

    public static function getDureeExpiration(): int
    {
        return (int)self::lire("duree_expiration");
    }

    public static function estEnModeDebug(): bool
    {
        return self::lire("debug") === "1";
    }
}
