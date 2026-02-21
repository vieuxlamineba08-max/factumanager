<?php
// Scan all .php files and report those whose first non-BOM bytes don't start with '<?php'
$base = __DIR__ . '/..';
$it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($base));
$bad = [];
foreach ($it as $f) {
    if (!$f->isFile()) continue;
    $path = $f->getPathname();
    if (strtolower(pathinfo($path, PATHINFO_EXTENSION)) !== 'php') continue;
    $content = file_get_contents($path);
    if ($content === false) continue;
    // Remove UTF-8 BOM if present
    if (substr($content, 0, 3) === "\xEF\xBB\xBF") $content = substr($content, 3);
    // Trim only newline characters at the start? We consider any non-empty characters before <?php
    $pos = strpos($content, '<?php');
    if ($pos === false) continue;
    // If there's anything (non-whitespace) before <?php, it's an issue. Also flag comments/text before.
    $prefix = substr($content, 0, $pos);
    if (trim($prefix) !== '') {
        $lines = preg_split("/\r?\n/", $content);
        $firstTwo = array_slice($lines, 0, 5);
        $bad[] = [$path, $pos, $firstTwo];
    }
}
if (empty($bad)) {
    echo "No files with non-empty text before <?php found.\n";
    exit(0);
}
foreach ($bad as [$path, $pos, $lines]) {
    echo "---\nFile: $path\nBytes before <?php: $pos\nFirst lines:\n";
    foreach ($lines as $i => $ln) {
        $n = $i + 1;
        echo sprintf("%3d: %s\n", $n, $ln);
    }
}
exit(0);
