<?php

namespace App\Services;

use App\Models\Document;
use Smalot\PdfParser\Parser;
use PhpOffice\PhpWord\IOFactory;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Throwable;

class DocumentProcessingService
{
    /**
     * Supported document file types.
     */
    private const SUPPORTED_TYPES = [
        'pdf',
        'docx',
        'txt',
    ];

    /**
     * Get supported document file types.
     */
    public function getSupportedTypes(): array
    {
        return self::SUPPORTED_TYPES;
    }

    /**
     * Check whether a file type is supported.
     */
    public function isSupported(string $fileType): bool
    {
        return in_array(
            strtolower(trim($fileType)),
            self::SUPPORTED_TYPES,
            true
        );
    }

    /**
     * Extract text from a PDF document.
     */
    public function extractPdf(string $filePath): string
    {
        if (!is_file($filePath)) {
            throw new RuntimeException(
                'PDF file does not exist.'
            );
        }

        if (!is_readable($filePath)) {
            throw new RuntimeException(
                'PDF file is not readable.'
            );
        }

        try {
            $parser = new Parser();

            $pdf = $parser->parseFile($filePath);

            return $pdf->getText();

        } catch (Throwable $e) {
            throw new RuntimeException(
                'Failed to extract text from PDF.',
                0,
                $e
            );
        }
    }

    /**
     * Extract text from a DOCX document.
     */
    public function extractDocx(string $filePath): string
    {
        if (!is_file($filePath)) {
            throw new RuntimeException(
                'DOCX file does not exist.'
            );
        }

        if (!is_readable($filePath)) {
            throw new RuntimeException(
                'DOCX file is not readable.'
            );
        }

        try {
            $phpWord = IOFactory::load(
                $filePath,
                'Word2007'
            );

            $paragraphs = [];

            foreach ($phpWord->getSections() as $section) {
                foreach ($section->getElements() as $element) {
                    $text = $this->extractWordElement($element);

                    if (trim($text) !== '') {
                        $paragraphs[] = $text;
                    }
                }
            }

            return implode(PHP_EOL, $paragraphs);

        } catch (Throwable $e) {
            throw new RuntimeException(
                'Failed to extract text from DOCX.',
                0,
                $e
            );
        }
    }

    /**
     * Extract text from Word document elements.
     */
    private function extractWordElement($element): string
    {
        // Handle tables
        if ($element instanceof \PhpOffice\PhpWord\Element\Table) {
            $rows = [];

            foreach ($element->getRows() as $row) {
                $cells = [];

                foreach ($row->getCells() as $cell) {
                    $cellTexts = [];

                    foreach ($cell->getElements() as $child) {
                        $cellTexts[] = $this->extractWordElement($child);
                    }

                    $cells[] = implode(' ', $cellTexts);
                }

                $rows[] = implode(' | ', $cells);
            }

            return implode(PHP_EOL, $rows);
        }

        // Handle line breaks
        if ($element instanceof \PhpOffice\PhpWord\Element\TextBreak) {
            return PHP_EOL;
        }

        // Handle TextRun and nested elements
        if (method_exists($element, 'getElements')) {
            $texts = [];

            foreach ($element->getElements() as $child) {
                $texts[] = $this->extractWordElement($child);
            }

            return implode('', $texts);
        }

        // Handle normal text
        if (method_exists($element, 'getText')) {
            $text = $element->getText();

            if (is_string($text)) {
                return $text;
            }

            if (is_object($text)) {
                return $this->extractWordElement($text);
            }
        }

        return '';
    }

        /**
     * Extract text from a TXT document.
     */
    public function extractTxt(string $filePath): string
    {
        // Check whether the file exists
        if (!is_file($filePath)) {
            throw new RuntimeException(
                'TXT file does not exist.'
            );
        }

        // Check whether the file is readable
        if (!is_readable($filePath)) {
            throw new RuntimeException(
                'TXT file is not readable.'
            );
        }

        try {
            // Read the TXT file
            $text = file_get_contents($filePath);

            // Check whether reading was successful
            if ($text === false) {
                throw new RuntimeException(
                    'Unable to read TXT file.'
                );
            }

            return $text;

        } catch (Throwable $e) {
            throw new RuntimeException(
                'Failed to extract text from TXT.',
                0,
                $e
            );
        }
    }

        /**
     * Clean and normalize extracted document text.
     */
    public function cleanText(string $text): string
    {
        // Convert UTF-16 text with BOM to UTF-8
        if (str_starts_with($text, "\xFF\xFE")) {
            $text = mb_convert_encoding(
                substr($text, 2),
                'UTF-8',
                'UTF-16LE'
            );
        } elseif (str_starts_with($text, "\xFE\xFF")) {
            $text = mb_convert_encoding(
                substr($text, 2),
                'UTF-8',
                'UTF-16BE'
            );
        }

        // Validate UTF-8 encoding
        if (!mb_check_encoding($text, 'UTF-8')) {
            throw new RuntimeException(
                'Unsupported text encoding. Please use UTF-8.'
            );
        }

        // Remove UTF-8 BOM
        $text = preg_replace('/^\xEF\xBB\xBF/', '', $text);

        // Normalize line breaks
        $text = str_replace(
            ["\r\n", "\r"],
            "\n",
            $text
        );

        // Remove unwanted control characters
        $text = preg_replace(
            '/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/',
            '',
            $text
        );

        // Replace multiple horizontal spaces
        $text = preg_replace('/\h+/u', ' ', $text);

        // Remove spaces around line breaks
        $text = preg_replace('/ *\n */', "\n", $text);

        // Reduce excessive blank lines
        $text = preg_replace('/\n{3,}/', "\n\n", $text);

        // Remove leading and trailing whitespace
        return trim($text);
    }

        /**
     * Extract and clean text from a supported document.
     */
    public function extractText(
        string $filePath,
        ?string $fileType = null
    ): string {
        // Detect file type if not provided
        $fileType = $fileType ?? pathinfo(
            $filePath,
            PATHINFO_EXTENSION
        );

        // Normalize file type
        $fileType = strtolower(trim($fileType));

        // Validate supported file type
        if (!$this->isSupported($fileType)) {
            throw new RuntimeException(
                'Unsupported document file type: ' . $fileType
            );
        }

        // Check whether the file exists
        if (!is_file($filePath)) {
            throw new RuntimeException(
                'Document file does not exist.'
            );
        }

        // Check whether the file is readable
        if (!is_readable($filePath)) {
            throw new RuntimeException(
                'Document file is not readable.'
            );
        }

        // Extract text based on file type
        $rawText = match ($fileType) {
            'pdf' => $this->extractPdf($filePath),
            'docx' => $this->extractDocx($filePath),
            'txt' => $this->extractTxt($filePath),
        };

        // Clean extracted text
        $cleanedText = $this->cleanText($rawText);

        // Reject empty extracted content
        if ($cleanedText === '') {
            throw new RuntimeException(
                'No readable text could be extracted from the document.'
            );
        }

        // Return cleaned document text
        return $cleanedText;
    }
}

