<?php

// Get the requested path
$requestedPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$requestedAbsoluteFile = getcwd() . $requestedPath;

// If the requested file exists and is not a directory, let the server handle it
if (is_file($requestedAbsoluteFile)) {
  return false;
}

// If the requested path is a directory, look for index files
if (is_dir($requestedAbsoluteFile)) {
  foreach (['index.html', 'index.php'] as $indexFile) {
    $indexPath = rtrim($requestedAbsoluteFile, '/') . '/' . $indexFile;
    if (is_file($indexPath)) {
      $requestedAbsoluteFile = $indexPath;
      break;
    }
  }
}

// If the file now exists, serve it (for index files)
if (is_file($requestedAbsoluteFile)) {
  $ext = pathinfo($requestedAbsoluteFile, PATHINFO_EXTENSION);
  if ($ext === 'php') {
    include $requestedAbsoluteFile;
  } else {
    header('Content-Type: ' . mime_content_type($requestedAbsoluteFile));
    readfile($requestedAbsoluteFile);
  }
  return true;
}

// Otherwise, return a 404
http_response_code(404);
header('Content-Type: text/plain');
echo "404 Not Found: " . htmlspecialchars($requestedPath);
return true;
