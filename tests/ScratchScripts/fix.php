<?php
$files = ['lang/en/ms_lang.php', 'lang/ar/ms_lang.php'];
foreach ($files as $file) {
    $content = file_get_contents($file);
    // Replace the newline before Auto-extracted with a comma and newline
    $content = preg_replace("/\'\s*\n\s*\/\/\s*Auto-extracted/", "',\n\n    // Auto-extracted", $content);
    file_put_contents($file, $content);
    echo "Fixed $file\n";
}
