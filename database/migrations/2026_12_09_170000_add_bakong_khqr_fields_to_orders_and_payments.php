<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (!Schema::hasColumn('orders', 'khqr_md5')) {
                $table->string('khqr_md5', 64)->nullable()->index()->after('payment_reference');
            }
            if (!Schema::hasColumn('orders', 'khqr_string')) {
                $table->text('khqr_string')->nullable()->after('khqr_md5');
            }
            if (!Schema::hasColumn('orders', 'khqr_currency')) {
                $table->string('khqr_currency', 10)->nullable()->after('khqr_string');
            }
            if (!Schema::hasColumn('orders', 'khqr_amount')) {
                $table->decimal('khqr_amount', 12, 2)->nullable()->after('khqr_currency');
            }
            if (!Schema::hasColumn('orders', 'paid_at')) {
                $table->timestamp('paid_at')->nullable()->after('khqr_amount');
            }
        });

        Schema::table('payments', function (Blueprint $table) {
            if (!Schema::hasColumn('payments', 'khqr_md5')) {
                $table->string('khqr_md5', 64)->nullable()->index()->after('payment_reference');
            }
            if (!Schema::hasColumn('payments', 'bakong_hash')) {
                $table->string('bakong_hash', 128)->nullable()->after('khqr_md5');
            }
            if (!Schema::hasColumn('payments', 'paid_at')) {
                $table->timestamp('paid_at')->nullable()->after('bakong_hash');
            }
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $cols = array_filter(['khqr_md5', 'khqr_string', 'khqr_currency', 'khqr_amount', 'paid_at'], fn ($c) => Schema::hasColumn('orders', $c));
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });

        Schema::table('payments', function (Blueprint $table) {
            $cols = array_filter(['khqr_md5', 'bakong_hash', 'paid_at'], fn ($c) => Schema::hasColumn('payments', $c));
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};
