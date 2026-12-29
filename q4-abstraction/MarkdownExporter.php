<?php
// Name: Essar Jehu | ID: 22479983 | Q4: Abstraction
declare(strict_types=1);

require_once __DIR__ . '/ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    public function getFileExtension(): string
    {
        return 'md';
    }

    protected function formatHeader(array $columns): string
    {
        $heading = '# ' . $this->title;
        $headerRow = '| ' . implode(' | ', $columns) . ' |';

        $dashes = array_fill(0, count($columns), '---');
        $divider = '| ' . implode(' | ', $dashes) . ' |';

        return $heading . "\n" . $headerRow . "\n" . $divider;
    }

    protected function formatRow(array $row): string
    {
        return '| ' . implode(' | ', $row) . ' |';
    }
}
