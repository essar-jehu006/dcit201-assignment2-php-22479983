<?php
// Name: Essar Jehu | ID: 22479983 | Q4: Abstraction
declare(strict_types=1);

require_once __DIR__ . '/Exportable.php';

function saveReport(Exportable $e, array $rows, string $basename): string
{
    $dir = __DIR__ . '/output';
    if (!is_dir($dir)) {
        mkdir($dir);
    }

    $path = $dir . '/' . $basename . '.' . $e->getFileExtension();
    $content = $e->export($rows) . "\n";
    file_put_contents($path, $content);

    return $path;
}
