<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('schedules', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('day'); // 1=Senin .. 5=Jumat
            $table->string('start_time');       // "07:15"
            $table->string('end_time');         // "07:55"
            $table->string('slot_label')->nullable(); // "Jam ke-1" / "ISHT 1"
            $table->string('teacher_name')->nullable();
            $table->string('subject')->nullable();
            $table->string('type')->default('lesson'); // lesson / break
            $table->string('photo_path')->nullable();  // path storage
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('schedules');
    }
};
