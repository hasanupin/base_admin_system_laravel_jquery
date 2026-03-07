<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // Menus are now managed via config/menu.php — no database table needed.
    public function up(): void {}

    public function down(): void {}
};
