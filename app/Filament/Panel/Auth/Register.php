<?php

namespace App\Filament\Panel\Auth;

use App\Enums\UserRole;
use Filament\Auth\Pages\Register as BaseRegister;
use Filament\Forms\Components\ToggleButtons;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Schema;

class Register extends BaseRegister
{
    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                $this->getRoleFormComponent(),
                $this->getNameFormComponent(),
                $this->getEmailFormComponent(),
                $this->getPasswordFormComponent(),
                $this->getPasswordConfirmationFormComponent(),
            ]);
    }

    protected function getRoleFormComponent(): Component
    {
        return ToggleButtons::make('role')
            ->label('Üyelik türü')
            ->options([
                UserRole::Customer->value => 'Hizmet arıyorum',
                UserRole::Provider->value => 'Hizmet veriyorum',
            ])
            ->icons([
                UserRole::Customer->value => 'heroicon-o-magnifying-glass',
                UserRole::Provider->value => 'heroicon-o-wrench-screwdriver',
            ])
            ->default(request()->query('tur') === 'hizmet-veren' ? UserRole::Provider->value : UserRole::Customer->value)
            ->helperText('Daha sonra profilinizden değiştirebilirsiniz. Üyelik iki tür için de ücretsizdir.')
            ->inline()
            ->required();
    }
}
