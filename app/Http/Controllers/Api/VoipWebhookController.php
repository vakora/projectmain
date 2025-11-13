<?php

namespace App\Http\Controllers\Api;

use App\Events\IncomingCallReceived;
use App\Http\Controllers\Controller;
use App\Models\CallLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;

class VoipWebhookController extends Controller
{
    /**
     * دریافت وضعیت تماس از VoIP (Pop-up در CRM)
     * POST /api/voip/incoming-call
     */
    public function incomingCall(Request $request)
    {
        try {
            $validated = $request->validate([
                'customernum' => 'required|string',
                'ext' => 'required|string',
                'kind' => 'required|in:in,out',
                'uid' => 'required|string',
                'line' => 'nullable|string',
            ]);

            Log::info('📞 VoIP Incoming Call', $validated);

            $activeCallsKeys = Cache::get('active_call_keys', []);
            $activeCallsKeys[] = "active_call_{$validated['ext']}";
            Cache::put('active_call_keys', array_unique($activeCallsKeys), now()->addMinutes(10));

            // پیدا کردن کاربر
            $phone = ltrim($validated['customernum'], '0');
            $user = User::where('phone', 'LIKE', '%' . $phone)
                ->orWhere('phone', 'LIKE', '%' . $validated['customernum'])
                ->first();

            // ایجاد یا به‌روزرسانی CallLog
            $callLog = CallLog::updateOrCreate(
                ['uid' => $validated['uid']],
                [
                    'customer_number' => $validated['customernum'],
                    'extension' => $validated['ext'],
                    'kind' => $validated['kind'],
                    'line' => $validated['line'] ?? null,
                    'user_id' => $user?->id,
                    'caller_name' => $user?->name ?? null,
                    'status' => 'ringing',
                ]
            );

            // ذخیره در Cache

            Cache::put(
                "active_call_{$validated['ext']}",
                [
                    'call_log_id' => $callLog->id,
                    'user_id' => $user?->id,
                    'customer_number' => $validated['customernum'],
                    'extension' => $validated['ext'],
                    'kind' => $validated['kind'],
                    'uid' => $validated['uid'],
                    'timestamp' => now()->toIso8601String(),
                ],
                now()->addMinutes(10)
            );

            // 🔥 ارسال Event برای نوتیفیکیشن به ادمین‌ها
            event(new IncomingCallReceived($callLog, $user));

            if ($user) {
                return response()->json([
                    'success' => true,
                    'message' => 'تماس ثبت و نوتیفیکیشن ارسال شد',
                    'data' => [
                        'call_log_id' => $callLog->id,
                        'user_found' => true,
                        'user' => [
                            'id' => $user->id,
                            'name' => $user->name,
                            'phone' => $user->phone,
                        ],
                    ],
                ], 200);
            }

            return response()->json([
                'success' => true,
                'message' => 'تماس ثبت شد (کاربر ناشناس)',
                'data' => [
                    'call_log_id' => $callLog->id,
                    'user_found' => false,
                ],
            ], 200);
        } catch (\Exception $e) {
            Log::error('❌ VoIP Webhook Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'خطا در ثبت تماس',
            ], 500);
        }
    }

    /**
     * دریافت گزارش تماس پس از اتمام
     * POST /api/voip/call-report
     */
    public function callReport(Request $request)
    {
        try {
            $validated = $request->validate([
                'uid' => 'required|string',
                'status' => 'nullable|string',
                'duration' => 'nullable|integer',
                'recording_url' => 'nullable|url',
            ]);

            $callLog = CallLog::where('uid', $validated['uid'])->first();

            if (!$callLog) {
                return response()->json([
                    'success' => false,
                    'message' => 'تماس یافت نشد',
                ], 404);
            }

            // به‌روزرسانی وضعیت تماس
            $callLog->update([
                'status' => $validated['status'] ?? 'answered',
                'duration' => $validated['duration'] ?? null,
                'recording_file' => $validated['recording_url'] ?? null,
                'ended_at' => now(),
            ]);

            // پاک کردن از Cache
            Cache::forget("active_call_{$callLog->extension}");

            Log::info('📊 Call Report Updated', ['uid' => $validated['uid']]);

            return response()->json([
                'success' => true,
                'message' => 'گزارش تماس به‌روزرسانی شد',
            ], 200);
        } catch (\Exception $e) {
            Log::error('❌ Call Report Error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'خطا در به‌روزرسانی گزارش',
            ], 500);
        }
    }

    /**
     * دریافت تماس فعال برای داخلی خاص
     * GET /api/voip/active-call/{extension}
     */
    public function getActiveCall(string $extension)
    {
        $activeCall = Cache::get("active_call_{$extension}");

        if (!$activeCall) {
            return response()->json([
                'success' => false,
                'message' => 'تماس فعالی یافت نشد',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $activeCall,
        ], 200);
    }
}
