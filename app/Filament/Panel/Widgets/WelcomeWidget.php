<?php

namespace App\Filament\Panel\Widgets;

use App\Models\User;
use Filament\Widgets\Widget;

class WelcomeWidget extends Widget
{
    protected string $view = 'filament.panel.widgets.welcome';

    protected int|string|array $columnSpan = 'full';

    protected static ?int $sort = -10;

    /**
     * @return array<string, mixed>
     */
    protected function getViewData(): array
    {
        /** @var User $user */
        $user = auth()->user();

        $checklist = $user->isProvider() ? [
            'Profil fotoğrafı ekleyin' => filled($user->avatar_path),
            'Kısa bir tanıtım yazın' => filled($user->headline),
            'Verdiğiniz hizmetleri seçin' => $user->services()->exists(),
            'Şehrinizi belirtin' => filled($user->city),
            'Telefon veya WhatsApp ekleyin' => filled($user->phone) || filled($user->whatsapp),
        ] : [];

        return [
            'user' => $user,
            'checklist' => $checklist,
            'completed' => count(array_filter($checklist)),
        ];
    }
}
