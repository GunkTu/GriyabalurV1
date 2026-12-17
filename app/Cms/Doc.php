<?php

namespace App\Cms;

/**
 * Path access into the content document.
 *
 * "pricing.services.@balur-therapy.name.en" walks keys; a segment starting
 * with "@" picks the list item whose 'id' matches, so a path stays valid
 * after the list is re-ordered.
 */
class Doc
{
    /** @return mixed a reference into $doc */
    public static function &resolve(array &$doc, string $path): mixed
    {
        $node = &$doc;

        foreach (explode('.', $path) as $segment) {
            if (! is_array($node) || $segment === '') {
                throw new CmsException('Alamat konten tidak valid.', 422);
            }

            if (str_starts_with($segment, '@')) {
                $id = substr($segment, 1);
                $found = null;
                foreach ($node as $index => $item) {
                    if (is_array($item) && ($item['id'] ?? null) === $id) {
                        $found = $index;
                        break;
                    }
                }
                if ($found === null) {
                    throw new CmsException('Item tidak ditemukan. Muat ulang halaman.', 404);
                }
                $node = &$node[$found];
            } else {
                if (! array_key_exists($segment, $node)) {
                    throw new CmsException('Bagian konten tidak ditemukan.', 404);
                }
                $node = &$node[$segment];
            }
        }

        return $node;
    }

    public static function get(array $doc, string $path): mixed
    {
        $ref = self::resolve($doc, $path);

        return $ref;
    }

    public static function has(array $doc, string $path): bool
    {
        try {
            self::resolve($doc, $path);

            return true;
        } catch (CmsException) {
            return false;
        }
    }

    /** True for ['en' => string, 'id' => string] and nothing else. */
    public static function isPair(mixed $value): bool
    {
        return is_array($value)
            && count($value) === 2
            && isset($value['en'], $value['id'])
            && is_string($value['en'])
            && is_string($value['id']);
    }

    public static function newId(string $prefix): string
    {
        return $prefix.'-'.substr(bin2hex(random_bytes(4)), 0, 7);
    }

    /** Stable text form, used to tell whether the draft differs from the live version. */
    public static function canonical(array $doc): string
    {
        return json_encode(self::sortKeys($doc), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

    private static function sortKeys(array $value): array
    {
        if (! array_is_list($value)) {
            ksort($value);
        }
        foreach ($value as $key => $item) {
            if (is_array($item)) {
                $value[$key] = self::sortKeys($item);
            }
        }

        return $value;
    }
}
