<?php

namespace Fr3on\Prism;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\File;
use ReflectionClass;

class ModelDiscovery
{
    /**
     * Discover all model classes across configured paths.
     *
     * @return array<int, class-string>
     */
    public function discover(): array
    {
        $paths = config('prism.model_paths', [app_path('Models')]);
        $ignore = config('prism.ignore', []);

        $models = [];

        foreach ($paths as $path) {
            if (! is_dir($path)) {
                continue;
            }

            foreach (File::allFiles($path) as $file) {
                $class = $this->extractClassFromFile($file->getPathname());

                if (! $class) {
                    continue;
                }

                if (in_array($class, $ignore)) {
                    continue;
                }

                if ($this->isModel($class)) {
                    $models[] = $class;
                }
            }
        }

        return $models;
    }

    /**
     * Determine if the given class is a valid Eloquent model.
     *
     * @param string $class
     * @return bool
     */
    protected function isModel(string $class): bool
    {
        if (! class_exists($class)) {
            return false;
        }

        $reflection = new ReflectionClass($class);

        return $reflection->isSubclassOf(Model::class) && ! $reflection->isAbstract();
    }

    /**
     * Extract the fully qualified class name from a given file using simple parsing.
     *
     * @param string $path
     * @return string|null
     */
    protected function extractClassFromFile(string $path): ?string
    {
        $contents = file_get_contents($path);
        
        $namespace = null;
        if (preg_match('/namespace\s+([^;]+);/', $contents, $matches)) {
            $namespace = trim($matches[1]);
        }

        $class = null;
        if (preg_match('/class\s+([a-zA-Z0-9_]+)/', $contents, $matches)) {
            $class = trim($matches[1]);
        }

        if ($namespace && $class) {
            return $namespace . '\\' . $class;
        }

        return null;
    }
}
