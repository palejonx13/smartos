<?php
class ComposerAutoloaderInit
{
    private static $loader;

    public static function getLoader(): \Composer\Autoload\ClassLoader
    {
        if (null !== self::$loader) {
            return self::$loader;
        }
        self::$loader = $loader = new \Composer\Autoload\ClassLoader();

        $map = require __DIR__ . '/autoload_psr4.php';
        foreach ($map as $namespace => $paths) {
            $loader->setPsr4($namespace, $paths);
        }

        $classMap = require __DIR__ . '/autoload_classmap.php';
        if ($classMap) {
            $loader->addClassMap($classMap);
        }

        $loader->register(true);
        return $loader;
    }
}
