<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Fix the missing space in previously saved Persian appearance text.
     */
    public function up(): void
    {
        $replacements = [
            "\u{0631}\u{0627}\u{0647}\u{200C}\u{0622}\u{0647}" => 'راه آهن',
            "\u{0631}\u{0627}\u{0647}\u{0622}\u{0647}" => 'راه آهن',
        ];

        DB::table('settings')
            ->whereIn('key', [
                'app_name',
                'footer_text',
                'copyright_text',
            ])
            ->get(['id', 'value'])
            ->each(function (object $setting) use ($replacements): void {
                $value = (string) $setting->value;
                $updated = str_replace(array_keys($replacements), array_values($replacements), $value);

                if ($updated !== $value) {
                    DB::table('settings')->where('id', $setting->id)->update(['value' => $updated]);
                }
            });
    }

    public function down(): void
    {
        //
    }
};
