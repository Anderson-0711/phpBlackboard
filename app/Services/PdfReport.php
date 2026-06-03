<?php

declare(strict_types=1);

namespace App\Services;

final class PdfReport
{
    /** @var array<int, string> */
    private array $objects = [];
    private string $content = '';
    private int $line = 760;

    public function title(string $text): void 
    {
        $this->write($text, 18, true);
        $this->line -= 10;
    }

    public function text(string $text): void
    {
        $this->write($text, 10, true);
    }

    public function spacer(): void
    {
        $this->line -= 12;
    }

    public function output(string $filename): never
    {
        $this->addObject('<< /Type /Catalog /Pages 2 0 R>>');
        $this->addObject('<< /Type /Pages /Kids [3 0 R]/Count 1>>');
        $this->addObject('<< /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] /Resources << /Font << /F1 4 0 R >> >> /Contents 5 0 R >>');
        $this->addObject('<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>');
        $stream = "BT\n" . $this->content . "ET";
        $this->addObject('<< /Length' . strlen($stream) . " >>\nstream\n" . $stream . "\nendstream");

        $pdf = "%PDF-1.4\n";
        $offsets = [0];
        foreach ($this->objects as $number => $object) {
            $offsets [$number] = strlen($pdf);
            $pdf .= $number . " 0 obj\n" . $object . "\nendobj\n";
        }

        $xref = strlen($pdf);
        $pdf .= "xref\n0 " . (count($this->objects) + 1) . "\n000000000 66535 f \n";
        for ($i = 1; $i <= count($this->objects); $i++) {
            $pdf.= sprintf("%010d 00000 n \n", $offsets[$i]);
        }
        $pdf .= "trailer\n<< /Size " . (count($this->objects) + 1) . " /Root 1 0 R >>\n";
        $pdf .= "startxref\n" . $xref . "\n%%EOF";

        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="' . $filename .'"');
        header('Content-Length: ' . strlen($pdf));
        echo $pdf;
        exit;
    }

    private function addObject(string $content): void
    {
        $this->objects[count($this->objects) + 1] = $content;
    }

    private function write(string $text, int $size, bool $bold = false ): void
    {
        $safe = str_replace (['\\', '(', ')'], ['\\\\', '\\(', '\\)'], iconv('UTF-8', 'ISO-8859-1//TRANSLIT', $text) ?: $text);
        $this->content .= sprintf("/F1 %d Tf 1 0 0 1 50 %d Tm (%s) Tj\n", $size, $this->line, $safe);
        $this->line -= 16;

    }
}