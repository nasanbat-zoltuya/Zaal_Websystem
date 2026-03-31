<?php
// app/Models/Booking.php
 
namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
 
class Booking extends Model
{
    protected $fillable = [
        'user_id', 'hall', 'date', 'time_slot',
        'duration', 'full_name', 'email', 'phone',
        'participants', 'purpose', 'total_price', 'status',
    ];
 
    // Хэрэглэгчтэй холбоос
    public function user()
    {
        return $this->belongsTo(User::class);
    }
 
    // Байдлын өнгө
    public function statusBadge()
    {
        return match($this->status) {
            'confirmed' => 'status-success',
            'pending'   => 'status-warning',
            'cancelled' => 'status-danger',
            default     => 'status-warning',
        };
    }
 
    public function statusLabel()
    {
        return match($this->status) {
            'confirmed' => '✓ Баталгаажсан',
            'pending'   => '⏳ Хүлээгдэж буй',
            'cancelled' => '✕ Цуцлагдсан',
            default     => 'Тодорхойгүй',
        };
    }
}
 