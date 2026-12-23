<?php
if (PHP_SAPI !== 'cli') {
    exit;
}
chdir(__DIR__);
if (!is_dir('dist')) {
    mkdir('dist');
}
$zip = new ZipArchive();
if ($zip->open('dist/automad-plandalf-1.0.0.zip', ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
    throw new RuntimeException('Cannot create ZIP');
}
foreach (array_merge(['composer.json','README.md','CHANGELOG.md','LICENSE','logo.png','Plandalf.php','fields.php','setup.php'], glob('snippets/*.php')) as $file) {
    if (!$zip->addFile($file, 'plandalf/automad-plandalf/' . $file)) {
        throw new RuntimeException($file);
    }
}
if (!$zip->close()) {
    throw new RuntimeException('Cannot finish ZIP');
}
