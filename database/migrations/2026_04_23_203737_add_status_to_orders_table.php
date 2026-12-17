<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddStatusToOrdersTable extends Migration
{
    // La colonne "status" existe déjà dans create_orders_table : sans ce test,
    // "php artisan migrate" plante avec "Duplicate column name 'status'".
    public function up()
    {
        if (!Schema::hasColumn('orders', 'status')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->string('status')->default('en attente')->after('total_price');
            });
        }
    }

    public function down()
    {
        // rien : la colonne appartient à create_orders_table
    }
}
