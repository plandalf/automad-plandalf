<?php
if (PHP_SAPI !== 'cli') {
    exit;
}

$root = dirname(__DIR__, 2);
$file = $root . '/standard/templates/post.php';
$json = $root . '/standard/light/theme.json';
if (!is_file($file) || !is_file($json) || !in_array($argv[1] ?? '', ['install','remove'], true)) {
    fwrite(STDERR, "Run php packages/plandalf/automad-plandalf/setup.php install or remove in Automad with Standard Light.\n");
    exit(1);
}
$install = $argv[1] === 'install';
$template = file_get_contents($file);
$hook = '<@ ../../plandalf/automad-plandalf/fields.php @>';
if (substr_count($template, '</body>') !== 1) {
    throw new RuntimeException('Expected one closing body tag.');
}
$template = str_replace($hook, '', $template);
if ($install) {
    $template = str_replace('</body>', $hook . '</body>', $template);
}
$theme = json_decode(file_get_contents($json), true, 512, JSON_THROW_ON_ERROR);
$hint = "Add your site's address in Plandalf under Settings &gt; Advanced &gt; Test domains and connect a Stripe test account; without both the checkout is live even when you choose Test.";
$shared = [
    'plandalfHost'=>"Default admin.plandalf.dev. Deadline timers need your shop's own host.",
    'plandalfDefaultMode'=>"Live (default) or Test. $hint",
    'checkboxPlandalfLoadOnEveryPage'=>'Load the script even without a Plandalf element.',
];
$page = [
    'plandalfCheckoutLink'=>'Paste a Checkout link or enter a slug.',
    'plandalfTimerSlug'=>"Deadline timers need your shop's own host. Optional on a Buy button.",
    'plandalfButtonText'=>'Defaults to Buy now.',
    'plandalfOpensAs'=>'Centred box, Panel from the side, Sheet from the bottom, Full screen.',
    'plandalfShowsAs'=>'In the page, Floating bar, Strip at the top of the page.',
    'plandalfCheckoutSize'=>'Standard, Compact, Wide, Full screen.',
    'plandalfAlignment'=>'Left, Centre, Right.',
    'plandalfCssClass'=>'CSS class for the Buy button.',
    'plandalfMode'=>"Site default, Live, Test. $hint",
];
foreach (['page'=>$shared, 'shared'=>$page] as $mask=>$fields) {
    $keys = array_keys($fields);
    $list = array_diff($theme['masks'][$mask] ?? [], $keys);
    $theme['masks'][$mask] = array_values($install ? array_merge($list, $keys) : $list);
}
$theme['tooltips'] = array_diff_key($theme['tooltips'] ?? [], $shared + $page);
if ($install) {
    $theme['tooltips'] += $shared + $page;
}
if (!is_writable($file) || !is_writable($json) ||
    file_put_contents($json, json_encode($theme, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR), LOCK_EX) === false ||
    file_put_contents($file, $template, LOCK_EX) === false) {
    throw new RuntimeException('Check theme file permissions.');
}
