<?php

namespace App\Filament\Resources\Services;

use App\Filament\Resources\Services\Pages\ManageServices;
use App\Models\Service;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use UnitEnum;

class ServiceResource extends Resource
{
    protected static ?string $model = Service::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedWrenchScrewdriver;

    protected static string|UnitEnum|null $navigationGroup = 'Katalog';

    protected static ?int $navigationSort = 2;

    protected static ?string $modelLabel = 'hizmet';

    protected static ?string $pluralModelLabel = 'Hizmetler';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('category_id')
                    ->label('Kategori')
                    ->relationship('category', 'name')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('name')
                    ->label('Ad')
                    ->required()
                    ->maxLength(120)
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn (Set $set, ?string $state, string $operation) => $operation === 'create' ? $set('slug', Str::slug((string) $state, '-', 'tr')) : null),
                TextInput::make('slug')
                    ->label('Kısa ad')
                    ->required()
                    ->alphaDash()
                    ->unique(ignoreRecord: true),
                Textarea::make('keywords')
                    ->label('Arama kelimeleri')
                    ->helperText('İnsanların bu hizmeti ararken yazabileceği kelimeler, boşlukla ayrılmış. Ör. "musluk kaçak petek".')
                    ->rows(2)
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('Ad')->searchable()->weight('medium')
                    ->description(fn (Service $record): ?string => $record->keywords ? Str::limit($record->keywords, 60) : null),
                TextColumn::make('category.name')->label('Kategori')->sortable(),
                TextColumn::make('users_count')->label('Hizmet veren')->counts('users')->sortable(),
            ])
            ->reorderable('sort_order')
            ->defaultSort('sort_order')
            ->defaultGroup('category.name')
            ->filters([
                SelectFilter::make('category')->label('Kategori')->relationship('category', 'name'),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageServices::route('/'),
        ];
    }
}
