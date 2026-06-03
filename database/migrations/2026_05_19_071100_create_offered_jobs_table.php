<?php

use App\Models\Employer;
use App\Models\Job;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('offered_jobs', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Employer::class)->nullable()->constrained();

            $table->string('title');
            $table->text('description');
            $table->unsignedBigInteger('salary');
            $table->string('location');
            $table->string('category');
            $table->enum('experience', Job::$experience);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('offered_jobs');
    }
};
