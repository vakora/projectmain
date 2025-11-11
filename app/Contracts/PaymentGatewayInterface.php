<?php

declare(strict_types=1);

namespace App\Contracts;

/**
 * Payment Gateway Service Interface
 *
 * All payment gateway services must implement this interface
 */
interface PaymentGatewayInterface
{
    /**
     * Get unique provider key (e.g., 'zarinpal', 'digipay', 'azki_installment')
     */
    public function getProviderKey(): string;

    /**
     * Get provider display name (Persian)
     */
    public function getProviderName(): string;

    /**
     * Get provider logo URL
     */
    public function getProviderLogo(): ?string;

    /**
     * Get required configuration fields for this provider
     *
     * @return array Example: ['merchant_id' => 'required', 'api_key' => 'required']
     */
    public function getRequiredConfig(): array;

    /**
     * Start a payment transaction
     *
     * @param array $data Payment data including:
     *   - amount: int (in Rials)
     *   - order_id: int
     *   - callback_url: string
     *   - customer_phone: string|null
     *   - customer_email: string|null
     *   - description: string|null
     *
     * @return array Response containing:
     *   - success: bool
     *   - payment_url: string|null (redirect URL)
     *   - authority: string|null (transaction reference)
     *   - message: string|null
     *   - errors: array|null
     */
    public function startPayment(array $data): array;

    /**
     * Verify a payment transaction
     *
     * @param array $data Verification data including:
     *   - authority: string (transaction reference)
     *   - status: string|null (from callback)
     *
     * @return array Response containing:
     *   - success: bool
     *   - reference_id: string|null (bank reference number)
     *   - card_pan: string|null (masked card number)
     *   - message: string|null
     *   - errors: array|null
     */
    public function verifyPayment(array $data): array;

    /**
     * Check if this provider supports installment payments
     */
    public function supportsInstallment(): bool;

    /**
     * Get installment plans (if supported)
     *
     * @return array|null Array of installment plans or null if not supported
     */
    public function getInstallmentPlans(): ?array;
}
