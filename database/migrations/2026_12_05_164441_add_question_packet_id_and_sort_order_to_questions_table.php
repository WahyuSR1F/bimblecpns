<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('questions', function (Blueprint $table): void {
            $table->foreignId('question_packet_id')->nullable()->after('id')->constrained('question_packets')->nullOnDelete();
            $table->unsignedInteger('sort_order')->default(0)->after('question_packet_id');
        });

        // Migrate existing pivot data (first packet per question).
        if (Schema::hasTable('question_question_packet')) {
            $rows = DB::table('question_question_packet')
                ->select('question_id', 'question_packet_id', 'sort_order')
                ->orderBy('id')
                ->get();

            $seen = [];
            foreach ($rows as $row) {
                if (isset($seen[$row->question_id])) {
                    continue;
                }
                $seen[$row->question_id] = true;

                DB::table('questions')
                    ->where('id', $row->question_id)
                    ->update([
                        'question_packet_id' => $row->question_packet_id,
                        'sort_order' => (int) ($row->sort_order ?? 0),
                    ]);
            }
        }
    }

    public function down(): void
    {
        Schema::table('questions', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('question_packet_id');
            $table->dropColumn('sort_order');
        });
    }
};
