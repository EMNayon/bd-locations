<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $tables = config('bd-locations.tables');

        Schema::create($tables['divisions'], function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('name_bn');
            $table->string('bbs_code')->nullable();
            $table->decimal('lat', 10, 7)->nullable();
            $table->decimal('lon', 10, 7)->nullable();
        });

        Schema::create($tables['districts'], function (Blueprint $table) use ($tables) {
            $table->id();
            $table->foreignId('division_id')->constrained($tables['divisions'])->cascadeOnDelete();
            $table->string('name');
            $table->string('name_bn');
            $table->string('bbs_code')->nullable();
            $table->decimal('lat', 10, 7)->nullable();
            $table->decimal('lon', 10, 7)->nullable();
        });

        Schema::create($tables['upazilas'], function (Blueprint $table) use ($tables) {
            $table->id();
            $table->foreignId('district_id')->constrained($tables['districts'])->cascadeOnDelete();
            $table->string('name');
            $table->string('name_bn');
            $table->string('bbs_code')->nullable();
            $table->decimal('lat', 10, 7)->nullable();
            $table->decimal('lon', 10, 7)->nullable();
        });
    }

    public function down(): void
    {
        $tables = config('bd-locations.tables');

        Schema::dropIfExists($tables['upazilas']);
        Schema::dropIfExists($tables['districts']);
        Schema::dropIfExists($tables['divisions']);
    }
};
