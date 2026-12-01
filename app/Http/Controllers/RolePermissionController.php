<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

class RolePermissionController extends Controller
{
    public function index()
    {
        // Ambil cabang unik dari tabel users
        $cabangs = DB::table('users')
            ->whereNotNull('cabang')
            ->where('cabang', '!=', '')
            ->distinct()
            ->pluck('cabang');

        if ($cabangs->isEmpty()) {
            $cabangs = collect(['PST', 'JK1']);
        }

        // Ambil kombinasi cabang, level, & role unik yang ada di tabel users
        $rolesByCabang = DB::table('users')
            ->select('cabang', 'level', 'role')
            ->where('level', '!=', 'SUPER ADMIN')
            ->whereNotNull('cabang')
            ->where('cabang', '!=', '')
            ->whereNotNull('level')
            ->where('level', '!=', '')
            ->distinct()
            ->orderBy('level')
            ->orderBy('role')
            ->get()
            ->groupBy('cabang');

        // Ambil daftar menu/route yang sudah terdaftar di tabel menus
        $menus = DB::table('menus')
            ->orderBy('group_name')
            ->orderBy('order_no')
            ->orderBy('route_name')
            ->get();

        // Ambil setting permission yang tersimpan
        $permissions = DB::table('role_menu_permissions')
            ->get()
            ->keyBy(function ($item) {
                return $item->cabang . '|' . $item->level . '|' . ($item->role ?? '') . '|' . $item->menu_id;
            });

        // Ambil daftar route bernama di web.php yang belum masuk tabel menus
        $existingMenuRoutes = $menus->pluck('route_name')->toArray();

        $availableRoutes = collect(Route::getRoutes())->filter(function ($route) use ($existingMenuRoutes) {
            $name = $route->getName();
            return !empty($name)
                && !str_starts_with($name, 'ignition.')
                && !str_starts_with($name, 'sanctum.')
                && !in_array($name, $existingMenuRoutes);
        })->map(function ($route) {
            $methods = array_diff($route->methods(), ['HEAD']);
            return [
                'name'   => $route->getName(),
                'uri'    => '/' . ltrim($route->uri(), '/'),
                'method' => implode('|', $methods),
            ];
        })->sortBy('name')->values();

        return view('master.role_permission.role_permission', compact(
            'cabangs',
            'rolesByCabang',
            'menus',
            'permissions',
            'availableRoutes'
        ));
    }

    public function store(Request $request)
    {
        $cabang = $request->input('cabang');
        $level  = $request->input('level');
        $role   = $request->input('role') ?: null;
        $inputPermissions = $request->input('permissions', []);

        $allMenus = DB::table('menus')->pluck('id');

        foreach ($allMenus as $menuId) {
            $allowed = isset($inputPermissions[$menuId]['can_access']) ? 1 : 0;

            DB::table('role_menu_permissions')->updateOrInsert(
                [
                    'cabang'  => $cabang,
                    'level'   => $level,
                    'role'    => $role,
                    'menu_id' => $menuId,
                ],
                [
                    'can_access' => $allowed,
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }

        return back()->with('success', "Permission untuk {$level}" . ($role ? " ({$role})" : "") . " cabang {$cabang} berhasil disimpan!");
    }

    public function storeMenu(Request $request)
    {
        $request->validate([
            'name'       => 'required|string|max:255',
            'route_name' => 'required|string|max:255|unique:menus,route_name',
            'url'        => 'required|string|max:255',
            'group_name' => 'nullable|string|max:100',
            'order_no'   => 'nullable|integer',
        ]);

        DB::table('menus')->insert([
            'name'       => $request->name,
            'route_name' => $request->route_name,
            'url'        => $request->url,
            'icon'       => $request->icon ?: 'bi bi-circle',
            'group_name' => strtoupper(trim((string) $request->group_name)),
            'order_no'   => $request->order_no ?? 99,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('success', "Route '{$request->name}' ({$request->route_name}) berhasil ditambahkan!");
    }
}