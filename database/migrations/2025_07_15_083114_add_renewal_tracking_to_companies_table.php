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
    Schema::table('companies', function (Blueprint $table) {
        $table->enum('renewal_stage', ['none','first','second','final'])
              ->default('none')
              ->after('paid_up_year');
        $table->timestamp('renewal_notice_sent_at')->nullable()->after('renewal_stage');
    });
}

public function down()
{
    Schema::table('companies', function (Blueprint $table) {
        $table->dropColumn(['renewal_stage', 'renewal_notice_sent_at']);
    });
}
};
