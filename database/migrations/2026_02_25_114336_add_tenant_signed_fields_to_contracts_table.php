<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('contracts', 'tenant_signed_at')) {
            Schema::table('contracts', function (Blueprint $table) {
                $table->timestamp('tenant_signed_at')->nullable()->after('contract_file');
            });
        }

        if (!Schema::hasColumn('contracts', 'tenant_signed_name')) {
            Schema::table('contracts', function (Blueprint $table) {
                $table->string('tenant_signed_name', 120)->nullable()->after('tenant_signed_at');
            });
        }
    }

    public function down(): void
    {
        Schema::table('contracts', function (Blueprint $table) {
            if (Schema::hasColumn('contracts', 'tenant_signed_name')) {
                $table->dropColumn('tenant_signed_name');
            }

            if (Schema::hasColumn('contracts', 'tenant_signed_at')) {
                $table->dropColumn('tenant_signed_at');
            }
        });
    }
};