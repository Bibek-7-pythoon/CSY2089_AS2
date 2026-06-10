<?php
/**
 * Project autoloader.
 * This follows the same namespace idea as the lecture namespace/a.php and namespace/b.php files:
 * the namespace name is converted into a folder path.
 * Example: JoJobs\Controllers\JobController loads JoJobs/Controllers/JobController.php
 */
spl_autoload_register(function (string $className): void {
    $classFile = __DIR__ . '/' . str_replace('\\', '/', $className) . '.php';

    if (file_exists($classFile)) {
        require_once $classFile;
    }
});
