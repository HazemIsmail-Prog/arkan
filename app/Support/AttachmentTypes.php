<?php

namespace App\Support;

final class AttachmentTypes
{
    /**
     * Extensions accepted for user-uploaded attachments.
     *
     * @return list<string>
     */
    public static function extensions(): array
    {
        return array_values(config('attachments.allowed_extensions', []));
    }

    /**
     * Laravel validation rule string for the allowed extensions.
     */
    public static function rule(): string
    {
        return 'extensions:'.implode(',', self::extensions());
    }

    /**
     * Value for the file input's accept attribute.
     */
    public static function accept(): string
    {
        return implode(',', array_map(
            fn (string $extension): string => '.'.$extension,
            self::extensions()
        ));
    }
}
