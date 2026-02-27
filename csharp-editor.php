<?php
session_start();
$isAdmin = !empty($_SESSION['is_admin']); // admin ellenőrzés

$baseDir = realpath(__DIR__ . '/..');

$requested = $_GET['file'] ?? '';
$code = '';
$message = '';
$currentDir = $baseDir;
$currentFile = '';

if ($requested) {
    if (strpos($requested, '..') !== false) exit("Hibás útvonal!");
    $requested = ltrim($requested, "/\\");
    $fullPath = realpath($baseDir . DIRECTORY_SEPARATOR . $requested);

    if (!$fullPath || !str_starts_with($fullPath, $baseDir) || !file_exists($fullPath)) {
        exit("A fájl nem található.");
    }

    $currentFile = $fullPath;
    $currentDir = dirname($fullPath);
    $code = file_get_contents($fullPath);
} else {
    exit("Nincs fájl megadva.");
}

// --- Letöltés ---
if (isset($_GET['download'])) {

    $downloadFile = $currentFile; // már betöltött fájl

    if ($downloadFile && file_exists($downloadFile)) {
        header('Content-Description: File Transfer');
        header('Content-Type: text/plain');
        header('Content-Disposition: attachment; filename="' . basename($downloadFile) . '"');
        header('Content-Length: ' . filesize($downloadFile));
        readfile($downloadFile);
        exit;
    } else {
        exit("A fájl nem található.");
    }
}

// --- Mentés csak adminnak ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$isAdmin) {
        http_response_code(403);
        exit("Nincs jogosultság a mentéshez.");
    }

    $postFile = $_POST['file'] ?? '';
    $postCode = $_POST['code'] ?? '';

    if (strpos($postFile, '..') === false) {
        $postPath = realpath($baseDir . DIRECTORY_SEPARATOR . $postFile);

        if ($postPath && str_starts_with($postPath, $baseDir)) {
            file_put_contents($postPath, $postCode);
            $message = "Mentve";
            $code = $postCode;
            $currentFile = $postPath;
            $currentDir = dirname($postPath);
        }
    }
}

// --- Mappa .cs fájl listázása ---
$files = glob($currentDir . DIRECTORY_SEPARATOR . "*.cs");
$relativeFiles = [];
foreach ($files as $file) {
    $relativeFiles[] = str_replace($baseDir . DIRECTORY_SEPARATOR, '', $file);
}
$currentRelative = str_replace($baseDir . DIRECTORY_SEPARATOR, '', $currentFile);
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>C# Editor</title>
<style>
html, body { margin:0; height:100%; font-family:monospace; }
body { display:flex; flex-direction:column; }

#topbar {
    background:#222;
    color:white;
    padding:10px;
    display:flex;
    gap:10px;
    align-items:center;
}

select, button {
    font-size:14px;
    padding:5px 10px;
}

textarea {
    flex:1;
    width:100%;
    padding:15px;
    font-family:monospace;
    font-size:14px;
    border:none;
    outline:none;
    resize:none;
    box-sizing:border-box;
}

#message {
    margin-left:auto;
    color: lightgreen;
    transition: opacity 0.5s ease; /* finom eltűnés */
}
</style>
</head>
<body>

<form method="post" style="display:flex; flex-direction:column; height:100%;">

<div id="topbar">

    <select onchange="changeFile(this.value)">
        <?php foreach ($relativeFiles as $file): ?>
            <option value="<?= htmlspecialchars($file) ?>"
                <?= $file === $currentRelative ? 'selected' : '' ?>>
                <?= htmlspecialchars(basename($file)) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <input type="hidden" name="file" value="<?= htmlspecialchars($currentRelative) ?>">
    
    <button type="button" onclick="copyCode()">Másolás</button>
    
    <button type="button" onclick="
    window.open('?file=<?= urlencode($currentRelative) ?>&download=1','_blank');
    showMessage('Letöltve');">Letöltés</button>

    <?php if ($isAdmin): ?>
        <button type="submit">Mentés</button>
    <?php else: ?>
        <button type="button" disabled title="Bejelentkezés szükséges">Mentés</button>
    <?php endif; ?>

    <div id="message"><?= htmlspecialchars($message) ?></div>

</div>

<textarea name="code" id="codeArea"><?= htmlspecialchars($code) ?></textarea>

</form>

<script>
const codeArea = document.getElementById('codeArea');

codeArea.addEventListener('keydown', function(e) {
    if (e.key === 'Tab') {
        e.preventDefault(); // ne lépjen a következő elemre

        const start = this.selectionStart;
        const end = this.selectionEnd;

        // beszúrjuk a tabulátort (4 szóköz)
        const tabChar = '    '; // 4 szóköz
        this.value = this.value.substring(0, start) + tabChar + this.value.substring(end);

        // kurzor a beszúrás után
        this.selectionStart = this.selectionEnd = start + tabChar.length;
    }
});
    
function changeFile(file) {
    window.location.href = "?file=" + encodeURIComponent(file);
}

function copyCode() {
    const ta = document.getElementById('codeArea');
    ta.select();
    document.execCommand('copy');
    showMessage('Másolva');
}

document.addEventListener("keydown", function(event) {
    if (event.key === "Escape") {
        window.history.back();
    }
});

function showMessage(text) {
    const messageDiv = document.getElementById('message');
    messageDiv.textContent = text;
    messageDiv.style.opacity = 1; // látható

    setTimeout(() => {
        messageDiv.style.opacity = 0; // eltűnik 0.5s alatt
    }, 2000); // 2 másodperc múlva
}
    
    <?php if (!empty($message)): ?>
showMessage('<?= addslashes($message) ?>');
<?php endif; ?>

</script>

</body>
</html>