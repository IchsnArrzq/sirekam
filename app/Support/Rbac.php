<?php

namespace App\Support;

use Illuminate\Support\Str;

/**
 * Membaca definisi modul/aksi dari config/rbac.php menjadi daftar permission.
 */
final class Rbac
{
    /**
     * Semua nama permission, contoh: ["patient.view", "patient.create", ...].
     *
     * @return list<string>
     */
    public static function permissions(): array
    {
        return collect(self::grouped())
            ->flatMap(fn (array $module): array => array_keys($module['permissions']))
            ->values()
            ->all();
    }

    /**
     * Permission dikelompokkan per modul untuk matriks hak akses di UI.
     *
     * @return array<string, array{label: string, permissions: array<string, string>}>
     */
    public static function grouped(): array
    {
        $actionLabels = config('rbac.actions');

        return collect(config('rbac.modules'))
            ->map(fn (array $module, string $key): array => [
                'label' => $module['label'],
                'permissions' => collect($module['actions'] ?? array_keys($actionLabels))
                    ->mapWithKeys(fn (string $action): array => ["{$key}.{$action}" => $actionLabels[$action]])
                    ->all(),
            ])
            ->all();
    }

    /**
     * Ubah pola wildcard ("patient.*") menjadi daftar permission konkret.
     *
     * @param  list<string>  $patterns
     * @return list<string>
     */
    public static function expand(array $patterns): array
    {
        $all = self::permissions();

        return collect($patterns)
            ->flatMap(fn (string $pattern): array => Str::endsWith($pattern, '.*')
                ? array_filter($all, fn (string $permission): bool => Str::startsWith($permission, Str::beforeLast($pattern, '*')))
                : [$pattern])
            ->unique()
            ->values()
            ->all();
    }
}
