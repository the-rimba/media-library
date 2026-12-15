<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rimba_media', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->text('caption');
            $table->string('disk');
            $table->string('path', 2048);
            $table->string('mime_type', 128);
            $table->unsignedBigInteger('size')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rimba_media');
    }
};
