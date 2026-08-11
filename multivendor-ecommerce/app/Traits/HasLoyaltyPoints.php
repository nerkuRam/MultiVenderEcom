<?php

namespace App\Traits;

trait HasLoyaltyPoints
{
    /**
     * Get the loyalty points balance for the user
     */
    public function loyaltyPoints(): int
    {
        $loyalty = $this->loyaltyProgram;
        return $loyalty ? (int) $loyalty->points : 0;
    }

    /**
     * Add loyalty points
     */
    public function addLoyaltyPoints(int $points, string $source, ?string $description = null, ?int $referenceId = null): bool
    {
        if ($points <= 0) {
            return false;
        }

        return \DB::transaction(function () use ($points, $source, $description, $referenceId) {
            $loyalty = $this->loyaltyProgram ?? $this->createLoyaltyProgram();
            
            $loyalty->points = (int) $loyalty->points + $points;
            $loyalty->save();

            $loyalty->transactions()->create([
                'user_id' => $this->id,
                'type' => 'credit',
                'points' => $points,
                'balance_after' => $loyalty->points,
                'source' => $source,
                'description' => $description,
                'reference_type' => $referenceId ? get_class($this) : null,
                'reference_id' => $referenceId,
            ]);

            return true;
        });
    }

    /**
     * Redeem loyalty points
     */
    public function redeemLoyaltyPoints(int $points, string $reason, ?string $description = null, ?int $referenceId = null): bool
    {
        if ($points <= 0 || $points > $this->loyaltyPoints()) {
            return false;
        }

        return \DB::transaction(function () use ($points, $reason, $description, $referenceId) {
            $loyalty = $this->loyaltyProgram;
            
            $loyalty->points = (int) $loyalty->points - $points;
            $loyalty->save();

            $loyalty->transactions()->create([
                'user_id' => $this->id,
                'type' => 'debit',
                'points' => $points,
                'balance_after' => $loyalty->points,
                'source' => $reason,
                'description' => $description,
                'reference_type' => $referenceId ? get_class($this) : null,
                'reference_id' => $referenceId,
            ]);

            return true;
        });
    }

    /**
     * Create loyalty program record if not exists
     */
    private function createLoyaltyProgram()
    {
        return \App\Models\Customer\LoyaltyProgram::create([
            'user_id' => $this->id,
            'points' => 0,
        ]);
    }
}
