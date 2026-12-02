<?php
$link = mysqli_connect("localhost", "root", "", "ujian_zahra");
$conn = $link;

function foto_src($d) {
    static $files = null;
    if ($files === null) {
        $files = array();
        $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator(__DIR__, FilesystemIterator::SKIP_DOTS));
        foreach ($it as $f) {
            if (preg_match('/\.(jpe?g|png|gif|webp)$/i', $f->getFilename())) {
                $files[] = str_replace('\\', '/', substr($f->getPathname(), strlen(__DIR__) + 1));
            }
        }
    }

    $n = function ($s) { return preg_replace('/[^a-z0-9]/', '', strtolower($s)); };
    $stem = $n(pathinfo(trim($d['file_foto']), PATHINFO_FILENAME));
    if ($stem == "") return "";

    foreach ($files as $rel) {   // cocok persis
        if ($n(pathinfo($rel, PATHINFO_FILENAME)) == $stem) return implode('/', array_map('rawurlencode', explode('/', $rel)));
    }
    foreach ($files as $rel) {   // cocok di awal nama (misal gb5.jpg.jpg)
        if (strpos($n(basename($rel)), $stem) === 0) return implode('/', array_map('rawurlencode', explode('/', $rel)));
    }
    return "";
}