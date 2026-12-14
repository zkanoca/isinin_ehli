<?php

use App\Models\User;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Leading titles such as "Prof. Dr.", "Doç. Dr." or "Dr." that the demo data generator put in front of names.
     */
    private const TITLE_PREFIX = '/^(?:(?:Prof|Doç|Dr|Yrd|Uzm|Op|Av|Öğr|Gör|Arş)\.\s*)+/u';

    /**
     * Strip the titles from member names; saving regenerates the slug and the search index follows.
     */
    public function up(): void
    {
        User::query()
            ->where('name', 'like', '%.%')
            ->get()
            ->each(function (User $user): void {
                $cleanName = trim(preg_replace(self::TITLE_PREFIX, '', $user->name));

                if ($cleanName === '' || $cleanName === $user->name) {
                    return;
                }

                $user->name = $cleanName;
                $user->save();
                $user->refreshSearchIndex();
            });
    }

    /**
     * The removed titles are not kept, so this cleanup cannot be reversed.
     */
    public function down(): void
    {
        //
    }
};
