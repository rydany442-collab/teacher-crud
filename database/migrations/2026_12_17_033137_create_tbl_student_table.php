<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('tbl_student')) {
            Schema::create('tbl_student', function (Blueprint $table) {
                $table->id();
                $table->string('full_name');
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        if (
            Schema::hasTable('tbl_student') &&
            Schema::hasColumn('tbl_student', 'created_at') &&
            Schema::hasColumn('tbl_student', 'updated_at')
        ) {
            Schema::drop('tbl_student');
        }
    }
};
