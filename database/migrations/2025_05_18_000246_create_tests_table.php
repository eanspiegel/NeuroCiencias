<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('tests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained('patients')->onDelete('cascade');
            $table->foreignId('test_type_id')->constrained('test_types');
            $table->foreignId('evaluator_id')->constrained('users');
            $table->integer('puntaje1')->nullable();
            $table->integer('puntaje2')->nullable();
            $table->integer('puntaje3')->nullable();
            $table->integer('puntaje4')->nullable();
            $table->integer('puntaje5')->nullable();
            $table->text('resultado')->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
        });
    }

    public function down(): void {
        Schema::dropIfExists('tests');
    }
};
