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
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->string('full_name');
            $table->string('job_email')->unique();
            $table->string('profile_picture')->nullable();
            $table->string('personal_id_document')->nullable(); // path to image or PDF
            $table->date('birth_date');
            $table->date('start_date');
            $table->date('quit_date')->nullable();
            $table->string('contract_file')->nullable(); // existing file upload
            $table->text('contract_info')->nullable();    // new text field
            $table->string('university_certificate')->nullable();
            $table->string('previous_work_certificate')->nullable();
            $table->string('phone_number');
            $table->text('address');
            $table->enum('family_status', ['single', 'married', 'divorced', 'widowed']);
            $table->string('insurance_id')->nullable();
            $table->string('bank_id')->nullable();
            $table->text('job_description');
            $table->enum('working_time', ['full_time', 'part_time']);
            $table->json('working_days'); // e.g. ["monday", "tuesday", "wednesday"]
            $table->time('working_hours_start');
            $table->time('working_hours_end');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
