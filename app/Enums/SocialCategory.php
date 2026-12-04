<?php

namespace App\Enums;

enum SocialCategory: string
{
    case OfficeActivity = 'office-activity';
    case BuyerVisit = 'buyer-visit';
    case Tour = 'tour';

    public function label(): string
    {
        return match ($this) {
            self::OfficeActivity => 'Office Activity',
            self::BuyerVisit => 'Buyer Visit',
            self::Tour => 'Tour',
        };
    }

    public function placeholderImage(): string
    {
        return match ($this) {
            self::OfficeActivity => 'images/about/team.jpg',
            self::BuyerVisit => 'images/about/company.jpg',
            self::Tour => 'images/about/hero-3.jpg',
        };
    }
}
