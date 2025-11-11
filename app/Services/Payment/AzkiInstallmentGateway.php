<?php

declare(strict_types=1);

namespace App\Services\Payment;

use App\Contracts\PaymentGatewayInterface;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Azki Installment Payment Gateway
 * درگاه پرداخت اقساطی ازکی
 *
 * This is a test implementation for Azki's installment payment system
 */
class AzkiInstallmentGateway implements PaymentGatewayInterface
{
    protected array $config;
    protected string $baseUrl = 'https://api.azki.com/payment'; // Hypothetical URL

    public function __construct(array $config = [])
    {
        $this->config = $config;
    }

    public function getProviderKey(): string
    {
        return 'azki_installment';
    }

    public function getProviderName(): string
    {
        return 'درگاه پرداخت اقساطی ازکی';
    }

    public function getProviderLogo(): ?string
    {
        return asset('images/payment-providers/azki.png');
    }

    public function getRequiredConfig(): array
    {
        return [
            'merchant_id' => [
                'label' => 'شناسه پذیرنده',
                'type' => 'text',
                'required' => true,
                'placeholder' => 'MERCHANT-XXXX-XXXX',
            ],
            'api_key' => [
                'label' => 'کلید API',
                'type' => 'password',
                'required' => true,
                'placeholder' => 'xxxxxxxxxxxxxxxxxxxx',
            ],
            'terminal_id' => [
                'label' => 'شناسه ترمینال',
                'type' => 'text',
                'required' => false,
                'placeholder' => 'TERMINAL-XXX',
            ],
            'max_installments' => [
                'label' => 'حداکثر تعداد اقساط',
                'type' => 'number',
                'required' => false,
                'default' => 12,
                'min' => 3,
                'max' => 24,
            ],
        ];
    }

    public function supportsInstallment(): bool
    {
        return true;
    }

    public function getInstallmentPlans(): ?array
    {
        $maxInstallments = $this->config['max_installments'] ?? 12;

        $plans = [];
        foreach ([3, 6, 9, 12, 18, 24] as $months) {
            if ($months <= $maxInstallments) {
                $plans[] = [
                    'months' => $months,
                    'label' => "{$months} قسط ماهانه",
                    'interest_rate' => $this->calculateInterestRate($months),
                ];
            }
        }

        return $plans;
    }

    public function startPayment(array $data): array
    {
        try {
            // Validate required data
            $this->validatePaymentData($data);

            // Prepare request data
            $requestData = [
                'merchant_id' => $this->config['merchant_id'] ?? null,
                'amount' => $data['amount'], // in Rials
                'order_id' => $data['order_id'],
                'callback_url' => $data['callback_url'],
                'description' => $data['description'] ?? "سفارش #{$data['order_id']}",
                'customer' => [
                    'phone' => $data['customer_phone'] ?? null,
                    'email' => $data['customer_email'] ?? null,
                ],
                'installment' => [
                    'enabled' => true,
                    'months' => $data['installment_months'] ?? null,
                ],
            ];

            // Send request to Azki API
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . ($this->config['api_key'] ?? ''),
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
            ])->post("{$this->baseUrl}/start", $requestData);

            if ($response->successful()) {
                $result = $response->json();

                return [
                    'success' => true,
                    'payment_url' => $result['data']['payment_url'] ?? null,
                    'authority' => $result['data']['authority'] ?? null,
                    'message' => 'پرداخت با موفقیت آغاز شد',
                ];
            }

            // Handle API error
            return [
                'success' => false,
                'payment_url' => null,
                'authority' => null,
                'message' => 'خطا در برقراری ارتباط با درگاه پرداخت',
                'errors' => $response->json()['errors'] ?? [],
            ];

        } catch (\Exception $e) {
            Log::error('Azki Payment Error (Start): ' . $e->getMessage(), [
                'data' => $data,
                'trace' => $e->getTraceAsString(),
            ]);

            return [
                'success' => false,
                'payment_url' => null,
                'authority' => null,
                'message' => 'خطای سیستمی: ' . $e->getMessage(),
                'errors' => [$e->getMessage()],
            ];
        }
    }

    public function verifyPayment(array $data): array
    {
        try {
            // Validate required data
            if (empty($data['authority'])) {
                throw new \InvalidArgumentException('Authority is required for verification');
            }

            // Prepare verification request
            $requestData = [
                'merchant_id' => $this->config['merchant_id'] ?? null,
                'authority' => $data['authority'],
                'status' => $data['status'] ?? null,
            ];

            // Send verification request
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . ($this->config['api_key'] ?? ''),
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
            ])->post("{$this->baseUrl}/verify", $requestData);

            if ($response->successful()) {
                $result = $response->json();

                return [
                    'success' => true,
                    'reference_id' => $result['data']['reference_id'] ?? null,
                    'card_pan' => $result['data']['card_pan'] ?? null,
                    'installment_details' => $result['data']['installment'] ?? null,
                    'message' => 'پرداخت با موفقیت تایید شد',
                ];
            }

            return [
                'success' => false,
                'reference_id' => null,
                'card_pan' => null,
                'message' => 'تایید پرداخت ناموفق بود',
                'errors' => $response->json()['errors'] ?? [],
            ];

        } catch (\Exception $e) {
            Log::error('Azki Payment Error (Verify): ' . $e->getMessage(), [
                'data' => $data,
                'trace' => $e->getTraceAsString(),
            ]);

            return [
                'success' => false,
                'reference_id' => null,
                'card_pan' => null,
                'message' => 'خطای سیستمی: ' . $e->getMessage(),
                'errors' => [$e->getMessage()],
            ];
        }
    }

    // ========================================
    // HELPER METHODS
    // ========================================

    protected function validatePaymentData(array $data): void
    {
        $required = ['amount', 'order_id', 'callback_url'];

        foreach ($required as $field) {
            if (empty($data[$field])) {
                throw new \InvalidArgumentException("Field '{$field}' is required");
            }
        }

        if ($data['amount'] < 10000) {
            throw new \InvalidArgumentException('Amount must be at least 10,000 Rials');
        }
    }

    protected function calculateInterestRate(int $months): float
    {
        // Simple interest rate calculation (example)
        $rates = [
            3 => 2.5,
            6 => 5.0,
            9 => 7.5,
            12 => 10.0,
            18 => 15.0,
            24 => 20.0,
        ];

        return $rates[$months] ?? 10.0;
    }
}
