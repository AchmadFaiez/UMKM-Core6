<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('shops', function (Blueprint $table) {
            // Menambahkan kolom bg_color dengan nilai default putih (#ffffff)
            $table->string('bg_color')->default('#ffffff')->after('slug');
        });
    }

    public function down()
    {
        Schema::table('shops', function (Blueprint $table) {
            // Menghapus kolom jika sewaktu-waktu di-rollback
            $table->dropColumn('bg_color');
        });
    }
};
