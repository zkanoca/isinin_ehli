<?php

namespace App\Models;

use App\Enums\TipStatus;
use Database\Factories\TipFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

#[Fillable(['user_id', 'sender_name', 'amount', 'message', 'is_public', 'status', 'confirmed_at'])]
class Tip extends Model
{
    /** @use HasFactory<TipFactory> */
    use HasFactory;

    protected static function booted(): void
    {
        static::creating(function (Tip $tip): void {
            $tip->reference ??= static::newReference();
        });
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'is_public' => 'boolean',
            'status' => TipStatus::class,
            'confirmed_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function confirm(): void
    {
        $this->update(['status' => TipStatus::Confirmed, 'confirmed_at' => now()]);
    }

    public function displayName(): string
    {
        return $this->sender_name ?: ($this->user?->name ?? 'Anonim destekçi');
    }

    /**
     * Short code the sender writes in the bank transfer description, e.g. "HB-7K2Q9M".
     */
    protected static function newReference(): string
    {
        do {
            $reference = 'HB-'.Str::upper(Str::random(6));
        } while (static::query()->where('reference', $reference)->exists());

        return $reference;
    }
}
