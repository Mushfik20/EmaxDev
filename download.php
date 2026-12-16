<?php
/**
 * EMAX DEV - Secure File Download Handler
 * Validates against allowlist, prevents directory traversal, serves files from /All files/
 */

require_once __DIR__ . '/config.php';

header('Content-Type: application/json');

// Only allow GET
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

// Get file key from query
$key = isset($_GET['file']) ? basename($_GET['file']) : '';

if (empty($key)) {
    http_response_code(400);
    echo json_encode(['error' => 'Missing file parameter']);
    exit;
}

// Validate against allowlist
if (!isset($DOWNLOAD_ALLOWLIST[$key])) {
    http_response_code(404);
    echo json_encode(['error' => 'File not found or not authorized']);
    exit;
}

$fileInfo = $DOWNLOAD_ALLOWLIST[$key];
$sourcePath = $fileInfo['path'];
$displayName = $fileInfo['name'];

// Security: Ensure path is within authorized directory
$authorizedRoot = realpath(__DIR__ . '/All files');
$resolvedPath = realpath($sourcePath);

if ($resolvedPath === false || strpos($resolvedPath, $authorizedRoot) !== 0) {
    http_response_code(403);
    echo json_encode(['error' => 'Access denied']);
    exit;
}

// Verify file exists
if (!is_file($resolvedPath)) {
    http_response_code(404);
    echo json_encode(['error' => 'File not found on server']);
    exit;
}

// Determine MIME type
$mimeTypes = [
    'rar' => 'application/x-rar-compressed',
    'exe' => 'application/x-msdownload',
    'reg' => 'text/plain',
];
$ext = strtolower(pathinfo($resolvedPath, PATHINFO_EXTENSION));
$mimeType = $mimeTypes[$ext] ?? 'application/octet-stream';

// Send headers for download
header('Content-Description: File Transfer');
header('Content-Type: ' . $mimeType);
header('Content-Disposition: attachment; filename="' . $displayName . '"');
header('Content-Transfer-Encoding: binary');
header('Content-Length: ' . filesize($resolvedPath));
header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
header('Pragma: public');
header('Expires: 0');

// Stream file in chunks to handle large files without exhausting memory
$fp = fopen($resolvedPath, 'rb');
if ($fp === false) {
    http_response_code(500);
    echo json_encode(['error' => 'Failed to open file']);
    exit;
}
while (!feof($fp)) {
    echo fread($fp, 8192);
    flush();
}
fclose($fp);
exit;