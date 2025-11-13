<?php

namespace App\Filament\Resources\RoleResource\Pages;

use App\Filament\Resources\RoleResource;
use App\Models\Permission;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditRole extends EditRecord
{
    protected static string $resource = RoleResource::class;

    protected static ?string $title = 'ویرایش نقش';

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make()
                ->label('مشاهده'),
            Actions\DeleteAction::make()
                ->label('حذف')
                ->requiresConfirmation()
                ->modalHeading('حذف نقش')
                ->modalDescription('آیا از حذف این نقش اطمینان دارید؟')
                ->modalSubmitActionLabel('بله، حذف شود')
                ->modalCancelActionLabel('انصراف'),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getSavedNotificationTitle(): ?string
    {
        return 'نقش با موفقیت به‌روزرسانی شد';
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        // بارگذاری دسترسی‌های موجود و گروه‌بندی آن‌ها
        $currentPermissions = $this->record->permissions->pluck('id')->toArray();

        $permissionsByGroup = Permission::whereIn('id', $currentPermissions)
            ->get()
            ->groupBy('group');

        foreach ($permissionsByGroup as $group => $permissions) {
            $data['permissions_' . $group] = $permissions->pluck('id')->toArray();
        }

        $data['permissions'] = $currentPermissions;

        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        // جمع‌آوری تمام دسترسی‌های انتخاب شده
        $allPermissions = [];

        foreach ($data as $key => $value) {
            if (str_starts_with($key, 'permissions_') && is_array($value)) {
                $allPermissions = array_merge($allPermissions, $value);
                unset($data[$key]);
            }
        }

        $data['permissions'] = array_unique($allPermissions);

        return $data;
    }

    protected function afterSave(): void
    {
        // Sync permissions بعد از ذخیره
        if (isset($this->data['permissions'])) {
            $this->record->permissions()->sync($this->data['permissions']);
        }
    }
}
