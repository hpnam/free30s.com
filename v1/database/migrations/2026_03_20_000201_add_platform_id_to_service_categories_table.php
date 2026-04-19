<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $defaultPlatformId = DB::table('platforms')->value('id');

        if (! $defaultPlatformId) {
            $defaultPlatformId = DB::table('platforms')->insertGetId([
                'name' => 'Default Platform',
                'code' => 'default',
                'description' => 'Auto-generated platform for existing service categories.',
                'featured_image' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        if (! Schema::hasColumn('service_categories', 'platform_id')) {
            Schema::table('service_categories', function (Blueprint $table) use ($defaultPlatformId) {
                $table->foreignId('platform_id')
                    ->after('id')
                    ->default($defaultPlatformId)
                    ->constrained('platforms')
                    ->cascadeOnDelete();
            });
        }

        DB::table('service_categories')
            ->whereNull('platform_id')
            ->update(['platform_id' => $defaultPlatformId]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('service_categories', function (Blueprint $table) {
            $table->dropConstrainedForeignId('platform_id');
        });
    }
};
