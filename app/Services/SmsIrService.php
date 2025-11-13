<?php

namespace App\Services;

use App\Models\Setting;
use App\Models\SMS;
use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SmsIrService
{
    protected $username;
    protected $apiKey;
    protected $lineNumber;

    public function __construct()
    {
        $this->username = env('SMSIR_USERNAME');
        $this->apiKey = env('SMSIR_API_KEY');
        $this->lineNumber = env('SMSIR_LINE_NUMBER');

        if (!$this->username || !$this->apiKey || !$this->lineNumber) {
            throw new \Exception("SMS.ir credentials are not configured.");
        }
    }

    /**
     * Send an OTP using SMS.ir.
     *
     * @param string $mobile The recipient's mobile number.
     * @param string $otp The OTP to send.
     * @return array The API response.
     * @throws \Exception If the API call fails.
     */
    public function sendOtp(string $mobile, string $otp): array
    {
        try {
            // Format the message
            $message = "کد ورود شما\n\ncode : {$otp}\آوانید";

            // Make the API request
            $response = Http::get('https://api.sms.ir/v1/send', [
                'username' => $this->username,
                'password' => $this->apiKey,
                'line' => $this->lineNumber,
                'mobile' => $mobile,
                'text' => $message,
            ]);

            $result = $response->json();

            // Log the API response
            Log::info("SMS.ir API response for {$mobile}: " . json_encode($result));

            // Check if the request was successful
            if ($response->successful() && isset($result['status']) && $result['status'] === 1) {
                Log::info("OTP sent successfully to {$mobile} via SMS.ir.");
                return $result;
            } else {
                $errorMessage = $result['message'] ?? 'Unknown error';
                Log::error("SMS.ir API error sending OTP to {$mobile}: " . $errorMessage);
                throw new \Exception("SMS.ir API error: {$errorMessage}");
            }

        } catch (\Exception $e) {
            Log::error("Exception sending OTP via SMS.ir to {$mobile}: " . $e->getMessage());
            throw new \Exception("Failed to send OTP: " . $e->getMessage());
        }
    }

    /**
     * Send a birthday SMS to a user.
     *
     * @param User $user The user to send the birthday SMS to.
     * @return SMS|null The SMS record or null if not sent.
     */
    public function sendBirthdaySMS(User $user): ?SMS
    {
        $birthday_sms_enabled = (bool) Setting::where('key', 'birthday_sms_enabled')->value('value') ?? true;

        if (empty($user->phone)) {
            Log::info('User has no phone number', ['user_id' => $user->id]);
            return null;
        }

        // Create SMS record
        $sms = SMS::create([
            'user_id' => $user->id,
            'phone_number' => $user->phone,
            'message' => $this->getBirthdayMessage($user),
            'type' => 'birthday',
        ]);

        // Only send if feature is enabled
        if ($birthday_sms_enabled === 'true') {
            $this->send($sms);
        } else {
            $sms->update([
                'response' => 'Feature disabled in settings',
            ]);
        }

        return $sms;
    }

    /**
     * Send the SMS using the SMS.ir service.
     *
     * @param SMS $sms The SMS record to send.
     * @return SMS The updated SMS record.
     */
    public function send(SMS $sms): SMS
    {
        try {
            $response = Http::get('https://api.sms.ir/v1/send', [
                'username' => $this->username,
                'password' => $this->apiKey,
                'line' => $this->lineNumber,
                'mobile' => $sms->phone_number,
                'text' => $sms->message,
            ]);

            $responseData = $response->json();

            // Log the response
            Log::info('SMS.ir send response', [
                'sms_id' => $sms->id,
                'response' => $responseData,
            ]);

            // Update SMS record with response
            $sms->update([
                'response' => json_encode($responseData),
            ]);

            // Check if successful
            if ($response->successful() && isset($responseData['status']) && $responseData['status'] === 1) {
                Log::info('SMS sent successfully via SMS.ir', [
                    'sms_id' => $sms->id,
                    'message_id' => $responseData['data']['messageId'] ?? null,
                ]);
            } else {
                Log::warning('SMS.ir returned non-success status', [
                    'sms_id' => $sms->id,
                    'status' => $responseData['status'] ?? null,
                    'message' => $responseData['message'] ?? null,
                ]);
            }

        } catch (\Exception $e) {
            Log::error('Failed to send SMS via SMS.ir', [
                'sms_id' => $sms->id,
                'error' => $e->getMessage(),
            ]);

            $sms->update([
                'response' => $e->getMessage(),
            ]);
        }

        return $sms;
    }

    /**
     * Get a personalized birthday message for the user.
     *
     * @param User $user The user to generate the message for.
     * @return string The formatted birthday message.
     */
    private function getBirthdayMessage(User $user): string
    {
        $template = Setting::where('key', 'birthday_sms_template')
            ->value('value')
            ?? 'تولدت مبارک {{name}}! روزی پر از شادی برایت آرزومندیم.';

        return str_replace('{{name}}', $user->name, $template);
    }

    /**
     * Send a custom SMS message.
     *
     * @param string $mobile The recipient's mobile number.
     * @param string $message The message to send.
     * @return array The API response.
     * @throws \Exception If the API call fails.
     */
    public function sendMessage(string $mobile, string $message): array
    {
        try {
            $response = Http::get('https://api.sms.ir/v1/send', [
                'username' => $this->username,
                'password' => $this->apiKey,
                'line' => $this->lineNumber,
                'mobile' => $mobile,
                'text' => $message,
            ]);

            $result = $response->json();

            Log::info("SMS.ir API response for {$mobile}: " . json_encode($result));

            if ($response->successful() && isset($result['status']) && $result['status'] === 1) {
                Log::info("Message sent successfully to {$mobile} via SMS.ir.");
                return $result;
            } else {
                $errorMessage = $result['message'] ?? 'Unknown error';
                Log::error("SMS.ir API error sending message to {$mobile}: " . $errorMessage);
                throw new \Exception("SMS.ir API error: {$errorMessage}");
            }

        } catch (\Exception $e) {
            Log::error("Exception sending message via SMS.ir to {$mobile}: " . $e->getMessage());
            throw new \Exception("Failed to send message: " . $e->getMessage());
        }
    }
}
