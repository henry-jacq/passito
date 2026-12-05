<?php

namespace App\Enum;

enum HostelType: string {
    case GENTS = 'gents';
    case LADIES = 'ladies';

    public static function isGents(string $type): bool {
        return self::tryFrom($type) === self::GENTS;
    }

    public static function isLadies(string $type): bool {
        return self::tryFrom($type) === self::LADIES;
    }

    // Validate if the type is valid
    public static function isValidHostelType(string $type): bool {
        return in_array($type, [self::GENTS->value, self::LADIES->value]);
    }

    /**
     * The hostel type that belongs to a gender (gents for male, ladies for female).
     */
    public static function forGender(Gender $gender): self {
        return $gender === Gender::MALE ? self::GENTS : self::LADIES;
    }

    /**
     * The gender whose students and wardens this hostel type belongs to.
     */
    public function gender(): Gender {
        return $this === self::GENTS ? Gender::MALE : Gender::FEMALE;
    }
}
