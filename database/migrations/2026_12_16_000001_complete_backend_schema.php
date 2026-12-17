<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Columns the admin panel and frontend need that the original
     * ACIN tables migration did not include.
     */
    private function columns(): array
    {
        return [
        'users' => [
            'is_admin' => fn (Blueprint $t) => $t->boolean('is_admin')->default(false),
        ],
        'services' => [
            'icon' => fn (Blueprint $t) => $t->string('icon')->nullable(),
            'published' => fn (Blueprint $t) => $t->boolean('published')->default(true),
            'sort_order' => fn (Blueprint $t) => $t->integer('sort_order')->default(0),
        ],
        'sectors' => [
            'icon' => fn (Blueprint $t) => $t->string('icon')->nullable(),
            'published' => fn (Blueprint $t) => $t->boolean('published')->default(true),
            'sort_order' => fn (Blueprint $t) => $t->integer('sort_order')->default(0),
        ],
        'team_members' => [
            'published' => fn (Blueprint $t) => $t->boolean('published')->default(true),
            'sort_order' => fn (Blueprint $t) => $t->integer('sort_order')->default(0),
        ],
        'clients' => [
            'description' => fn (Blueprint $t) => $t->text('description')->nullable(),
            'published' => fn (Blueprint $t) => $t->boolean('published')->default(true),
            'sort_order' => fn (Blueprint $t) => $t->integer('sort_order')->default(0),
        ],
        'projects' => [
            'sort_order' => fn (Blueprint $t) => $t->integer('sort_order')->default(0),
        ],
        'publications' => [
            'sort_order' => fn (Blueprint $t) => $t->integer('sort_order')->default(0),
        ],
        'news' => [
            'excerpt' => fn (Blueprint $t) => $t->text('excerpt')->nullable(),
            'published_at' => fn (Blueprint $t) => $t->timestamp('published_at')->nullable(),
        ],
        'events' => [
            'published' => fn (Blueprint $t) => $t->boolean('published')->default(true),
        ],
        'gallery_images' => [
            'published' => fn (Blueprint $t) => $t->boolean('published')->default(true),
            'sort_order' => fn (Blueprint $t) => $t->integer('sort_order')->default(0),
        ],
        'inquiries' => [
            'organization' => fn (Blueprint $t) => $t->string('organization')->nullable(),
            'phone' => fn (Blueprint $t) => $t->string('phone')->nullable(),
            'country' => fn (Blueprint $t) => $t->string('country')->nullable(),
            'service' => fn (Blueprint $t) => $t->string('service')->nullable(),
            'reference_number' => fn (Blueprint $t) => $t->string('reference_number')->nullable()->unique(),
            'status' => fn (Blueprint $t) => $t->string('status')->default('new'),
        ],
        ];
    }

    public function up(): void
    {
        foreach ($this->columns() as $table => $columns) {
            foreach ($columns as $column => $definition) {
                if (! Schema::hasColumn($table, $column)) {
                    Schema::table($table, fn (Blueprint $t) => $definition($t));
                }
            }
        }
    }

    public function down(): void
    {
        foreach ($this->columns() as $table => $columns) {
            foreach (array_keys($columns) as $column) {
                if (Schema::hasColumn($table, $column)) {
                    Schema::table($table, fn (Blueprint $t) => $t->dropColumn($column));
                }
            }
        }
    }
};
