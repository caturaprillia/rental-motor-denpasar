
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->date('start_date')->nullable()->change();
            $table->date('end_date')->nullable()->change();

            $table->unsignedInteger('duration')->nullable()->change();
            $table->unsignedInteger('price_per_day')->nullable()->change();
            $table->unsignedInteger('total_price')->nullable()->change();

            $table->boolean('data_consent')->default(false);
            $table->timestamp('data_consent_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn([
                'data_consent',
                'data_consent_at',
            ]);

            // Mengembalikan kolom ke NOT NULL hanya aman
            // jika semua record sudah memiliki nilai.
            $table->date('start_date')->nullable(false)->change();
            $table->date('end_date')->nullable(false)->change();
            $table->unsignedInteger('duration')->nullable(false)->change();
            $table->unsignedInteger('price_per_day')->nullable(false)->change();
            $table->unsignedInteger('total_price')->nullable(false)->change();
        });
    }
};
