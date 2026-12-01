<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Master Menu Aplikasi
        Schema::create('menus', function (Blueprint $table) {
            $table->id();
            $table->string('name');                  // Nama menu di sidebar (misal: "Register User")
            $table->string('route_name')->unique();  // Nama route Laravel (misal: "register")
            $table->string('url');                   // Path URL (misal: "/register")
            $table->string('icon')->nullable();      // Class icon Bootstrap (misal: "bi bi-circle")
            $table->string('group_name')->nullable();// Pengelompokan modul (misal: "Master", "Inventory", "F&A")
            $table->integer('order_no')->default(0);
            $table->timestamps();
        });

        // 2. Matrix Hak Akses (Mengacu ke kolom cabang, level, dan role di tabel users)
        Schema::create('role_menu_permissions', function (Blueprint $table) {
            $table->id();
            $table->string('cabang');                // Cocok dengan users.cabang
            $table->string('level');                 // Cocok dengan users.level
            $table->string('role')->nullable();      // Cocok dengan users.role (opsional jika dibedakan per role)
            $table->foreignId('menu_id')->constrained('menus')->onDelete('cascade');
            $table->boolean('can_view')->default(false);
            $table->boolean('can_create')->default(false);
            $table->boolean('can_edit')->default(false);
            $table->boolean('can_delete')->default(false);
            $table->timestamps();

            $table->unique(['cabang', 'level', 'role', 'menu_id'], 'cabang_level_role_menu_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('role_menu_permissions');
        Schema::dropIfExists('menus');
    }
};