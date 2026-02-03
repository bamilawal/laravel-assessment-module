<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1️⃣ Assessments Table
        Schema::create('assessments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('school_id');
            $table->unsignedBigInteger('academic_session_id');
            $table->unsignedBigInteger('class_id');
            $table->unsignedBigInteger('subject_id')->nullable();
            $table->string('title');
            $table->enum('term', ['1st', '2nd', '3rd'])->nullable();
            $table->enum('status', ['draft', 'active', 'locked', 'published'])->default('draft');
            $table->timestamps();

            // Indexes & Foreign Keys
            $table->index(['school_id', 'class_id', 'academic_session_id']);
            // Assume schools, classes, subjects, sessions tables exist
            $table->foreign('school_id')->references('id')->on('schools')->cascadeOnDelete();
            $table->foreign('academic_session_id')->references('id')->on('academic_sessions')->cascadeOnDelete();
            $table->foreign('class_id')->references('id')->on('classes')->cascadeOnDelete();
            $table->foreign('subject_id')->references('id')->on('subjects')->nullOnDelete();
        });

        // 2️⃣ Assessment Components Table
        Schema::create('assessment_components', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('assessment_id');
            $table->string('title');
            $table->enum('type', ['exam','test','assignment','quiz','project','practical']);
            $table->decimal('max_score', 8, 2);
            $table->decimal('weight', 5, 2)->default(100);
            $table->date('conduct_date')->nullable();
            $table->boolean('is_compulsory')->default(true);
            $table->boolean('allows_multiple_attempts')->default(false);
            $table->timestamps();

            $table->foreign('assessment_id')->references('id')->on('assessments')->cascadeOnDelete();
        });

        // 3️⃣ Grading Policies Table
        Schema::create('grading_policies', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('school_id');
            $table->string('name');
            $table->json('components'); // e.g., {"exam":60,"test":20,"assignment":20}
            $table->unsignedBigInteger('grading_scale_id');
            $table->timestamps();

            $table->foreign('school_id')->references('id')->on('schools')->cascadeOnDelete();
            $table->foreign('grading_scale_id')->references('id')->on('grading_scales')->cascadeOnDelete();
        });

        // 4️⃣ Grading Scales Table
        Schema::create('grading_scales', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->json('grades'); // e.g., {"A":90,"B":80,"C":70,"D":60,"F":0}
            $table->timestamps();
        });

        // 5️⃣ Assessment Scores Table
        Schema::create('assessment_scores', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('assessment_component_id');
            $table->unsignedBigInteger('student_id');
            $table->decimal('score_obtained', 8, 2)->nullable();
            $table->unsignedBigInteger('graded_by')->nullable();
            $table->enum('grading_method', ['manual','auto'])->default('manual');
            $table->text('remarks')->nullable();
            $table->enum('status', ['pending','graded','moderated'])->default('pending');
            $table->timestamps();

            $table->foreign('assessment_component_id')->references('id')->on('assessment_components')->cascadeOnDelete();
            $table->foreign('student_id')->references('id')->on('students')->cascadeOnDelete();
            $table->foreign('graded_by')->references('id')->on('users')->nullOnDelete(); // teacher/admin
        });

        // 6️⃣ Student Results Table
        Schema::create('student_results', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('assessment_id');
            $table->unsignedBigInteger('student_id');
            $table->decimal('total_score', 8, 2);
            $table->string('grade')->nullable();
            $table->text('remarks')->nullable();
            $table->integer('position')->nullable();
            $table->timestamps();

            $table->foreign('assessment_id')->references('id')->on('assessments')->cascadeOnDelete();
            $table->foreign('student_id')->references('id')->on('students')->cascadeOnDelete();
        });

        Schema::create('assessment_audit_logs', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('school_id')->nullable();

            $table->string('action'); // result_computed, score_updated, published
            $table->string('auditable_type'); // assessment, result, component
            $table->unsignedBigInteger('auditable_id');

            $table->unsignedBigInteger('actor_id')->nullable();
            $table->string('actor_type')->nullable(); // teacher, admin, system

            $table->json('old_values')->nullable();
            $table->json('new_values')->nullable();

            $table->string('ip_address')->nullable();
            $table->string('user_agent')->nullable();

            $table->timestamp('occurred_at');

            $table->timestamps();

            $table->index(['auditable_type', 'auditable_id']);
        });

    }

    public function down(): void
    {
        Schema::dropIfExists('student_results');
        Schema::dropIfExists('assessment_scores');
        Schema::dropIfExists('grading_scales');
        Schema::dropIfExists('grading_policies');
        Schema::dropIfExists('assessment_components');
        Schema::dropIfExists('assessments');
        Schema::dropIfExists('assessment_audit_logs');
    }
};
