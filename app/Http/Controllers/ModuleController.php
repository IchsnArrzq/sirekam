<?php

namespace App\Http\Controllers;

use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

/**
 * Controller halaman CRUD. Hak akses dipetakan otomatis ke permission
 * "{modul}.{aksi}"; aksi tulis (store/update/destroy) ada di komponen Livewire.
 */
abstract class ModuleController extends Controller implements HasMiddleware
{
    /**
     * Nama modul sesuai config/rbac.php, contoh: "patient".
     */
    abstract protected static function module(): string;

    /**
     * @return list<Middleware>
     */
    public static function middleware(): array
    {
        $module = static::module();

        return [
            new Middleware("can:{$module}.view", only: ['index', 'show']),
            new Middleware("can:{$module}.create", only: ['create']),
            new Middleware("can:{$module}.update", only: ['edit']),
        ];
    }
}
