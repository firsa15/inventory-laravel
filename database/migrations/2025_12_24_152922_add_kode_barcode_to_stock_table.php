
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('stock', function (Blueprint $table) {
            $table->string('kode_barcode', 50)->nullable()->after('kode')->unique();
        });
    }

    public function down()
    {
        Schema::table('stock', function (Blueprint $table) {
            $table->dropColumn('kode_barcode');
        });
    }
};
