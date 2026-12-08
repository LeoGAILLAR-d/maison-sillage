<?php
namespace App\MaisonSillage\Lib;

class Psr4AutoloaderClass
{
    private array $prefixes = [];

    public function __construct(private bool $debug = false)
    {
    }

    public function register(): void
    {
        spl_autoload_register([$this, 'loadClass']);
    }

    public function addNamespace(string $prefix, string $baseDir, bool $prepend = false): void
    {
        $prefix = trim($prefix, '\\') . '\\';
        $baseDir = rtrim($baseDir, '/\\') . '/';
        $this->prefixes[$prefix] ??= [];
        if ($prepend) {
            array_unshift($this->prefixes[$prefix], $baseDir);
        } else {
            $this->prefixes[$prefix][] = $baseDir;
        }
    }

    public function loadClass(string $class): ?string
    {
        $prefix = $class;

        while (($pos = strrpos($prefix, '\\')) !== false) {
            $prefix = substr($class, 0, $pos + 1);
            $classeRelative = substr($class, $pos + 1);
            $fichier = $this->chargerFichier($prefix, $classeRelative);
            if ($fichier !== null) {
                return $fichier;
            }
            $prefix = rtrim($prefix, '\\');
        }
        return null;
    }

    private function chargerFichier(string $prefix, string $classeRelative): ?string
    {
        foreach ($this->prefixes[$prefix] ?? [] as $baseDir) {
            $fichier = $baseDir . str_replace('\\', '/', $classeRelative) . '.php';
            if ($this->debug) {
                echo "<p>Autoloader : essai de $fichier</p>";
            }
            if (is_file($fichier)) {
                require_once $fichier;
                return $fichier;
            }
        }
        return null;
    }
}
