<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up()
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->integer('cash_received')->nullable()->after('total_price');
            $table->integer('change_amount')->nullable()->after('cash_received');
        });
    }

    
    public function down()
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropColumn(['cash_received', 'change_amount']);
        });
    }
};
