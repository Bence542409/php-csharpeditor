<?php
function getRelativePath($url, $serverDir = "/server1/", $parentDirName = "server1") {
    $path = parse_url($url, PHP_URL_PATH);
    $relative = str_replace($serverDir, "", $path);
    $relative = ltrim($relative, "/");

    if (empty($relative)) {
        return $parentDirName;
    }

    return $relative;
}

$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https://" : "http://";
$host = $_SERVER['HTTP_HOST'];
$path = $_SERVER['REQUEST_URI'];
$currentUrl = $protocol . $host . $path;

$relativePath = getRelativePath($currentUrl);

$currentFolder = basename($baseDir);
$targetDir = $currentFolder;

//  Rekurzív keresés az aktuális DIR-ben és almappáiban
$csFiles = [];

$iterator = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator($baseDir, RecursiveDirectoryIterator::SKIP_DOTS)
);

foreach ($iterator as $file) {
    if ($file->isFile() && strtolower($file->getExtension()) === 'cs') {
        $csFiles[] = $file->getRealPath();
    }
}

if (!empty($csFiles)) {

    // első talált .cs fájl
    $firstCsFile = $csFiles[0];

    // relatív út a baseDir-hez képest
    $relativeFilePath = str_replace($baseDir . DIRECTORY_SEPARATOR, '', $firstCsFile);

    header("Location: /server1/php/csharp-editor.php?file=" . urlencode($relativePath . $relativeFilePath));
    exit;
}

// Csak akkor fut le, ha nincs egyetlen .cs fájl sem
echo "Nem található betölthető forráskód az almappában: $currentFolder";
?>
<html>
<script>
setTimeout(() => {
    if (document.referrer) {
        window.location.href = document.referrer;
    } else {
        window.history.back();
    }
}, 3000);
</script>
</html>