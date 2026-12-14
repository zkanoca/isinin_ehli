<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('customer')->index()->after('email');
            $table->boolean('is_admin')->default(false)->after('role');
            $table->string('slug')->nullable()->unique()->after('name');
            $table->string('headline')->nullable()->after('slug');
            $table->text('bio')->nullable()->after('headline');
            $table->string('avatar_path')->nullable()->after('bio');
            $table->string('city')->nullable()->index()->after('avatar_path');
            $table->string('district')->nullable()->after('city');
            $table->string('phone', 30)->nullable()->after('district');
            $table->string('whatsapp', 30)->nullable()->after('phone');
            $table->string('website')->nullable()->after('whatsapp');
            $table->boolean('is_listed')->default(true)->after('website');
            $table->boolean('serves_remotely')->default(false)->after('is_listed');
            $table->boolean('show_email')->default(true)->after('serves_remotely');
            $table->boolean('show_phone')->default(true)->after('show_email');
            $table->boolean('show_whatsapp')->default(true)->after('show_phone');
            $table->text('search_index')->nullable()->after('show_whatsapp');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'role', 'is_admin', 'slug', 'headline', 'bio', 'avatar_path', 'city', 'district',
                'phone', 'whatsapp', 'website', 'is_listed', 'serves_remotely', 'show_email',
                'show_phone', 'show_whatsapp', 'search_index',
            ]);
        });
    }
};
