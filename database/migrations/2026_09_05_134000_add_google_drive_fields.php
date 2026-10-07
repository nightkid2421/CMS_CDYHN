<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('staff')) {
            Schema::table('staff', function (Blueprint $table) {
                if (!Schema::hasColumn('staff', 'google_drive_folder_id')) {
                    $table->string('google_drive_folder_id', 100)->nullable()->after('note');
                }
                if (!Schema::hasColumn('staff', 'google_drive_folder_url')) {
                    $table->text('google_drive_folder_url')->nullable()->after('google_drive_folder_id');
                }
            });
        }

        if (Schema::hasTable('students')) {
            Schema::table('students', function (Blueprint $table) {
                if (!Schema::hasColumn('students', 'google_drive_folder_id')) {
                    $table->string('google_drive_folder_id', 100)->nullable()->after('note');
                }
                if (!Schema::hasColumn('students', 'google_drive_folder_url')) {
                    $table->text('google_drive_folder_url')->nullable()->after('google_drive_folder_id');
                }
            });
        }

        if (Schema::hasTable('attachments')) {
            Schema::table('attachments', function (Blueprint $table) {
                if (!Schema::hasColumn('attachments', 'drive_file_id')) {
                    $table->string('drive_file_id', 100)->nullable()->after('stored_path');
                }
                if (!Schema::hasColumn('attachments', 'drive_view_url')) {
                    $table->text('drive_view_url')->nullable()->after('drive_file_id');
                }
                if (!Schema::hasColumn('attachments', 'drive_download_url')) {
                    $table->text('drive_download_url')->nullable()->after('drive_view_url');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('staff')) {
            Schema::table('staff', function (Blueprint $table) {
                $table->dropColumn(['google_drive_folder_id', 'google_drive_folder_url']);
            });
        }

        if (Schema::hasTable('students')) {
            Schema::table('students', function (Blueprint $table) {
                $table->dropColumn(['google_drive_folder_id', 'google_drive_folder_url']);
            });
        }

        if (Schema::hasTable('attachments')) {
            Schema::table('attachments', function (Blueprint $table) {
                $table->dropColumn(['drive_file_id', 'drive_view_url', 'drive_download_url']);
            });
        }
    }
};
