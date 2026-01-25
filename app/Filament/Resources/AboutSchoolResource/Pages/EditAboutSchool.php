<?php

namespace App\Filament\Resources\AboutSchoolResource\Pages;

use App\Filament\Resources\AboutSchoolResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditAboutSchool extends EditRecord
{
    protected static string $resource = AboutSchoolResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getSavedNotificationTitle(): ?string
    {
        return 'Tentang Sekolah berhasil diperbarui';
    }
}