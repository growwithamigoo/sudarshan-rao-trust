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
        // 1. Site Settings (Global Key-Value)
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->longText('value')->nullable();
            $table->string('group')->default('general'); // general, contact, social, donation, seo
            $table->string('type')->default('text'); // text, textarea, image, boolean, json
            $table->timestamps();
        });

        // 2. Page Sections (Modular section content for every page)
        Schema::create('page_sections', function (Blueprint $table) {
            $table->id();
            $table->string('page_slug')->index(); // home, about, founder, initiatives, events, gallery, donate, contact
            $table->string('section_key')->index(); // hero, impact, vision, volunteer, banner, etc.
            $table->string('badge')->nullable();
            $table->string('title')->nullable();
            $table->text('subtitle')->nullable();
            $table->longText('content')->nullable();
            $table->string('image_path')->nullable();
            $table->string('button_text')->nullable();
            $table->string('button_url')->nullable();
            $table->json('metadata')->nullable(); // structured attributes like counters, card items, etc.
            $table->integer('order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['page_slug', 'section_key']);
        });

        // 3. Initiatives
        Schema::create('initiatives', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('category')->nullable();
            $table->text('short_description')->nullable();
            $table->longText('full_description')->nullable();
            $table->string('image_path')->nullable();
            $table->string('target_beneficiaries')->nullable();
            $table->integer('order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 4. Events
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->date('event_date')->nullable();
            $table->string('event_time')->nullable();
            $table->string('location')->nullable();
            $table->longText('description')->nullable();
            $table->string('image_path')->nullable();
            $table->string('registration_url')->nullable();
            $table->string('status')->default('upcoming'); // upcoming, ongoing, completed
            $table->boolean('is_featured')->default(false);
            $table->timestamps();
        });

        // 5. Gallery Items
        Schema::create('gallery_items', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('category')->default('all'); // education, healthcare, food, empowerment, community, youth
            $table->string('image_path');
            $table->text('caption')->nullable();
            $table->integer('order')->default(0);
            $table->boolean('is_featured')->default(false);
            $table->timestamps();
        });

        // 6. Testimonials
        Schema::create('testimonials', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('role')->nullable();
            $table->text('quote');
            $table->string('avatar_path')->nullable();
            $table->integer('rating')->default(5);
            $table->integer('order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 7. Contact Messages
        Schema::create('contact_messages', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('phone')->nullable();
            $table->string('subject')->nullable();
            $table->longText('message');
            $table->boolean('is_read')->default(false);
            $table->text('admin_notes')->nullable();
            $table->timestamps();
        });

        // 8. Volunteer Submissions
        Schema::create('volunteer_submissions', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('phone');
            $table->string('interests')->nullable();
            $table->string('availability')->nullable();
            $table->longText('message')->nullable();
            $table->string('status')->default('pending'); // pending, contacted, approved, declined
            $table->text('admin_notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('volunteer_submissions');
        Schema::dropIfExists('contact_messages');
        Schema::dropIfExists('testimonials');
        Schema::dropIfExists('gallery_items');
        Schema::dropIfExists('events');
        Schema::dropIfExists('initiatives');
        Schema::dropIfExists('page_sections');
        Schema::dropIfExists('site_settings');
    }
};
