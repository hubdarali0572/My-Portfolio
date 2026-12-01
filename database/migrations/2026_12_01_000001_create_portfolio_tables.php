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
        // 1. Profile / Hero Settings
        Schema::create('portfolio_profiles', function (Blueprint $table) {
            $table->id();
            $table->string('name')->default('Hubdar Ali');
            $table->string('first_name')->default('Hubdar');
            $table->string('last_name')->default('Ali');
            $table->string('initials')->default('HA');
            $table->string('role')->default('Senior Laravel & Vue.js Developer');
            $table->string('short_role')->default('Full-Stack Software Engineer');
            $table->string('availability')->default('Available for freelance & full-time roles');
            $table->string('experience_years')->default('5+');
            $table->string('projects_count')->default('35+');
            $table->string('clients_count')->default('20+');
            $table->string('satisfaction_rate')->default('100%');
            $table->string('location')->default('Hyderabad, Sindh, Pakistan');
            $table->string('timezone')->default('GMT+5 (PKT) — Flexible for US/UK/EU hours');
            $table->string('email')->default('hubdaraligopang0572@gmail.com');
            $table->string('phone')->default('+92 300 0000000');
            $table->string('whatsapp')->default('923000000000');
            $table->string('cv_url')->nullable()->default('/files/hubdar-ali-gopang-cv.pdf');
            $table->string('github_url')->nullable()->default('https://github.com/hubdaraligopang');
            $table->string('linkedin_url')->nullable()->default('https://www.linkedin.com/in/hubdaraligopang');
            $table->string('twitter_url')->nullable()->default('https://twitter.com');
            $table->text('bio_short')->nullable();
            $table->longText('about_narrative')->nullable();
            $table->json('goals')->nullable();
            $table->json('interests')->nullable();
            $table->string('avatar_image')->nullable();
            $table->timestamps();
        });

        // 2. Skills
        Schema::create('portfolio_skills', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('category')->default('Backend'); // Backend, Frontend, Database, DevOps, Tools
            $table->integer('level')->default(90); // 0 - 100%
            $table->string('icon')->nullable()->default('code-slash'); // Bootstrap icon name
            $table->boolean('is_featured')->default(true);
            $table->integer('order')->default(0);
            $table->timestamps();
        });

        // 3. Projects
        Schema::create('portfolio_projects', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('category')->default('Laravel'); // Laravel, Vue.js, Full-Stack, REST API
            $table->text('description');
            $table->string('image')->nullable();
            $table->json('tech_stack')->nullable();
            $table->string('demo_url')->nullable();
            $table->string('repo_url')->nullable();
            $table->boolean('is_featured')->default(true);
            $table->integer('order')->default(0);
            $table->timestamps();
        });

        // 4. Experiences
        Schema::create('portfolio_experiences', function (Blueprint $table) {
            $table->id();
            $table->string('role');
            $table->string('company');
            $table->string('period'); // e.g. 2024 — Present
            $table->string('location')->nullable();
            $table->json('responsibilities')->nullable();
            $table->json('achievements')->nullable();
            $table->boolean('is_current')->default(false);
            $table->integer('order')->default(0);
            $table->timestamps();
        });

        // 5. Services
        Schema::create('portfolio_services', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description');
            $table->string('icon')->default('code'); // Bootstrap icon
            $table->json('features')->nullable();
            $table->integer('order')->default(0);
            $table->timestamps();
        });

        // 6. Education
        Schema::create('portfolio_educations', function (Blueprint $table) {
            $table->id();
            $table->string('degree');
            $table->string('institution');
            $table->string('period');
            $table->string('grade')->nullable();
            $table->string('icon')->default('mortarboard');
            $table->json('points')->nullable();
            $table->integer('order')->default(0);
            $table->timestamps();
        });

        // 7. Certifications
        Schema::create('portfolio_certifications', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('issuer');
            $table->string('issue_year');
            $table->string('credential_id')->nullable();
            $table->string('credential_url')->nullable();
            $table->string('icon')->default('patch-check');
            $table->integer('order')->default(0);
            $table->timestamps();
        });

        // 8. Testimonials
        Schema::create('portfolio_testimonials', function (Blueprint $table) {
            $table->id();
            $table->string('client_name');
            $table->string('client_role');
            $table->string('company')->nullable();
            $table->string('avatar')->nullable();
            $table->text('quote');
            $table->integer('rating')->default(5);
            $table->string('project_name')->nullable();
            $table->integer('order')->default(0);
            $table->timestamps();
        });

        // 9. Contact Messages
        Schema::create('portfolio_messages', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('phone')->nullable();
            $table->string('subject');
            $table->text('message');
            $table->boolean('is_read')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('portfolio_messages');
        Schema::dropIfExists('portfolio_testimonials');
        Schema::dropIfExists('portfolio_certifications');
        Schema::dropIfExists('portfolio_educations');
        Schema::dropIfExists('portfolio_services');
        Schema::dropIfExists('portfolio_experiences');
        Schema::dropIfExists('portfolio_projects');
        Schema::dropIfExists('portfolio_skills');
        Schema::dropIfExists('portfolio_profiles');
    }
};
