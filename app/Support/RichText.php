<?php

namespace App\Support;

use Illuminate\Support\Str;

class RichText
{
    /**
     * Render Markdown-formatted text into sanitized HTML with soft line breaks preserved.
     */
    public static function toHtml(?string $text): string
    {
        $trimmed = trim((string) $text);

        if ($trimmed === '') {
            return '';
        }

        return Str::markdown($trimmed, [
            'html_input' => 'escape',
            'allow_unsafe_links' => false,
            'renderer' => [
                'soft_break' => "<br>\n",
            ],
        ]);
    }
}
