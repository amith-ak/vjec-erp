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
       Schema::create('students', function (Blueprint $table)
        {
            $table->id();

            // 👤 Basic Info
            $table->string('prefix')->nullable();  
            $table->string('name');
            $table->enum('gender', ['Male', 'Female', 'Other']);
            $table->string('photo')->nullable();
            $table->date('dob');

            // 📞 Contact
            $table->string('email')->unique();
            $table->string('phone', 15);

            // 🎓 Admission Info
            $table->string('admissionNo')->unique();
            $table->string('unRegistration_No')->nullable();
            $table->date('admissionDate');

            // 🔗 Relations
            $table->foreignId('department_id')->nullable()->constrained()->cascadeOnDelete();
            $table->foreignId('course_id')->nullable()->constrained()->cascadeOnDelete();
            $table->foreignId('academic_batch_id')->nullable()->constrained()->cascadeOnDelete();
            $table->foreignId('degree_semester_id')->nullable()->constrained()->cascadeOnDelete();

            // 🆔 Identity
            $table->string('aadharNo', 20)->nullable();
            $table->string('passportNo')->nullable();

            // 🏛️ Social Info
            $table->string('religion')->nullable();
            $table->string('caste')->nullable();
            $table->string('caste_category')->nullable();
            $table->boolean('economicBackWard')->default(false);
            $table->decimal('annualIncome', 10, 2)->nullable();

            // 📘 Admission Details
            $table->string('admissionType')->nullable();
            $table->string('admissionCategory')->nullable();

            // 📚 Qualification
            $table->string('qualification')->nullable();
            $table->string('board')->nullable();
            $table->string('grade')->nullable();

            // 🧪 Marks (store numeric values)
            $table->decimal('physicsMark', 5, 2)->nullable();
            $table->decimal('chemistryMark', 5, 2)->nullable();
            $table->decimal('mathsMark', 5, 2)->nullable();
            $table->decimal('totalMarks', 6, 2)->nullable();

            // 🎯 Entrance
            $table->decimal('entranceMark', 6, 2)->nullable();
            $table->integer('entranceRank')->nullable();
            $table->string('entranceType')->nullable();

            // 📌 Status
            $table->enum('status', ['active', 'inactive'])->default('active');

            $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
