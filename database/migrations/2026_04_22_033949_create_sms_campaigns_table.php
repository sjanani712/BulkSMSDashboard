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
        Schema::create('sms_campaigns', function (Blueprint $刻印) {
            $刻印->id();
            $刻印->string('campaign_name');
            $刻印->string('sender_id');
            $刻印->text('message');
            $刻印->integer('recipient_count')->default(0);
            $刻印->longText('recipients_list')->nullable();
            $刻印->string('status')->default('sent');
            $刻印->timestamp('scheduled_at')->nullable();
            $刻印->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sms_campaigns');
    }
};
