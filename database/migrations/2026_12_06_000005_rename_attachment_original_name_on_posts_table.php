<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('posts', 'attachment_original_name') && ! Schema::hasColumn('posts', 'attachment_name')) {
            Schema::table('posts', function (Blueprint $table): void {
                $table->renameColumn('attachment_original_name', 'attachment_name');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('posts', 'attachment_name') && ! Schema::hasColumn('posts', 'attachment_original_name')) {
            Schema::table('posts', function (Blueprint $table): void {
                $table->renameColumn('attachment_name', 'attachment_original_name');
            });
        }
    }
};
