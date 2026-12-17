<?php

use Illuminate\Support\HtmlString;

if (! function_exists('i18n_format')) {
    /**
     * Escape a copy string. "\n" becomes a line break, "|" a line break that
     * only applies on wide screens (class br-d).
     */
    function i18n_format(string $text): string
    {
        return str_replace(["\n", '|'], ['<br>', ' <br class="br-d">'], e($text));
    }
}

if (! function_exists('cms_editing')) {
    /** True while the page is drawn for the in-page editor (route /edit). */
    function cms_editing(): bool
    {
        return app()->bound('cms.editing') && (bool) app('cms.editing');
    }
}

if (! function_exists('t')) {
    /**
     * Render a bilingual pair as two language spans. CSS shows the one that
     * matches <html lang>, so switching language never re-renders the page.
     *
     * With a $path (like "hero.title.line1") and the editor on, each span is
     * tagged so it can be edited in place. data-raw holds the stored text.
     *
     * @param  array{en:string,id:string}|string  $value
     */
    function t(array|string $value, ?string $path = null): HtmlString
    {
        if (is_string($value)) {
            return new HtmlString(i18n_format($value));
        }

        $editable = $path !== null && cms_editing();
        $html = '';
        foreach (['en', 'id'] as $lang) {
            $attrs = '';
            if ($editable) {
                $attrs = ' class="cms-text" data-edit="'.e($path.'.'.$lang).'" data-raw="'.e($value[$lang]).'"';
            }
            $html .= '<span lang="'.$lang.'"'.$attrs.'>'.i18n_format($value[$lang]).'</span>';
        }

        return new HtmlString($html);
    }
}

if (! function_exists('ta')) {
    /**
     * Render translatable HTML attributes (aria-label, alt, title...). The
     * English value is written directly, and the JS layer swaps it on language change.
     *
     * @param  array<string,array{en:string,id:string}>  $attributes
     */
    function ta(array $attributes): HtmlString
    {
        $html = '';
        $map = [];

        foreach ($attributes as $name => $pair) {
            $html .= ' '.$name.'="'.e($pair['en']).'"';
            $map[$name] = [$pair['en'], $pair['id']];
        }

        $html .= ' data-i18n="'.e(json_encode($map, JSON_UNESCAPED_UNICODE)).'"';

        return new HtmlString($html);
    }
}

if (! function_exists('rupiah')) {
    /**
     * Format one stored rupiah amount for both languages (EN: Rp350,000 / ID: Rp350.000).
     *
     * @return array{en:string,id:string}
     */
    function rupiah(int $amount): array
    {
        return [
            'en' => 'Rp'.number_format($amount, 0, '.', ','),
            'id' => 'Rp'.number_format($amount, 0, ',', '.'),
        ];
    }
}
