<?php
declare(strict_types=1);

interface Exportable
{
    public function export(array $rows): string;
    public function getFileExtension(): string;
}

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on $date";
    }
}

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(protected string $title, protected string $date) {}

    abstract protected function formatHeader(array $columns): string;
    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return "Records: $count. " . $this->stamp($this->date);
    }

    final public function export(array $rows): string
    {
        $lines = [];
        if ($rows !== []) {
            $lines[] = $this->formatHeader(array_keys(reset($rows)));
            foreach ($rows as $row) {
                $lines[] = $this->formatRow($row);
            }
        }
        $lines[] = $this->formatFooter(count($rows));
        return implode("\n", $lines) . "\n";
    }
}

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return $this->formatRow($columns);
    }

    protected function formatRow(array $row): string
    {
        // Quote a value only if it contains a comma, quote or new line.
        $cells = array_map(function ($value): string {
            $value = (string) $value;
            return preg_match('/[",\r\n]/', $value)
                ? '"' . str_replace('"', '""', $value) . '"'
                : $value;
        }, $row);
        return implode(',', $cells);
    }

    public function getFileExtension(): string
    {
        return 'csv';
    }
}

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $divider = $this->formatRow(array_fill(0, count($columns), '---'));
        return "# {$this->title}\n\n" . $this->formatRow($columns) . "\n" . $divider;
    }

    protected function formatRow(array $row): string
    {
        $cells = array_map(fn ($value) => str_replace('|', '\|', (string) $value), $row);
        return '| ' . implode(' | ', $cells) . ' |';
    }

    // A blank line ends the table before the footer.
    protected function formatFooter(int $count): string
    {
        return "\n" . parent::formatFooter($count);
    }

    public function getFileExtension(): string
    {
        return 'md';
    }
}

function saveReport(Exportable $e, array $rows, string $basename): string
{
    $folder = __DIR__ . '/output';
    if (!is_dir($folder) && !mkdir($folder, 0777, true)) {
        throw new RuntimeException('Could not create the output folder.');
    }
    $path = "$folder/$basename." . $e->getFileExtension();
    if (file_put_contents($path, $e->export($rows)) === false) {
        throw new RuntimeException("Could not save $path");
    }
    return $path;
}
