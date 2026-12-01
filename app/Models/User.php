<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\DB;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'username',
        'name',
        'password',
        'level',
        'role',
        'cabang',
        'status',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    // protected $hidden = [
    //     'password',
    //     'remember_token',
    // ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    protected ?array $cachedPermissions = null;

    public function hasMenuAccess(string $routeName): bool{
        if (in_array(strtolower(trim((string) $this->status)), ['inactive', 'nonaktif', '0'])) {
            return false;
        }

        if (strtoupper(trim((string) $this->level)) === 'SUPER ADMIN' || 
            strtoupper(trim((string) $this->role)) === 'SUPER ADMIN' || 
            strtoupper(trim((string) $this->level)) === 'IT' || 
            strtoupper(trim((string) $this->role)) === 'IT') {
            return true;
        }

        if ($this->cachedPermissions === null) {
            $this->cachedPermissions = \Illuminate\Support\Facades\DB::table('role_menu_permissions as rmp')
                ->join('menus as m', 'm.id', '=', 'rmp.menu_id')
                ->where('rmp.cabang', $this->cabang)
                ->where('rmp.level', $this->level)
                ->where(function ($q) {
                    $q->where('rmp.role', $this->role)->orWhereNull('rmp.role');
                })
                ->pluck('rmp.can_access', 'm.route_name')
                ->map(fn($val) => (bool) $val)
                ->toArray();
        }

        return $this->cachedPermissions[$routeName] ?? false;
    }

    public function hasAnyMenuAccess(array $routeNames): bool{
        foreach ($routeNames as $route) {
            if ($this->hasMenuAccess($route)) {
                return true;
            }
        }

        return false;
    }
}
