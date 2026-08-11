<?php

namespace App\Traits;

trait HasWallet
{
    /**
     * Get the wallet balance for the user
     */
    public function walletBalance(): float
    {
        $wallet = $this->wallet;
        return $wallet ? (float) $wallet->balance : 0.00;
    }

    /**
     * Credit amount to wallet
     */
    public function creditWallet(float $amount, string $type, ?string $description = null, ?int $referenceId = null): bool
    {
        if ($amount <= 0) {
            return false;
        }

        return \DB::transaction(function () use ($amount, $type, $description, $referenceId) {
            $wallet = $this->wallet ?? $this->createWallet();
            
            $wallet->balance = (float) $wallet->balance + $amount;
            $wallet->save();

            $wallet->transactions()->create([
                'user_id' => $this->id,
                'type' => 'credit',
                'amount' => $amount,
                'balance_after' => $wallet->balance,
                'transaction_type' => $type,
                'description' => $description,
                'reference_type' => $referenceId ? get_class($this) : null,
                'reference_id' => $referenceId,
            ]);

            return true;
        });
    }

    /**
     * Debit amount from wallet
     */
    public function debitWallet(float $amount, string $type, ?string $description = null, ?int $referenceId = null): bool
    {
        if ($amount <= 0 || $amount > $this->walletBalance()) {
            return false;
        }

        return \DB::transaction(function () use ($amount, $type, $description, $referenceId) {
            $wallet = $this->wallet;
            
            $wallet->balance = (float) $wallet->balance - $amount;
            $wallet->save();

            $wallet->transactions()->create([
                'user_id' => $this->id,
                'type' => 'debit',
                'amount' => $amount,
                'balance_after' => $wallet->balance,
                'transaction_type' => $type,
                'description' => $description,
                'reference_type' => $referenceId ? get_class($this) : null,
                'reference_id' => $referenceId,
            ]);

            return true;
        });
    }

    /**
     * Create wallet if not exists
     */
    private function createWallet()
    {
        return \App\Models\Customer\Wallet::create([
            'user_id' => $this->id,
            'balance' => 0.00,
        ]);
    }
}
