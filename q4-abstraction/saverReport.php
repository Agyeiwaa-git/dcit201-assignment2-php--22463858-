//LUKEISHIA OSEI AGYEIWAA,22463858,Q4

<?php
declare(strict_types=1);
 
require_once __DIR__ . '/Exportable.php';
 
function saveReport(Exportable $e, array $rows, string $basename): string
{
    $folder = __DIR__ . '/output';
 
    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }
 
    $path = "$folder/$basename." . $e->getFileExtension();
    file_put_contents($path, $e->export($rows));
 
    return $path;
}
 
