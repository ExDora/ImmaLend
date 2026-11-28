<?php

namespace App\Models;

use App\Enums\LendingStatus;
use Database\Factories\LendingFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

#[Fillable(['user_id', 'item_id', 'amount', 'borrow_at', 'return_at', 'return_requested_at', 'returned_at', 'reason', 'status', 'processed_by'])]
class Lending extends Model
{
    /** @use HasFactory<LendingFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'borrow_at' => 'datetime',
            'return_at' => 'datetime',
            'return_requested_at' => 'datetime',
            'returned_at' => 'datetime',
            'status' => LendingStatus::class,
        ];
    }

    /**
     * Status yang ditampilkan ke user, sesuai desain.
     * Borrowed, Upcoming, dan Overdue dihitung dari tanggal.
     */
    public function displayStatus(): string
    {
        return match (true) {
            $this->status === LendingStatus::Pending => 'Pending',
            $this->status === LendingStatus::Rejected => 'Rejected',
            $this->status === LendingStatus::Cancelled => 'Cancelled',
            $this->status === LendingStatus::Returned => 'Completed',
            $this->status === LendingStatus::ReturnRequested => 'Waiting confirmation',
            $this->return_at->isPast() => 'Overdue',
            $this->borrow_at->isFuture() => 'Upcoming',
            default => 'Borrowed',
        };
    }

    /**
     * Riwayat = peminjaman yang sudah selesai (Returned), dibatalkan, ditolak,
     * atau masih dibawa tetapi sudah lewat tanggal kembali (Overdue).
     */
    public function scopeHistory(Builder $query): Builder
    {
        return $query->where(function (Builder $q) {
            $q->whereIn('status', [
                LendingStatus::Returned->value,
                LendingStatus::Cancelled->value,
                LendingStatus::Rejected->value,
            ])->orWhere(function (Builder $q) {
                $q->whereIn('status', [
                    LendingStatus::Approved->value,
                    LendingStatus::ReturnRequested->value,
                ])->where('return_at', '<', now());
            });
        });
    }

    /**
     * Filter status di halaman riwayat: completed, overdue, cancelled, rejected.
     */
    public function scopeStatusFilter(Builder $query, ?string $filter): Builder
    {
        return match ($filter) {
            'completed' => $query->where('status', LendingStatus::Returned->value),
            'cancelled' => $query->where('status', LendingStatus::Cancelled->value),
            'rejected' => $query->where('status', LendingStatus::Rejected->value),
            'overdue' => $query
                ->whereIn('status', [LendingStatus::Approved->value, LendingStatus::ReturnRequested->value])
                ->where('return_at', '<', now()),
            default => $query,
        };
    }

    /**
     * Filter tanggal pinjam. Format: "2026-01-01" atau "2026-01-01 - 2026-01-31".
     */
    public function scopeBorrowedWithin(Builder $query, ?string $range): Builder
    {
        if (!$range) {
            return $query;
        }

        $parts = preg_split('/\s+(?:to|-)\s+/', trim($range));

        try {
            $start = Carbon::parse($parts[0])->startOfDay();
            $end = Carbon::parse($parts[1] ?? $parts[0])->endOfDay();
        } catch (\Throwable) {
            return $query;
        }

        return $query->whereBetween('borrow_at', [$start, $end]);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class);
    }

    public function processor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'processed_by');
    }
}