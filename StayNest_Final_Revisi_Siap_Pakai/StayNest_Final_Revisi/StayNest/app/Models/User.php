<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'phone', 'role', 'created_by', 'verification_status', 'verification_ktp_url', 'verification_certificate_url', 'verified_at'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    // Tipe data otomatis untuk kolom-kolom tertentu
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'verified_at' => 'datetime',
        ];
    }

    public function properti()
    {
        return $this->hasMany(Properti::class, 'owner_id');
    }

    public function units()
    {
        return $this->hasMany(Unit::class, 'owner_id');
    }

    public function pengajuanSewaSebagaiPenyewa()
    {
        return $this->hasMany(PengajuanSewa::class, 'penyewa_id');
    }

    public function pengajuanSewaMasuk()
    {
        return $this->hasMany(PengajuanSewa::class, 'owner_id');
    }

    public function bookingSurveySebagaiPenyewa()
    {
        return $this->hasMany(BookingSurvey::class, 'penyewa_id');
    }

    public function bookingSurveyMasuk()
    {
        return $this->hasMany(BookingSurvey::class, 'owner_id');
    }

    public function reviews()
    {
        return $this->hasMany(Review::class, 'penyewa_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function createdAdmins()
    {
        return $this->hasMany(User::class, 'created_by');
    }

    public function pembayaranDicatat()
    {
        return $this->hasMany(Pembayaran::class, 'dicatat_oleh');
    }

    public function pengeluaran()
    {
        return $this->hasMany(Pengeluaran::class, 'owner_id');
    }

    public function activityLogs()
    {
        return $this->hasMany(ActivityLog::class);
    }

    public function isPemilik(): bool
    {
        return $this->role === 'pemilik';
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isPenyewa(): bool
    {
        return $this->role === 'penyewa';
    }

    public function isTerverifikasi(): bool
    {
        return $this->verification_status === 'terverifikasi';
    }
}
