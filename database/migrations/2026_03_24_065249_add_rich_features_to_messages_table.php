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
        Schema::table('messages', function (Blueprint $table) {
            $table->boolean('is_deleted')->default(false)->after('is_read');
            $table->boolean('is_edited')->default(false)->after('is_deleted');
            $table->string('file_path')->nullable()->after('is_edited');
            $table->string('file_name')->nullable()->after('file_path');
            $table->string('file_type')->nullable()->after('file_name');
            $table->foreignId('forwarded_from')->nullable()->constrained('messages')->onDelete('set null')->after('file_type');
            $table->text('message')->nullable()->change(); // allowing empty text if a file is sent
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('messages', function (Blueprint $table) {
            $table->dropForeign(['forwarded_from']);
            $table->dropColumn(['is_deleted', 'is_edited', 'file_path', 'file_name', 'file_type', 'forwarded_from']);
            $table->text('message')->nullable(false)->change();
        });
    }
};
