<?php
$target_dir="upload/";
$filename=$_GET['file'];
if (empty($filename)){
    die('no file specified');

}
$filename=basename($filename);
$filePath=realpath($target_dir.$filename);
$realTarget=realpath($target_dir);
// Validate file exists and is in uploads folder
if(!file_exists($filePath)||!is_file($filePath)){
    die('find not found');

}
// Ensure file is inside uploads/ (security)
if(!$realTarget||!is_dir($realTarget)){
    die('server configration error !!');
}

if (strpos($filePath, $realTarget) !== 0) {
    die('Access denied.');
}

// Serve file for download
$mime = mime_content_type($filePath) ?: 'application/octet-stream';//select type of file MIME Type
header('Content-Type: ' . $mime);
header('Content-Disposition: attachment; filename="' . basename($filePath) . '"');
header('Content-Length: ' . filesize($filePath));
header('Content-Encoding: UTF-8');
readfile($filePath);
exit;