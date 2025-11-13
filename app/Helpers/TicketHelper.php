<?php

namespace App\Helpers;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Support\Facades\Cache;

class TicketHelper
{
    /**
     * دریافت لیست دپارتمان‌های فعال
     */
    public static function getDepartmentOptions(): array
    {
        return Cache::remember('ticket_departments_options', 3600, function () {
            $departments = Setting::get('ticket_departments', []);

            return collect($departments)
                ->filter(fn($dept) => $dept['is_active'] ?? false)
                ->pluck('name', 'name')
                ->toArray();
        });
    }

    /**
     * دریافت رنگ دپارتمان
     */
    public static function getDepartmentColor(string $department): string
    {
        $departments = Setting::get('ticket_departments', []);

        $dept = collect($departments)->firstWhere('name', $department);

        return $dept['color'] ?? '#6B7280';
    }

    /**
     * دریافت توضیحات دپارتمان
     */
    public static function getDepartmentDescription(string $department): ?string
    {
        $departments = Setting::get('ticket_departments', []);

        $dept = collect($departments)->firstWhere('name', $department);

        return $dept['description'] ?? null;
    }

    /**
     * دریافت لیست کاربران مجاز برای تخصیص تیکت
     */
    public static function getAssignableUsers(): array
    {
        return Cache::remember('ticket_assignable_users', 3600, function () {
            $allowedRoles = Setting::get('ticket_assignable_roles', []);

            if (empty($allowedRoles)) {
                return [];
            }

            return User::whereHas('roles', function ($query) use ($allowedRoles) {
                $query->whereIn('slug', $allowedRoles);
            })
                ->where('status', 'active')
                ->pluck('name', 'id')
                ->toArray();
        });
    }

    /**
     * پاک کردن کش
     */
    public static function clearCache(): void
    {
        Cache::forget('ticket_departments_options');
        Cache::forget('ticket_assignable_users');
    }
}
