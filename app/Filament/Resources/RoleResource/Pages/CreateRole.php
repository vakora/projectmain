<?php

namespace App\Filament\Resources\RoleResource\Pages;

use App\Filament\Resources\RoleResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateRole extends CreateRecord
{
    protected static string $resource = RoleResource::class;

    protected static ?string $title = 'ایجاد نقش جدید';

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getCreatedNotificationTitle(): ?string
    {
        return 'نقش با موفقیت ایجاد شد';
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // اگر permissions یک آرایه خالی است، آن را حذف کنید
        if (isset($data['permissions']) && empty($data['permissions'])) {
            unset($data['permissions']);
        }

        // حذف فیلدهای permissions_* که برای گروه‌بندی استفاده شدند
        foreach ($data as $key => $value) {
            if (str_starts_with($key, 'permissions_')) {
                unset($data[$key]);
            }
        }

        return $data;
    }

    protected function afterCreate(): void
    {
        // Sync permissions بعد از ایجاد
        if (!empty($this->data['permissions'])) {
            $this->record->permissions()->sync($this->data['permissions']);
        }
    }
}
