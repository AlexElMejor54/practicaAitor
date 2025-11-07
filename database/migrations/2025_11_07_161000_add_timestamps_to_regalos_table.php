<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasColumn('regalos', 'created_at') || !Schema::hasColumn('regalos', 'updated_at')) {
            Schema::table('regalos', function (Blueprint $table) {
                // Add nullable timestamps if they don't exist
                if (!Schema::hasColumn('regalos', 'created_at')) {
                    $table->timestamp('created_at')->nullable()->after('precio');
                }
                if (!Schema::hasColumn('regalos', 'updated_at')) {
                    $table->timestamp('updated_at')->nullable()->after('created_at');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('regalos', 'created_at') || Schema::hasColumn('regalos', 'updated_at')) {
            Schema::table('regalos', function (Blueprint $table) {
                if (Schema::hasColumn('regalos', 'updated_at')) {
                    $table->dropColumn('updated_at');
                }
                if (Schema::hasColumn('regalos', 'created_at')) {
                    $table->dropColumn('created_at');
                }
            });
        }
    }
};
