<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Add columns only if they don't already exist (safe for inconsistent schemas)
        if (!Schema::hasColumn('regalos', 'descripcion')) {
            Schema::table('regalos', function (Blueprint $table) {
                $table->string('descripcion')->nullable()->after('nombre');
            });
        }

        if (!Schema::hasColumn('regalos', 'precio')) {
            Schema::table('regalos', function (Blueprint $table) {
                $table->decimal('precio', 8, 2)->default(0)->after('descripcion');
            });
        }
    }

    public function down(): void
    {
        // Only drop columns if they exist
        if (Schema::hasColumn('regalos', 'precio') || Schema::hasColumn('regalos', 'descripcion')) {
            Schema::table('regalos', function (Blueprint $table) {
                if (Schema::hasColumn('regalos', 'precio')) {
                    $table->dropColumn('precio');
                }
                if (Schema::hasColumn('regalos', 'descripcion')) {
                    $table->dropColumn('descripcion');
                }
            });
        }
    }
};
