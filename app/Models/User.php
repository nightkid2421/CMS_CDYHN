<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes, HasRoles;

    protected $fillable = [
        'username', 'email', 'staff_code', 'password', 'full_name',
        'avatar', 'phone', 'status', 'locked_until', 'failed_login_count',
        'last_login_at', 'last_login_ip', 'must_change_password',
        'valid_from', 'valid_until', 'settings',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'last_login_at' => 'datetime',
        'locked_until' => 'datetime',
        'valid_from' => 'date',
        'valid_until' => 'date',
        'must_change_password' => 'boolean',
        'settings' => 'array',
    ];

    // ========== RELATIONSHIPS ==========

    /** Modules được cấp quyền truy cập */
    public function modules()
    {
        return $this->belongsToMany(Module::class, 'user_modules')
            ->withPivot('valid_from', 'valid_until', 'granted_by')
            ->withTimestamps();
    }

    /** Nhóm menu được cấp quyền */
    public function moduleGroups()
    {
        return $this->belongsToMany(ModuleGroup::class, 'user_module_groups')
            ->withPivot('granted_by')
            ->withTimestamps();
    }

    // /** Cơ sở được gán (phân quyền Campus) — sẽ bổ sung sau */
    // public function campuses() { ... }

    /** Thông báo nhận */
    public function notificationRecipients()
    {
        return $this->hasMany(NotificationRecipient::class);
    }

    // ========== QUERY SCOPES ==========

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    // ========== BUSINESS LOGIC ==========

    /** Kiểm tra tài khoản đang bị khóa tạm */
    public function isTemporarilyLocked(): bool
    {
        return $this->locked_until && $this->locked_until->isFuture();
    }

    /** Kiểm tra tài khoản hết hiệu lực */
    public function isExpired(): bool
    {
        return $this->valid_until && $this->valid_until->isPast();
    }

    /** Kiểm tra có quyền truy cập module không */
    public function hasModuleAccess(string $moduleCode): bool
    {
        return $this->modules()
            ->where('code', $moduleCode)
            ->where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('user_modules.valid_from')
                  ->orWhere('user_modules.valid_from', '<=', now());
            })
            ->where(function ($q) {
                $q->whereNull('user_modules.valid_until')
                  ->orWhere('user_modules.valid_until', '>=', now());
            })
            ->exists();
    }

    /** Kiểm tra có quyền truy cập nhóm menu không */
    public function hasModuleGroupAccess(string $groupCode): bool
    {
        // Nếu user là Super Admin hoặc không bị giới hạn nhóm menu cụ thể -> có quyền với tất cả nhóm thuộc module được cấp
        if ($this->isSuperAdmin() || !$this->moduleGroups()->exists()) {
            return true;
        }

        return $this->moduleGroups()
            ->where('code', $groupCode)
            ->where('is_active', true)
            ->exists();
    }

    /** Lấy danh sách module có quyền truy cập */
    public function accessibleModules()
    {
        return $this->modules()
            ->where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('user_modules.valid_from')
                  ->orWhere('user_modules.valid_from', '<=', now());
            })
            ->where(function ($q) {
                $q->whereNull('user_modules.valid_until')
                  ->orWhere('user_modules.valid_until', '>=', now());
            })
            ->orderBy('sort_order')
            ->get();
    }

    /** Đếm thông báo chưa đọc */
    public function unreadNotificationsCount(): int
    {
        return $this->notificationRecipients()
            ->whereNull('read_at')
            ->count();
    }

    /** Ghi nhận đăng nhập thành công */
    public function recordSuccessfulLogin(string $ip): void
    {
        $this->update([
            'last_login_at' => now(),
            'last_login_ip' => $ip,
            'failed_login_count' => 0,
            'locked_until' => null,
        ]);
    }

    /** Ghi nhận đăng nhập thất bại */
    public function recordFailedLogin(): void
    {
        $this->increment('failed_login_count');

        // Khóa sau 5 lần sai (CORE-01)
        if ($this->failed_login_count >= 5) {
            $this->update(['locked_until' => now()->addMinutes(30)]);
        }
    }

    /** Kiểm tra có phải Admin tổng */
    public function isSuperAdmin(): bool
    {
        return $this->hasRole('super_admin');
    }

    /** Kiểm tra quyền Kế toán trưởng / Trưởng phòng KHTC (hoặc Super Admin) */
    public function isChiefAccountant(): bool
    {
        return $this->isSuperAdmin() || $this->hasAnyRole(['super_admin', 'truong_phong', 'ke_toan_truong', 'admin', 'ke_toan_truong_khtc']);
    }

    /** Danh sách Lead / Thí sinh được phân công cho TVV */
    public function assignedCandidates()
    {
        return $this->hasMany(AdmissionCandidate::class, 'assigned_user_id');
    }
}
