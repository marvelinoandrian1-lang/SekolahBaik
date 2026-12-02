<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = ['role_id', 'name', 'email', 'password'];

    protected $hidden = ['password'];

    protected function casts(): array
    {
        return [
            'role_id' => 'integer',
            'password' => 'hashed',
        ];
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    public function rayons(): HasMany
    {
        return $this->hasMany(Rayon::class, 'pembimbing_user_id');
    }

    public function roomsAsPenanggungJawab(): HasMany
    {
        return $this->hasMany(Room::class, 'pj_user_id');
    }

    public function reports(): HasMany
    {
        return $this->hasMany(Report::class, 'reporter_user_id');
    }

    public function statusHistoryChanges(): HasMany
    {
        return $this->hasMany(ReportStatusHistory::class, 'changed_by_user_id');
    }

    public function reportAssignmentsReceived(): HasMany
    {
        return $this->hasMany(ReportAssignment::class, 'assigned_to_user_id');
    }

    public function reportAssignmentsMade(): HasMany
    {
        return $this->hasMany(ReportAssignment::class, 'assigned_by_user_id');
    }

    public function reportAttachmentsUploaded(): HasMany
    {
        return $this->hasMany(ReportAttachment::class, 'uploaded_by_user_id');
    }

    public function isSiswa(): bool
    {
        return $this->role?->name === 'Siswa';
    }

    public function isGuru(): bool
    {
        return $this->role?->name === 'Guru';
    }

    public function isPetugas(): bool
    {
        return $this->role?->name === 'Petugas Sarpras';
    }

    public function isAdmin(): bool
    {
        return $this->role?->name === 'Admin';
    }
}
