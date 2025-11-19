<?php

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
        Schema::create('visa_applications', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email');
            $table->string('phone');
            $table->date('departure_date');
            $table->date('return_date');
            $table->string('destination_country');
            $table->string('passport_country');
            $table->string('passport_number');
            $table->string('passport_file_path')->nullable();
            $table->text('message')->nullable();
            $table->boolean('terms_accepted')->default(false);
            $table->string('status')->default('pending');
            $table->string('application_number')->unique();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('visa_applications');
    }
};
