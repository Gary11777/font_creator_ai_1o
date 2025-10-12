<?php

declare(strict_types=1);

/**
 * Matrix Class
 * Handles 8x8 matrix data validation and manipulation
 */
class Matrix
{
    private array $data;
    private int $rows = 8;
    private int $cols = 8;

    /**
     * Constructor
     * @param array $data The 8x8 matrix data
     */
    public function __construct(array $data = [])
    {
        if (empty($data)) {
            $this->data = $this->createEmptyMatrix();
        } else {
            $this->setData($data);
        }
    }

    /**
     * Create an empty 8x8 matrix filled with zeros
     * @return array
     */
    private function createEmptyMatrix(): array
    {
        return array_fill(0, $this->rows, array_fill(0, $this->cols, 0));
    }

    /**
     * Set matrix data with validation
     * @param array $data
     * @throws InvalidArgumentException
     */
    public function setData(array $data): void
    {
        if (!$this->validate($data)) {
            throw new InvalidArgumentException(
                'Invalid matrix data. Must be 8x8 array with 0 or 1 values.'
            );
        }
        $this->data = $data;
    }

    /**
     * Validate matrix data
     * @param array $data
     * @return bool
     */
    public function validate(array $data): bool
    {
        // Check if array has 8 rows
        if (count($data) !== $this->rows) {
            return false;
        }

        // Check each row
        foreach ($data as $row) {
            // Check if row is an array with 8 columns
            if (!is_array($row) || count($row) !== $this->cols) {
                return false;
            }

            // Check if all values are 0 or 1
            foreach ($row as $value) {
                if ($value !== 0 && $value !== 1) {
                    return false;
                }
            }
        }

        return true;
    }

    /**
     * Get matrix data
     * @return array
     */
    public function getData(): array
    {
        return $this->data;
    }

    /**
     * Convert matrix to string format (for file output)
     * @return string
     */
    public function toString(): string
    {
        $output = '';
        foreach ($this->data as $row) {
            $output .= implode('', $row) . "\n";
        }
        return $output;
    }

    /**
     * Convert matrix to array of strings (one per row)
     * @return array
     */
    public function toStringArray(): array
    {
        $output = [];
        foreach ($this->data as $row) {
            $output[] = implode('', $row);
        }
        return $output;
    }

    /**
     * Get a specific cell value
     * @param int $row
     * @param int $col
     * @return int
     */
    public function getCell(int $row, int $col): int
    {
        if ($row < 0 || $row >= $this->rows || $col < 0 || $col >= $this->cols) {
            throw new OutOfBoundsException('Cell coordinates out of bounds.');
        }
        return $this->data[$row][$col];
    }

    /**
     * Set a specific cell value
     * @param int $row
     * @param int $col
     * @param int $value (0 or 1)
     */
    public function setCell(int $row, int $col, int $value): void
    {
        if ($row < 0 || $row >= $this->rows || $col < 0 || $col >= $this->cols) {
            throw new OutOfBoundsException('Cell coordinates out of bounds.');
        }
        if ($value !== 0 && $value !== 1) {
            throw new InvalidArgumentException('Cell value must be 0 or 1.');
        }
        $this->data[$row][$col] = $value;
    }

    /**
     * Clear the matrix (set all to 0)
     */
    public function clear(): void
    {
        $this->data = $this->createEmptyMatrix();
    }

    /**
     * Get matrix dimensions
     * @return array ['rows' => 8, 'cols' => 8]
     */
    public function getDimensions(): array
    {
        return [
            'rows' => $this->rows,
            'cols' => $this->cols
        ];
    }
}
