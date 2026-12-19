<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('user_profiles', function (Blueprint $table) {
            $table->id(); $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('phone',25)->nullable(); $table->string('city')->nullable(); $table->string('state')->nullable();
            $table->string('education_level')->nullable(); $table->string('qualification')->nullable();
            $table->json('skills')->nullable(); $table->json('career_interests')->nullable();
            $table->text('career_goal')->nullable(); $table->string('resume_path')->nullable(); $table->timestamps();
        });

        Schema::create('opportunities', function (Blueprint $table) {
            $table->id(); $table->string('title'); $table->string('slug')->unique(); $table->string('organization');
            $table->enum('category',['government','psu','private','internship','apprenticeship','exam'])->index();
            $table->string('employment_type')->nullable(); $table->string('location')->nullable();
            $table->longText('description'); $table->text('eligibility_summary')->nullable();
            $table->text('application_url')->nullable(); $table->timestamp('published_at')->nullable();
            $table->date('application_deadline')->nullable(); $table->enum('status',['draft','pending_review','published','rejected','expired'])->default('draft')->index();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete(); $table->timestamps();
        });

        Schema::create('saved_opportunities', function (Blueprint $table) {
            $table->id(); $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('opportunity_id')->constrained()->cascadeOnDelete(); $table->timestamps();
            $table->unique(['user_id','opportunity_id']);
        });

        Schema::create('applications', function (Blueprint $table) {
            $table->id(); $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('opportunity_id')->constrained()->cascadeOnDelete();
            $table->enum('status',['interested','applied','assessment','interview','selected','rejected','withdrawn'])->default('interested');
            $table->timestamp('applied_at')->nullable(); $table->text('notes')->nullable(); $table->timestamps();
            $table->unique(['user_id','opportunity_id']);
        });

        Schema::create('opportunity_sources', function (Blueprint $table) {
            $table->id(); $table->foreignId('opportunity_id')->constrained()->cascadeOnDelete();
            $table->string('source_name'); $table->text('source_url'); $table->timestamp('checked_at')->nullable();
            $table->foreignId('checked_by')->nullable()->constrained('users')->nullOnDelete(); $table->timestamps();
        });

        Schema::create('career_roadmaps', function (Blueprint $table) {
            $table->id(); $table->string('title'); $table->text('description')->nullable();
            $table->string('target_role')->nullable(); $table->boolean('is_published')->default(false); $table->timestamps();
        });

        Schema::create('roadmap_steps', function (Blueprint $table) {
            $table->id(); $table->foreignId('career_roadmap_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('step_order')->default(1); $table->string('title'); $table->text('description')->nullable();
            $table->string('resource_url')->nullable(); $table->timestamps();
        });

        Schema::create('admin_reviews', function (Blueprint $table) {
            $table->id(); $table->foreignId('opportunity_id')->constrained()->cascadeOnDelete();
            $table->foreignId('admin_id')->constrained('users')->cascadeOnDelete();
            $table->string('decision'); $table->text('remarks')->nullable(); $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('admin_reviews'); Schema::dropIfExists('roadmap_steps');
        Schema::dropIfExists('career_roadmaps'); Schema::dropIfExists('opportunity_sources');
        Schema::dropIfExists('applications'); Schema::dropIfExists('saved_opportunities');
        Schema::dropIfExists('opportunities'); Schema::dropIfExists('user_profiles');
    }
};
