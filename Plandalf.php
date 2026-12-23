<?php

namespace Plandalf;

use Automad\UI\Utils\Session;

final class Plandalf {
    private static $used = false;

    public static function host(string $value): string {
        $host = trim($value) === '' ? 'admin.plandalf.dev' : strtolower(trim($value));
        return preg_match('/\.plandalf\.dev$/D', $host) && filter_var($host, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME) ? $host : '';
    }

    private static function slug(string $value): string {
        return preg_match('/^[a-zA-Z0-9_-]+$/D', $value) ? $value : '';
    }

    private static function escape(string $value): string {
        // Automad parses the snippet again after PHP renders it.
        return strtr(htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'), ['@' => '&#64;', '{' => '&#123;', '}' => '&#125;', '$' => '&#36;']);
    }

    private static function choice(string $value, array $choices): string {
        $key = strtolower(trim($value));
        return $choices[$key] ?? (in_array($key, $choices, true) ? $key : reset($choices));
    }

    public static function render(string $kind, array $data, bool $editor): string {
        $error = static function ($message) use ($editor) {
            return $editor ? '<span role="alert">Plandalf. ' . $message . '</span>' : '';
        };
        $get = static function ($key) use ($data) {
            return is_string($data[$key] ?? null) ? trim($data[$key]) : '';
        };
        if (!is_string($data['plandalfHost'] ?? '') || !self::host($get('plandalfHost'))) {
            return $error('Use a host like shop.plandalf.dev in shared settings.');
        }
        $timer = self::slug($get('plandalfTimerSlug'));
        if ($kind === 'timer' || ($kind === 'buy' && $get('plandalfTimerSlug') !== '')) {
            if ($timer === '') {
                return $error('Enter a Timer slug using letters, digits, hyphens or underscores.');
            }
        }
        if ($kind === 'timer') {
            $frame = self::choice($get('plandalfShowsAs'), ['in the page'=>'inline', 'floating bar'=>'bar', 'strip at the top of the page'=>'banner']);
            $html = "<div data-plandalf-promo=\"$timer\" data-plandalf-frame=\"$frame\"></div>";
            return $frame === 'inline' ? "<div class=\"am-block\">$html</div>" : $html;
        }
        $link = $get('plandalfCheckoutLink');
        if (preg_match('~^https?://~i', $link)) {
            $url = parse_url($link);
            $link = filter_var($link, FILTER_VALIDATE_URL) && !isset($url['user']) ? basename($url['path'] ?? '') : '';
        }
        $slug = self::slug($link);
        if ($slug === '') {
            return $error('Enter a Checkout link or slug.');
        }
        $mode = strtolower($get('plandalfMode'));
        if ($mode === '' || $mode === 'site default') {
            $mode = $get('plandalfDefaultMode') === '' ? 'live' : strtolower($get('plandalfDefaultMode'));
        }
        if (!in_array($mode, ['live', 'test'], true)) {
            return $error('Choose Live or Test for Mode.');
        }
        if ($kind === 'checkout') {
            // am-block keeps the element in the theme's text column.
            return "<div class=\"am-block\" style=\"margin-top:1em;margin-bottom:1em\"><div style=\"isolation: isolate; width: 100vw; max-width: 100%\" data-plandalf-mount=\"$slug\" data-plandalf-mode=\"$mode\"></div></div>";
        }
        $frame = self::choice($get('plandalfOpensAs'), ['centred box'=>'modal','panel from the side'=>'slideout','sheet from the bottom'=>'bottom','full screen'=>'fullscreen']);
        $size = self::choice($get('plandalfCheckoutSize'), ['standard','compact','wide','full screen'=>'fullscreen']);
        $align = self::choice($get('plandalfAlignment'), ['left','centre'=>'center','right']);
        $class = self::escape($get('plandalfCssClass') ?: 'uk-button uk-button-primary');
        $label = self::escape($get('plandalfButtonText') === '' ? 'Buy now' : $get('plandalfButtonText'));
        $apply = $timer !== '' ? " data-plandalf-apply-promo=\"$timer\"" : '';
        return "<div class=\"am-block\" style=\"margin-top:1em;margin-bottom:1em;text-align:$align\"><button type=\"button\" class=\"$class\""
            . ' style="float:none;height:auto;line-height:1.4;background:#12645d;color:white;padding:.7em 1.3em;border:0;border-radius:4px;cursor:pointer"'
            . " data-plandalf-present=\"$slug\" data-plandalf-mode=\"$mode\" data-plandalf-frame=\"$frame\" data-plandalf-size=\"$size\"$apply>$label</button></div>";
    }

    public static function block($site, string $kind): string {
        $page = $site->Context->get();
        $data = $page->data;
        foreach (['plandalfHost','plandalfDefaultMode'] as $key) {
            $data[$key] = $site->Shared->get($key);
        }
        $html = self::render($kind, $data, Session::getUsername() !== '');
        if (strpos($html, 'data-plandalf-') !== false) {
            self::$used = true;
        }
        return $html;
    }

    public static function footer($shared): string {
        // Keep the flag across both template passes. Only the second output is served.
        $load = self::$used || in_array($shared->get('checkboxPlandalfLoadOnEveryPage'), ['1','on',1,true], true);
        $host = self::host($shared->get('plandalfHost'));
        return $load && $host ? "<script async src=\"https://$host/js/plandalf-sdk.js\"></script>" : '';
    }
}
