<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SmsController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'campaign_name' => 'required|string|max:255',
            'sender_id' => 'required|string|max:255',
            'message' => 'required|string',
            'recipients' => 'required|integer',
            'recipients_list' => 'nullable|string',
            'schedule' => 'nullable|date',
        ]);

        try {
            DB::table('sms_campaigns')->insert([
                'campaign_name' => $request->campaign_name,
                'sender_id' => $request->sender_id,
                'message' => $request->message,
                'recipient_count' => $request->recipients,
                'recipients_list' => $request->recipients_list,
                'scheduled_at' => $request->schedule,
                'status' => 'sent',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Campaign saved successfully'
            ]);
        } catch (\Exception $e) {
            Log::error('SMS Campaign Save Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error saving campaign'
            ], 500);
        }
    }
}
