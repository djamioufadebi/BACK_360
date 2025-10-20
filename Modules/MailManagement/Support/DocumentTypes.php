<?php

namespace Modules\MailManagement\Support;

use Illuminate\Support\Str;

class DocumentTypes
{
    public static function tree(): array
    {
        return config('mail_document_types.tree', []);
    }

    public static function defaultSla(): int
    {
        return (int) config('mail_document_types.default_sla_hours', 24);
    }

    /** Retourne une version avec clés normalisées:
     * parent: ['code','name']
     * child : ['code','name','key','default_sla_hours']
     */
    public static function normalized(): array
    {
        $out = [];
        foreach (self::tree() as $cat) {
            $parent = [
                'code' => $cat['code'],
                'name' => $cat['name'],
                'children' => [],
            ];
            $i = 1;
            foreach ($cat['children'] ?? [] as $child) {
                $childName = $child['name'];
                $childCode = $cat['code'].'-'.str_pad((string)$i, 2, '0', STR_PAD_LEFT);
                $key = $cat['code'].'/'.Str::slug($childName); // ex: "01/convocation"
                $sla = $child['default_sla_hours'] ?? self::defaultSla();
                $parent['children'][] = [
                    'code' => $childCode,
                    'name' => $childName,
                    'key'  => $key,
                    'default_sla_hours' => (int) $sla,
                ];
                $i++;
            }
            $out[] = $parent;
        }
        return $out;
    }

    /** Liste plate des sous-types */
    public static function flat(): array
    {
        $flat = [];
        foreach (self::normalized() as $parent) {
            foreach ($parent['children'] as $c) {
                $flat[] = [
                    'key' => $c['key'],
                    'code'=> $c['code'],
                    'name'=> $c['name'],
                    'category' => $parent['name'],
                    'default_sla_hours' => $c['default_sla_hours'],
                    'label' => "{$parent['code']} - {$parent['name']} / {$c['name']}",
                ];
            }
        }
        return $flat;
    }

    public static function keys(): array
    {
        return array_column(self::flat(), 'key'); // ["01/convocation", ...]
    }

    public static function find(string $key): ?array
    {
        foreach (self::flat() as $row) {
            if ($row['key'] === $key) return $row;
        }
        return null;
    }

    public static function defaultSlaFor(?string $key): int
    {
        return ($key && ($f = self::find($key))) ? (int)$f['default_sla_hours'] : self::defaultSla();
    }
}
