<?php

namespace App\Services\Payment;

/** Immutable result returned by every gateway. */
final class PaymentResult
{
    public const COMPLETED = 'completed'; // order confirmed (paid or pay-later)
    public const REDIRECT = 'redirect';   // send the customer to the provider
    public const FAILED = 'failed';

    private function __construct(
        public readonly string $status,
        public readonly bool $paid = false,
        public readonly ?string $redirectUrl = null,
        public readonly ?string $transactionId = null,
        public readonly ?string $message = null,
    ) {
    }

    public static function completed(bool $paid, ?string $transactionId = null): self
    {
        return new self(self::COMPLETED, $paid, null, $transactionId);
    }

    public static function redirect(string $url, ?string $transactionId = null): self
    {
        return new self(self::REDIRECT, false, $url, $transactionId);
    }

    public static function failed(string $message): self
    {
        return new self(self::FAILED, false, null, null, $message);
    }

    public function isCompleted(): bool
    {
        return $this->status === self::COMPLETED;
    }

    public function isRedirect(): bool
    {
        return $this->status === self::REDIRECT;
    }
}
