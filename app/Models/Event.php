<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'kategori_id',
        'judul',
        'deskripsi',
        'tanggal_waktu',
        'lokasi',
        'gambar',
    ];

    protected $casts = [
        'tanggal_waktu' => 'datetime',
    ];

    protected function status(): Attribute{
        return Attribute::make(
            get: function(){
                $now = Carbon::now();
                $eventTime = Carbon::parse($this->tanggal_waktu);
                $eventEnd = $this->tanggal_waktu->copy()->addHours(3);

                if ($now->lt($eventTime)) {
                return 'Upcoming';
                }

                if ($now->between($eventTime, $eventEnd)) {
                    return 'Ongoing';
                }
                return 'Completed';
            }
        );
    }

    public function getImageUrlAttribute()
    {
        if (filter_var($this->gambar, FILTER_VALIDATE_URL)) 
            {
                return $this->gambar;
            }
        
        if ($this->gambar && Storage::disk('public')->exists($this->gambar))
            {
                return Storage::disk('public')->url($this->gambar);
            }

        return asset('images/konser.jpg');
    }

    public function tikets()
    {
        return $this->hasMany(Tiket::class);
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function hasSales() : bool
    {
        return $this->tikets()->whereHas('orders')->exists();
    }

    public function scopeUpcoming($query)
    {
        return $query-> where ('tanggal_waktu', '>' , now() );
    }

    public function scopeOngoing($query)
    {
        return $query->where('tanggal_waktu', '<=', now())
                        ->where('tanggal_waktu', '>=', now()->subHours(3));
    }

    public function scopeCompleted($query)
    {
        return $query->where('tanggal_waktu', '<', now()->subHours(3));
    }
}
