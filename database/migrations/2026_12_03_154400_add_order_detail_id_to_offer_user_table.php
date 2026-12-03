<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AddOrderDetailIdToOfferUserTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasTable('offer_user')) {
            DB::statement("ALTER TABLE offer_user MODIFY user_id BIGINT UNSIGNED NULL");

            Schema::table('offer_user', function (Blueprint $table) {
                if (!Schema::hasColumn('offer_user', 'guest_user_id')) {
                    $table->unsignedBigInteger('guest_user_id')->nullable()->after('user_id')->index();
                }
                if (!Schema::hasColumn('offer_user', 'order_detail_id')) {
                    $table->unsignedBigInteger('order_detail_id')->nullable()->after('order_id')->index();
                }

                $table->index(['offer_id', 'user_id'], 'offer_user_offer_user_idx');
                $table->index(['order_id', 'order_detail_id'], 'offer_user_order_detail_idx');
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
        if (Schema::hasTable('offer_user')) {
            Schema::table('offer_user', function (Blueprint $table) {
                $table->dropIndex('offer_user_offer_user_idx');
                $table->dropIndex('offer_user_order_detail_idx');
                if (Schema::hasColumn('offer_user', 'guest_user_id')) {
                    $table->dropColumn('guest_user_id');
                }
                if (Schema::hasColumn('offer_user', 'order_detail_id')) {
                    $table->dropColumn('order_detail_id');
                }
            });
        }
    }
}
