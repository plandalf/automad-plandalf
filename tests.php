<?php
use Plandalf\Plandalf;

if (PHP_SAPI !== 'cli') {
    exit;
}
require __DIR__ . '/Plandalf.php';
$count = 0;
function check($result) {
    global $count;
    if (!$result) {
        throw new RuntimeException('Failure on line ' . debug_backtrace()[0]['line']);
    }
    $count++;
}
check(Plandalf::host('') === 'admin.plandalf.dev');
check(Plandalf::host('SHOP.plandalf.dev') === 'shop.plandalf.dev');
foreach (['plandalf.dev','evil.plandalf.dev.invalid','a-.plandalf.dev','<script>.plandalf.dev','0','https://a.plandalf.dev','a.plandalf.dev:999'] as $host) {
    check(Plandalf::host($host) === '');
}
foreach (['', 'bad link', 'https://example.org/', 'javascript:alert(1)', '../sale', 'x" id="foo', 'https://u:p@example.org/x'] as $value) {
    $data = ['plandalfCheckoutLink'=>$value];
    check(Plandalf::render('buy', $data, false) === '');
    check(strpos(Plandalf::render('checkout', $data, true), 'Checkout link') !== false);
    check(Plandalf::render('timer', ['plandalfTimerSlug'=>$value], false) === '');
}
$input = [
    'plandalfCheckoutLink'=>'https://example.org/o/abc-9/?ref=school',
    'plandalfDefaultMode'=>'Test', 'plandalfMode'=>'Site default',
    'plandalfButtonText'=>'"><script>@{ secret }', 'plandalfCssClass'=>'a" onmouseover="bad',
    'plandalfOpensAs'=>'Sheet from the bottom', 'plandalfCheckoutSize'=>'Full screen',
    'plandalfTimerSlug'=>'autumn', 'plandalfAlignment'=>'Centre',
];
$html = Plandalf::render('buy', $input, false);
foreach (['present="abc-9"', 'mode="test"', 'frame="bottom"', 'size="fullscreen"', 'apply-promo="autumn"', 'text-align:center','&lt;script&gt;', 'float:none'] as $part) {
    check(strpos($html, $part) !== false);
}
foreach (['@{', '<script>', 'onmouseover="'] as $part) {
    check(strpos($html, $part) === false);
}
foreach (['plandalfTimerSlug'=>'../x','plandalfMode'=>'wrong','plandalfHost'=>'other.dev'] as $key=>$bad) {
    check(Plandalf::render('buy', [$key=>$bad]+$input, false) === '');
}
check(strpos(Plandalf::render('checkout', ['plandalfMode'=>'Live']+$input, false), 'mode="live"') !== false);
check(Plandalf::render('timer', ['plandalfShowsAs'=>'Floating bar']+$input, false) === '<div data-plandalf-promo="autumn" data-plandalf-frame="bar"></div>');
echo "$count checks passed\n";
