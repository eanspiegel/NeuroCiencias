<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('patients', function (Blueprint $table) {
            $table->unsignedBigInteger('id')->primary();
            $table->string('code', 20)->unique();
            $table->string('name', 50);
            $table->string('last_name', 50);
            $table->string('institution', 100);
            $table->date('birth_date');
            $table->string('sex', 10);
            $table->foreignId('created_by')->constrained('users');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
        });
    }

    public function down(): void {
        Schema::dropIfExists('patients');
    }
};
