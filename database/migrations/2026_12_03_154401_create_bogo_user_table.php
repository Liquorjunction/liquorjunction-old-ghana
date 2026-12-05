<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBogoUserTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('bogo_user')) {
            Schema::create('bogo_user', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id')->nullable()->index();
                $table->unsignedBigInteger('guest_user_id')->nullable()->index();
                $table->unsignedBigInteger('bogo_id')->index();
                $table->unsignedBigInteger('order_id')->index();
                $table->unsignedBigInteger('order_detail_id')->nullable()->index();
                $table->integer('usage_count')->default(1);
                $table->timestamps();

                $table->index(['bogo_id', 'user_id'], 'bogo_user_bogo_user_idx');
                $table->index(['order_id', 'order_detail_id'], 'bogo_user_order_detail_idx');
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('bogo_user');
    }
}
