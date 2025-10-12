<?php

declare(strict_types=1);

/**
 * FileWriter Class
 * Handles file operations for saving matrix data
 */
class FileWriter
{
    private string $outputDirectory;
    private string $defaultFilename = 'output.txt';

    /**
     * Constructor
     * @param string $outputDirectory Directory where files will be saved
     */
    public function __construct(string $outputDirectory = 'output')
    {
        $this->outputDirectory = rtrim($outputDirectory, '/\\');
        $this->ensureDirectoryExists();
    }

    /**
     * Ensure output directory exists and is writable
     * @throws RuntimeException
     */
    private function ensureDirectoryExists(): void
    {
        if (!file_exists($this->outputDirectory)) {
            if (!mkdir($this->outputDirectory, 0755, true)) {
                throw new RuntimeException(
                    "Failed to create output directory: {$this->outputDirectory}"
                );
            }
        }

        if (!is_dir($this->outputDirectory)) {
            throw new RuntimeException(
                "Output path exists but is not a directory: {$this->outputDirectory}"
            );
        }

        if (!is_writable($this->outputDirectory)) {
            throw new RuntimeException(
                "Output directory is not writable: {$this->outputDirectory}"
            );
        }
    }

    /**
     * Write content to file
     * @param string $content Content to write
     * @param string|null $filename Optional filename (uses default if not provided)
     * @return string Full path to the saved file
     * @throws RuntimeException
     */
    public function write(string $content, ?string $filename = null): string
    {
        $filename = $filename ?? $this->defaultFilename;
        $filepath = $this->outputDirectory . DIRECTORY_SEPARATOR . $filename;

        $result = file_put_contents($filepath, $content);

        if ($result === false) {
            throw new RuntimeException("Failed to write to file: {$filepath}");
        }

        return $filepath;
    }

    /**
     * Write matrix object to file
     * @param Matrix $matrix Matrix object
     * @param string|null $filename Optional filename
     * @return string Full path to the saved file
     */
    public function writeMatrix(Matrix $matrix, ?string $filename = null): string
    {
        $content = $matrix->toString();
        return $this->write($content, $filename);
    }

    /**
     * Read content from file
     * @param string $filename Filename to read
     * @return string File content
     * @throws RuntimeException
     */
    public function read(string $filename): string
    {
        $filepath = $this->outputDirectory . DIRECTORY_SEPARATOR . $filename;

        if (!file_exists($filepath)) {
            throw new RuntimeException("File not found: {$filepath}");
        }

        $content = file_get_contents($filepath);

        if ($content === false) {
            throw new RuntimeException("Failed to read file: {$filepath}");
        }

        return $content;
    }

    /**
     * Delete a file
     * @param string $filename Filename to delete
     * @return bool Success status
     */
    public function delete(string $filename): bool
    {
        $filepath = $this->outputDirectory . DIRECTORY_SEPARATOR . $filename;

        if (!file_exists($filepath)) {
            return false;
        }

        return unlink($filepath);
    }

    /**
     * List all files in output directory
     * @return array Array of filenames
     */
    public function listFiles(): array
    {
        $files = scandir($this->outputDirectory);
        
        if ($files === false) {
            return [];
        }

        // Remove . and .. entries
        return array_values(array_diff($files, ['.', '..']));
    }

    /**
     * Check if a file exists
     * @param string $filename
     * @return bool
     */
    public function fileExists(string $filename): bool
    {
        $filepath = $this->outputDirectory . DIRECTORY_SEPARATOR . $filename;
        return file_exists($filepath);
    }

    /**
     * Get full path for a filename
     * @param string $filename
     * @return string
     */
    public function getFilePath(string $filename): string
    {
        return $this->outputDirectory . DIRECTORY_SEPARATOR . $filename;
    }

    /**
     * Set default filename
     * @param string $filename
     */
    public function setDefaultFilename(string $filename): void
    {
        $this->defaultFilename = $filename;
    }

    /**
     * Get output directory path
     * @return string
     */
    public function getOutputDirectory(): string
    {
        return $this->outputDirectory;
    }
}
