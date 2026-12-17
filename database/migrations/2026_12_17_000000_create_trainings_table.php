<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('trainings', function (Blueprint $table) {
            $table->id();
            $table->string('title',120);
            $table->string('training_type',30);
            $table->date('training_date');
            $table->unsignedSmallInteger('duration_minutes');
            $table->unsignedSmallInteger('sets')->nullable();
            $table->unsignedSmallInteger('repetitions')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('trainings'); }
};
