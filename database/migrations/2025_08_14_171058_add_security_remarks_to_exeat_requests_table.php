<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('exeat_requests', function (Blueprint $table) {
            $table->enum('security_status', ['ontime', 'overstay'])->nullable()->after('status');
            $table->text('security_remarks')->nullable()->after('security_status');
            $table->foreignId('security_officer_id')->nullable()->constrained('users')->onDelete('set null')->after('security_remarks');
            $table->dateTime('security_updated_at')->nullable()->after('security_officer_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('exeat_requests', function (Blueprint $table) {
            $table->dropColumn(['security_status', 'security_remarks', 'security_officer_id', 'security_updated_at']);
        });
    }
};
