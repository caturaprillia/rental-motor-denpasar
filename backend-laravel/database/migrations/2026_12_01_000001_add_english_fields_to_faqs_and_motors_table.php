<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('faqs', function (Blueprint $table) {
            if (!Schema::hasColumn('faqs', 'question_en')) {
                $table->string('question_en')->nullable()->after('question');
            }
            if (!Schema::hasColumn('faqs', 'answer_en')) {
                $table->text('answer_en')->nullable()->after('answer');
            }
        });

        Schema::table('motors', function (Blueprint $table) {
            if (!Schema::hasColumn('motors', 'description_en')) {
                $table->text('description_en')->nullable()->after('description');
            }
        });
    }

    public function down(): void
    {
        Schema::table('faqs', function (Blueprint $table) {
            $table->dropColumn(['question_en', 'answer_en']);
        });

        Schema::table('motors', function (Blueprint $table) {
            $table->dropColumn('description_en');
        });
    }
};
