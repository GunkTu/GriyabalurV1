<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // The whole page content is one JSON document. A row is the working draft,
        // the live (published) version, or an older published version (archived).
        Schema::create('content_revisions', function (Blueprint $table) {
            $table->id();
            $table->string('status', 12)->index(); // draft | published | archived
            $table->unsignedInteger('version')->nullable(); // set when published
            $table->longText('data');
            $table->string('note', 255)->nullable();
            $table->unsignedInteger('edit_count')->default(0); // guards against overwriting someone else's save
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });

        Schema::create('media', function (Blueprint $table) {
            $table->id();
            $table->string('kind', 10)->default('image'); // image | video
            $table->string('source', 10)->default('upload'); // builtin | upload
            $table->string('path'); // public URL path, e.g. /uploads/abc.webp
            $table->string('original_name')->nullable();
            $table->string('mime', 60)->nullable();
            $table->unsignedBigInteger('size')->default(0);
            $table->unsignedInteger('width')->nullable();
            $table->unsignedInteger('height')->nullable();
            $table->string('alt_en')->nullable();
            $table->string('alt_id')->nullable();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamps();
        });

        // Settings that take effect immediately and are not versioned (maintenance, indexing).
        Schema::create('settings', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->text('value')->nullable();
            $table->timestamps();
        });

        Schema::create('content_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('action', 30); // edit add remove move hide image publish discard restore settings
            $table->string('target')->nullable();
            $table->string('summary', 500)->nullable();
            $table->unsignedInteger('version')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('content_logs');
        Schema::dropIfExists('settings');
        Schema::dropIfExists('media');
        Schema::dropIfExists('content_revisions');
    }
};
