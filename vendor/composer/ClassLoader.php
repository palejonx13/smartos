<?php
namespace Composer\Autoload;

class ClassLoader
{
    private array $prefixesPsr4   = [];
    private array $classMap       = [];
    private bool  $registered     = false;

    public function setPsr4(string $prefix, array $paths): void
    {
        $this->prefixesPsr4[$prefix] = $paths;
    }

    public function addClassMap(array $map): void
    {
        $this->classMap = array_merge($this->classMap, $map);
    }

    public function register(bool $prepend = false): void
    {
        if ($this->registered) return;
        spl_autoload_register([$this, 'loadClass'], true, $prepend);
        $this->registered = true;
    }

    public function loadClass(string $class): bool
    {
        if (isset($this->classMap[$class])) {
            require $this->classMap[$class];
            return true;
        }
        return $this->findFileWithExtension($class);
    }

    private function findFileWithExtension(string $class): bool
    {
        foreach ($this->prefixesPsr4 as $prefix => $dirs) {
            $len = strlen($prefix);
            if (strncmp($prefix, $class, $len) !== 0) continue;
            $relative = str_replace('\\', DIRECTORY_SEPARATOR, substr($class, $len));
            foreach ($dirs as $dir) {
                $file = $dir . DIRECTORY_SEPARATOR . $relative . '.php';
                if (file_exists($file)) {
                    require $file;
                    return true;
                }
            }
        }
        return false;
    }
}
