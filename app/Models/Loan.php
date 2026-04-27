<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'book_id',
        'loan_date',
        'due_date',
        'return_date',
        'fine',
        'status',
    ];

    protected $casts = [
        'loan_date' => 'date',
        'due_date' => 'date',
        'return_date' => 'date',
        'fine' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    public function isOverdue()
    {
        return in_array($this->status, ['borrowed', 'overdue']) && now()->isAfter($this->due_date);
    }

    public function calculateFine()
    {
        if ($this->isOverdue()) {
            $daysOverdue = now()->diffInDays($this->due_date);
            return $daysOverdue * 1000; // Rp 1000 per hari
        }

        return 0;
    }

    public function getCurrentFineAttribute()
    {
        return max($this->fine ?? 0, $this->calculateFine());
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopeBorrowed($query)
    {
        return $query->where('status', 'borrowed');
    }
}