<?php

namespace App\Filament\Panel\Pages;

use App\Enums\UserRole;
use App\Models\Category;
use App\Models\User;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\ToggleButtons;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

/**
 * Where a member edits their public profile, services, contact details and preferences.
 *
 * @property-read Schema $form
 */
class MyProfile extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserCircle;

    protected static ?int $navigationSort = 10;

    protected static ?string $navigationLabel = 'Profilim';

    protected static ?string $title = 'Profilim';

    protected static ?string $slug = 'profilim';

    /** @var array<string, mixed>|null */
    public ?array $data = [];

    public function mount(): void
    {
        $user = $this->user();

        $this->form->fill([
            ...$user->only([
                'role', 'name', 'headline', 'bio', 'avatar_path', 'city', 'district', 'phone', 'whatsapp', 'website',
                'is_listed', 'serves_remotely', 'show_email', 'show_phone', 'show_whatsapp',
            ]),
            'role' => $user->role->value,
            'services' => $user->services()->pluck('services.id')->map(fn (int $id): string => (string) $id)->all(),
        ]);
    }

    public function form(Schema $schema): Schema
    {
        $isProvider = fn (Get $get): bool => $get('role') === UserRole::Provider->value;

        return $schema
            ->statePath('data')
            ->components([
                Section::make('Üyelik türü')
                    ->description('Hizmet veriyorsanız profiliniz hizmet verenler arasında listelenir.')
                    ->schema([
                        ToggleButtons::make('role')
                            ->hiddenLabel()
                            ->options([
                                UserRole::Customer->value => 'Hizmet arıyorum',
                                UserRole::Provider->value => 'Hizmet veriyorum',
                            ])
                            ->icons([
                                UserRole::Customer->value => 'heroicon-o-magnifying-glass',
                                UserRole::Provider->value => 'heroicon-o-wrench-screwdriver',
                            ])
                            ->inline()
                            ->live()
                            ->required(),
                    ]),

                Section::make('Profil')
                    ->schema([
                        FileUpload::make('avatar_path')
                            ->label('Profil fotoğrafı')
                            ->image()
                            ->avatar()
                            ->imageEditor()
                            ->disk('public')
                            ->directory('avatars')
                            ->visibility('public')
                            ->maxSize(3072),
                        Grid::make(2)->schema([
                            TextInput::make('name')
                                ->label('Ad soyad / firma adı')
                                ->required()
                                ->maxLength(120),
                            TextInput::make('headline')
                                ->label('Kısa tanıtım')
                                ->placeholder('Örn. 15 yıllık deneyimli elektrik ustası')
                                ->maxLength(120)
                                ->visible($isProvider),
                            Select::make('city')
                                ->label('Şehir')
                                ->options(fn (): array => array_combine(config('hizmetburada.cities'), config('hizmetburada.cities')))
                                ->searchable(),
                            TextInput::make('district')
                                ->label('İlçe')
                                ->maxLength(80),
                        ]),
                        Textarea::make('bio')
                            ->label('Hakkımda')
                            ->helperText('Deneyiminizi, çalışma saatlerinizi, hizmet verdiğiniz bölgeleri yazın.')
                            ->rows(5)
                            ->maxLength(3000)
                            ->visible($isProvider),
                    ]),

                Section::make('Verdiğim hizmetler')
                    ->description('Müşteriler sizi bu hizmetlerle ve yazdığınız tanıtımla bulur. En fazla 10 hizmet seçebilirsiniz.')
                    ->visible($isProvider)
                    ->schema([
                        Select::make('services')
                            ->hiddenLabel()
                            ->multiple()
                            ->searchable()
                            ->maxItems(10)
                            ->options(fn (): array => Category::query()
                                ->with('services')
                                ->orderBy('sort_order')
                                ->get()
                                ->mapWithKeys(fn (Category $category): array => [
                                    $category->name => $category->services->pluck('name', 'id')->all(),
                                ])
                                ->all())
                            ->required($isProvider)
                            ->validationMessages(['required' => 'En az bir hizmet seçin.']),
                    ]),

                Section::make('İletişim bilgileri')
                    ->description(fn (): string => 'Bu bilgileri yalnızca giriş yapmış üyeler görür. E-posta adresiniz: '.$this->user()->email.' (hesap ayarlarından değiştirilebilir).')
                    ->schema([
                        Grid::make(3)->schema([
                            TextInput::make('phone')
                                ->label('Telefon')
                                ->tel()
                                ->placeholder('05xx xxx xx xx')
                                ->maxLength(30),
                            TextInput::make('whatsapp')
                                ->label('WhatsApp')
                                ->tel()
                                ->placeholder('05xx xxx xx xx')
                                ->maxLength(30),
                            TextInput::make('website')
                                ->label('Web sitesi')
                                ->url()
                                ->placeholder('https://')
                                ->maxLength(255),
                        ]),
                    ]),

                Section::make('Tercihler')
                    ->visible($isProvider)
                    ->schema([
                        Grid::make(2)->schema([
                            Toggle::make('is_listed')
                                ->label('Profilim hizmet verenler listesinde görünsün'),
                            Toggle::make('serves_remotely')
                                ->label('Online / uzaktan da hizmet veriyorum'),
                            Toggle::make('show_phone')
                                ->label('Telefonumu göster'),
                            Toggle::make('show_whatsapp')
                                ->label('WhatsApp numaramı göster'),
                            Toggle::make('show_email')
                                ->label('E-posta adresimi göster'),
                        ]),
                    ]),
            ]);
    }

    public function content(Schema $schema): Schema
    {
        return $schema->components([
            Form::make([EmbeddedSchema::make('form')])
                ->id('form')
                ->livewireSubmitHandler('save')
                ->footer([
                    Actions::make([
                        Action::make('save')->label('Kaydet')->submit('save')->keyBindings(['mod+s']),
                    ]),
                ]),
        ]);
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('viewProfile')
                ->label('Profilimi görüntüle')
                ->icon(Heroicon::OutlinedEye)
                ->color('gray')
                ->url(fn (): string => route('providers.show', $this->user()), shouldOpenInNewTab: true)
                ->visible(fn (): bool => $this->user()->isProvider()),
        ];
    }

    public function save(): void
    {
        $state = $this->form->getState();
        $user = $this->user();

        $user->fill(collect($state)->except('services')->all());
        $user->save();

        if ($user->isProvider()) {
            $user->services()->sync($state['services'] ?? []);
        }

        $user->refreshSearchIndex();

        Notification::make()->success()->title('Profiliniz kaydedildi')->send();
    }

    protected function user(): User
    {
        /** @var User */
        return auth()->user();
    }
}
