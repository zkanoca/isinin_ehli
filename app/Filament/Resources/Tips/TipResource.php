<?php

namespace App\Filament\Resources\Tips;

use App\Enums\TipStatus;
use App\Filament\Resources\Tips\Pages\ManageTips;
use App\Models\Tip;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\ToggleButtons;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use UnitEnum;

class TipResource extends Resource
{
    protected static ?string $model = Tip::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedHeart;

    protected static string|UnitEnum|null $navigationGroup = 'Gelir';

    protected static ?string $modelLabel = 'bahşiş';

    protected static ?string $pluralModelLabel = 'Bahşişler';

    public static function getNavigationBadge(): ?string
    {
        $pending = Tip::query()->where('status', TipStatus::Pending)->count();

        return $pending > 0 ? (string) $pending : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                ToggleButtons::make('status')
                    ->label('Durum')
                    ->options(TipStatus::class)
                    ->inline()
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('sender_name')->label('Gönderen')->maxLength(80),
                TextInput::make('amount')->label('Tutar')->numeric()->suffix('₺')->required(),
                Textarea::make('message')->label('Mesaj')->rows(3)->maxLength(500)->columnSpanFull(),
                Toggle::make('is_public')->label('Destekçiler listesinde görünsün'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('reference')->label('Kod')->fontFamily('mono')->searchable()->copyable(),
                TextColumn::make('sender')->label('Gönderen')
                    ->state(fn (Tip $record): string => $record->displayName())
                    ->description(fn (Tip $record): ?string => $record->user?->email),
                TextColumn::make('amount')->label('Tutar')->money('TRY', locale: 'tr')->sortable(),
                TextColumn::make('status')->label('Durum')->badge()->sortable(),
                IconColumn::make('is_public')->label('Herkese açık')->boolean(),
                TextColumn::make('message')->label('Mesaj')->limit(50)->toggleable(),
                TextColumn::make('created_at')->label('Tarih')->dateTime('d.m.Y H:i')->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('status')->label('Durum')->options(TipStatus::class),
            ])
            ->recordActions([
                Action::make('confirm')
                    ->label('Ödeme geldi')
                    ->icon(Heroicon::OutlinedCheckCircle)
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn (Tip $record): bool => $record->status === TipStatus::Pending)
                    ->action(fn (Tip $record) => $record->confirm()),
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageTips::route('/'),
        ];
    }
}
