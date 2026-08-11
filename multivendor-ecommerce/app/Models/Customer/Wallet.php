<?php

namespace App\Models\Customer;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\User;

class Wallet extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'balance',
    ];

    protected $casts = [
        'balance' => 'decimal:2',
    ];

    /**
     * Get the user that owns the wallet
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get all transactions for the wallet
     */
    public function transactions(): HasMany
    {
        return $this->hasMany(WalletTransaction::class);
    }

    /**
     * Credit amount to wallet
     */
    public function credit(float $amount, string $type, ?string $description = null): self
    {
        $this->balance = (float) $this->balance + $amount;
        $this->save();

        $this->transactions()->create([
            'user_id' => $this->user_id,
            'type' => 'credit',
            'amount' => $amount,
            'balance_after' => $this->balance,
            'transaction_type' => $type,
            'description' => $description,
        ]);

        return $this;
    }

    /**
     * Debit amount from wallet
     */
    public function debit(float $amount, string $type, ?string $description = null): bool
    {
        if ($amount > (float) $this->balance) {
            return false;
        }

        $this->balance = (float) $this->balance - $amount;
        $this->save();

        $this->transactions()->create([
            'user_id' => $this->user_id,
            'type' => 'debit',
            'amount' => $amount,
            'balance_after' => $this->balance,
            'transaction_type' => $type,
            'description' => $description,
        ]);

        return true;
    }
}
