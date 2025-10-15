<?php

declare(strict_types=1);

/**
 * API Endpoint for Font Creator
 * Handles AJAX requests for matrix operations
 */

// Set response headers
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Load required classes
require_once('class/Matrix.class.php');
require_once('class/FileWriter.class.php');

/**
 * Send JSON response
 * @param bool $success
 * @param string $message
 * @param array $data
 */
function sendResponse(bool $success, string $message, array $data = []): void
{
    echo json_encode([
        'success' => $success,
        'message' => $message,
        'data' => $data
    ]);
    exit;
}

/**
 * Handle errors
 * @param string $message
 */
function handleError(string $message): void
{
    http_response_code(400);
    sendResponse(false, $message);
}

// Only accept POST requests for matrix operations
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    handleError('Only POST requests are accepted');
}

// Get JSON input
$jsonInput = file_get_contents('php://input');
$requestData = json_decode($jsonInput, true);

if (json_last_error() !== JSON_ERROR_NONE) {
    handleError('Invalid JSON data');
}

// Check if action is specified
if (!isset($requestData['action'])) {
    handleError('No action specified');
}

$action = $requestData['action'];

try {
    switch ($action) {
        case 'save_matrix':
            // Validate matrix data
            if (!isset($requestData['matrix'])) {
                handleError('No matrix data provided');
            }

            $matrixData = $requestData['matrix'];
            
            // Get dimensions (default to 8x8 for backward compatibility)
            $rows = isset($requestData['rows']) ? (int)$requestData['rows'] : 8;
            $cols = isset($requestData['cols']) ? (int)$requestData['cols'] : 8;

            // Create Matrix object with dimensions
            $matrix = new Matrix($matrixData, $rows, $cols);

            // Create FileWriter object
            $fileWriter = new FileWriter('output');

            // Save to file
            $filename = $requestData['filename'] ?? 'output.txt';
            $filepath = $fileWriter->writeMatrix($matrix, $filename);

            sendResponse(
                true,
                'Matrix saved successfully',
                [
                    'filepath' => $filepath,
                    'filename' => $filename,
                    'content' => $matrix->toString()
                ]
            );
            break;

        case 'load_matrix':
            // Load matrix from file
            $filename = $requestData['filename'] ?? 'output.txt';
            $fileWriter = new FileWriter('output');

            if (!$fileWriter->fileExists($filename)) {
                handleError('File not found');
            }

            $content = $fileWriter->read($filename);
            
            // Parse content back to matrix format
            $lines = explode("\n", trim($content));
            $matrixData = [];
            foreach ($lines as $line) {
                if (!empty($line)) {
                    $matrixData[] = array_map('intval', str_split($line));
                }
            }

            sendResponse(
                true,
                'Matrix loaded successfully',
                [
                    'matrix' => $matrixData,
                    'filename' => $filename
                ]
            );
            break;

        case 'list_files':
            // List all saved matrix files
            $fileWriter = new FileWriter('output');
            $files = $fileWriter->listFiles();

            sendResponse(
                true,
                'Files retrieved successfully',
                [
                    'files' => $files,
                    'count' => count($files)
                ]
            );
            break;

        case 'delete_file':
            // Delete a matrix file
            if (!isset($requestData['filename'])) {
                handleError('No filename provided');
            }

            $filename = $requestData['filename'];
            $fileWriter = new FileWriter('output');

            if (!$fileWriter->fileExists($filename)) {
                handleError('File not found');
            }

            $deleted = $fileWriter->delete($filename);

            sendResponse(
                true,
                $deleted ? 'File deleted successfully' : 'Failed to delete file',
                ['deleted' => $deleted]
            );
            break;

        default:
            handleError('Unknown action: ' . $action);
    }
} catch (InvalidArgumentException $e) {
    handleError('Invalid data: ' . $e->getMessage());
} catch (RuntimeException $e) {
    handleError('File operation error: ' . $e->getMessage());
} catch (Exception $e) {
    handleError('Server error: ' . $e->getMessage());
}
