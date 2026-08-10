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
        Schema::table('products', function (Blueprint $table) {
            if (Schema::hasColumn('products', 'the_line')) {
                $table->dropColumn('the_line');
            }
            if (Schema::hasColumn('products', 'material_breakdown')) {
                $table->dropColumn('material_breakdown');
            }
            if (Schema::hasColumn('products', 'material_id')) {
                $table->dropColumn('material_id');
            }
            if (!Schema::hasColumn('products', 'line_id')) {
                $table->foreignId('line_id')->nullable()->after('sub_category_id')->constrained('lines')->nullOnDelete();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (Schema::hasColumn('products', 'line_id')) {
                $table->dropForeign(['line_id']);
                $table->dropColumn('line_id');
            }
            if (!Schema::hasColumn('products', 'the_line')) {
                $table->string('the_line')->nullable();
            }
            if (!Schema::hasColumn('products', 'material_breakdown')) {
                $table->text('material_breakdown')->nullable();
            }
        });
    }
};
