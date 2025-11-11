<?php

declare(strict_types=1);

namespace App\Services\Payment;

use App\Contracts\PaymentGatewayInterface;
use Illuminate\Support\Facades\File;

/**
 * Payment Gateway Factory
 *
 * Dynamically loads and creates payment gateway service instances
 */
class PaymentGatewayFactory
{
    protected array $providers = [];

    public function __construct()
    {
        $this->discoverProviders();
    }

    /**
     * Create a payment gateway instance
     */
    public function make(string $provider, array $config = []): PaymentGatewayInterface
    {
        if (!isset($this->providers[$provider])) {
            throw new \InvalidArgumentException("Payment provider '{$provider}' not found");
        }

        $className = $this->providers[$provider];

        return new $className($config);
    }

    /**
     * Get all available providers
     */
    public function getAvailableProviders(): array
    {
        $providers = [];

        foreach ($this->providers as $key => $className) {
            try {
                $instance = new $className([]);
                $providers[$key] = $instance->getProviderName();
            } catch (\Exception $e) {
                continue;
            }
        }

        return $providers;
    }

    /**
     * Discover all payment gateway services
     */
    protected function discoverProviders(): void
    {
        $servicesPath = app_path('Services/Payment');

        if (!is_dir($servicesPath)) {
            return;
        }

        $files = File::glob($servicesPath . '/*Gateway.php');

        foreach ($files as $file) {
            $className = 'App\\Services\\Payment\\' . basename($file, '.php');

            if (class_exists($className)) {
                try {
                    $instance = new $className([]);

                    if ($instance instanceof PaymentGatewayInterface) {
                        $this->providers[$instance->getProviderKey()] = $className;
                    }
                } catch (\Exception $e) {
                    continue;
                }
            }
        }
    }
}
