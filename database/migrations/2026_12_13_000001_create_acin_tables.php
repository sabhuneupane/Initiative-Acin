<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('roles', function (Blueprint $t) {
            $t->id(); $t->string('name')->unique(); $t->string('slug')->unique(); $t->timestamps();
        });
        Schema::create('permissions', function (Blueprint $t) {
            $t->id(); $t->string('name')->unique(); $t->string('slug')->unique(); $t->timestamps();
        });
        Schema::create('role_user', function (Blueprint $t) {
            $t->foreignId('role_id')->constrained()->cascadeOnDelete();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->primary(['role_id','user_id']);
        });
        Schema::create('permission_role', function (Blueprint $t) {
            $t->foreignId('permission_id')->constrained()->cascadeOnDelete();
            $t->foreignId('role_id')->constrained()->cascadeOnDelete();
            $t->primary(['permission_id','role_id']);
        });
        Schema::create('activity_logs', function (Blueprint $t) {
            $t->id(); $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->string('action'); $t->text('description')->nullable(); $t->string('ip')->nullable(); $t->timestamps();
        });
        Schema::create('company_profiles', function (Blueprint $t) {
            $t->id(); $t->string('name'); $t->text('description')->nullable(); $t->string('logo')->nullable(); $t->timestamps();
        });
        Schema::create('company_statistics', function (Blueprint $t) {
            $t->id(); $t->string('label'); $t->string('value'); $t->integer('sort_order')->default(0); $t->timestamps();
        });
        Schema::create('team_members', function (Blueprint $t) {
            $t->id(); $t->string('name'); $t->string('position')->nullable(); $t->text('bio')->nullable(); $t->string('photo')->nullable(); $t->boolean('featured')->default(false); $t->timestamps(); $t->softDeletes();
        });
        Schema::create('sectors', function (Blueprint $t) {
            $t->id(); $t->string('name'); $t->string('slug')->unique(); $t->text('description')->nullable(); $t->timestamps(); $t->softDeletes();
        });
        Schema::create('services', function (Blueprint $t) {
            $t->id(); $t->string('name'); $t->string('slug')->unique(); $t->text('description')->nullable(); $t->timestamps(); $t->softDeletes();
        });
        Schema::create('service_sector', function (Blueprint $t) {
            $t->foreignId('service_id')->constrained()->cascadeOnDelete();
            $t->foreignId('sector_id')->constrained()->cascadeOnDelete();
            $t->primary(['service_id','sector_id']);
        });
        Schema::create('project_categories', function (Blueprint $t) {
            $t->id(); $t->string('name'); $t->string('slug')->unique(); $t->timestamps();
        });
        Schema::create('projects', function (Blueprint $t) {
            $t->id(); $t->string('title'); $t->string('slug')->unique();
            $t->string('client_organization')->nullable();
            $t->foreignId('sector_id')->nullable()->constrained('sectors')->nullOnDelete();
            $t->foreignId('service_id')->nullable()->constrained('services')->nullOnDelete();
            $t->string('location')->nullable();
            $t->date('start_date')->nullable();
            $t->date('completion_date')->nullable();
            $t->string('status')->default('ongoing');
            $t->text('description')->nullable();
            $t->text('scope_of_work')->nullable();
            $t->string('image')->nullable();
            $t->boolean('featured')->default(false);
            $t->boolean('published')->default(false);
            $t->timestamps(); $t->softDeletes();
        });
        Schema::create('project_category', function (Blueprint $t) {
            $t->foreignId('project_id')->constrained()->cascadeOnDelete();
            $t->foreignId('project_category_id')->constrained()->cascadeOnDelete();
            $t->primary(['project_id','project_category_id']);
        });
        Schema::create('project_images', function (Blueprint $t) {
            $t->id(); $t->foreignId('project_id')->constrained()->cascadeOnDelete();
            $t->string('path'); $t->timestamps();
        });
        Schema::create('clients', function (Blueprint $t) {
            $t->id(); $t->string('name'); $t->string('slug')->unique(); $t->string('logo')->nullable(); $t->timestamps(); $t->softDeletes();
        });
        Schema::create('client_logos', function (Blueprint $t) {
            $t->id(); $t->foreignId('client_id')->constrained()->cascadeOnDelete(); $t->string('path'); $t->timestamps();
        });
        Schema::create('publication_categories', function (Blueprint $t) {
            $t->id(); $t->string('name'); $t->string('slug')->unique(); $t->timestamps();
        });
        Schema::create('publications', function (Blueprint $t) {
            $t->id(); $t->string('title'); $t->string('slug')->unique();
            $t->string('author')->nullable();
            $t->foreignId('publication_category_id')->nullable()->constrained('publication_categories')->nullOnDelete();
            $t->date('publication_date')->nullable();
            $t->text('description')->nullable();
            $t->string('pdf_path')->nullable();
            $t->boolean('featured')->default(false);
            $t->boolean('published')->default(false);
            $t->timestamps(); $t->softDeletes();
        });
        Schema::create('news', function (Blueprint $t) {
            $t->id(); $t->string('title'); $t->string('slug')->unique();
            $t->text('content')->nullable(); $t->string('image')->nullable();
            $t->boolean('published')->default(false); $t->timestamps(); $t->softDeletes();
        });
        Schema::create('events', function (Blueprint $t) {
            $t->id(); $t->string('title'); $t->string('slug')->unique();
            $t->text('description')->nullable(); $t->date('event_date')->nullable();
            $t->string('location')->nullable(); $t->timestamps(); $t->softDeletes();
        });
        Schema::create('gallery_categories', function (Blueprint $t) {
            $t->id(); $t->string('name'); $t->string('slug')->unique(); $t->timestamps();
        });
        Schema::create('gallery_images', function (Blueprint $t) {
            $t->id(); $t->foreignId('gallery_category_id')->nullable()->constrained('gallery_categories')->nullOnDelete();
            $t->string('path'); $t->string('caption')->nullable(); $t->timestamps();
        });
        Schema::create('testimonials', function (Blueprint $t) {
            $t->id(); $t->string('name'); $t->string('position')->nullable();
            $t->text('content'); $t->string('photo')->nullable();
            $t->boolean('published')->default(false); $t->timestamps();
        });
        Schema::create('inquiries', function (Blueprint $t) {
            $t->id(); $t->string('name'); $t->string('email'); $t->string('subject')->nullable();
            $t->text('message'); $t->timestamps();
        });
        Schema::create('contact_messages', function (Blueprint $t) {
            $t->id(); $t->string('name'); $t->string('email'); $t->text('message'); $t->timestamps();
        });
        Schema::create('website_settings', function (Blueprint $t) {
            $t->id(); $t->string('key')->unique(); $t->text('value')->nullable(); $t->timestamps();
        });
    }
    public function down(): void
    {
        foreach (['website_settings','contact_messages','inquiries','testimonials','gallery_images','gallery_categories','events','news','publications','publication_categories','client_logos','clients','project_images','project_category','projects','project_categories','service_sector','services','sectors','team_members','company_statistics','company_profiles','activity_logs','permission_role','role_user','permissions','roles'] as $tbl) {
            Schema::dropIfExists($tbl);
        }
    }
};