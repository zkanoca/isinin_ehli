<?php

namespace App\Filament\Resources\Users;

use App\Enums\UserRole;
use App\Filament\Resources\Users\Pages\ManageUsers;
use App\Models\User;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\ToggleButtons;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use UnitEnum;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUsers;

    protected static string|UnitEnum|null $navigationGroup = 'Üyeler';

    protected static ?int $navigationSort = 1;

    protected static ?string $modelLabel = 'üye';

    protected static ?string $pluralModelLabel = 'Üyeler';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                ToggleButtons::make('role')
                    ->label('Üyelik türü')
                    ->options(UserRole::class)
                    ->inline()
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('name')->label('Ad')->required()->maxLength(120),
                TextInput::make('email')->label('E-posta')->email()->required()->unique(ignoreRecord: true),
                TextInput::make('headline')->label('Kısa tanıtım')->maxLength(120),
                Select::make('city')
                    ->label('Şehir')
                    ->options(fn (): array => array_combine(config('hizmetburada.cities'), config('hizmetburada.cities')))
                    ->searchable(),
                TextInput::make('phone')->label('Telefon')->tel()->maxLength(30),
                TextInput::make('whatsapp')->label('WhatsApp')->tel()->maxLength(30),
                Toggle::make('is_listed')->label('Listede görünsün'),
                Toggle::make('is_admin')->label('Yönetici')->helperText('Yönetim paneline erişebilir.'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('avatar_path')->label('')->disk('public')->circular()->imageSize(36),
                TextColumn::make('name')->label('Ad')->searchable()->sortable()->weight('medium')
                    ->description(fn (User $record): ?string => $record->headline),
                TextColumn::make('email')->label('E-posta')->searchable()->toggleable(),
                TextColumn::make('role')->label('Tür')->badge()->sortable(),
                TextColumn::make('city')->label('Şehir')->sortable()->toggleable(),
                TextColumn::make('services_count')->label('Hizmet')->counts('services')->sortable(),
                ToggleColumn::make('is_listed')->label('Listede'),
                IconColumn::make('is_admin')->label('Yönetici')->boolean()->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('created_at')->label('Kayıt')->since()->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('role')->label('Tür')->options(UserRole::class),
                SelectFilter::make('city')->label('Şehir')
                    ->options(fn (): array => array_combine(config('hizmetburada.cities'), config('hizmetburada.cities')))
                    ->searchable(),
                TernaryFilter::make('is_listed')->label('Listede'),
                TernaryFilter::make('is_admin')->label('Yönetici'),
            ])
            ->recordActions([
                Action::make('profile')
                    ->label('Profil')
                    ->icon(Heroicon::OutlinedEye)
                    ->color('gray')
                    ->url(fn (User $record): string => route('providers.show', $record), shouldOpenInNewTab: true)
                    ->visible(fn (User $record): bool => $record->isProvider()),
                EditAction::make(),
                DeleteAction::make()
                    ->hidden(fn (User $record): bool => $record->is(auth()->user())),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageUsers::route('/'),
        ];
    }
}
