<?php

namespace App;

use DateTime;

enum CompanyCategory: string
{   case NULL = 'None';
    case FULL_MEMBER      = 'Full Member';
    case ASSOCIATE_MEMBER = 'Associate Member';
    case CORPORATE_MEMBER  = 'Corporate Member';  // rename as you wish

    /**
     * Get all available labels.
     */
    public static function labels(): array
    {
        return array_map(fn(self $c) => $c->value, self::cases());
    }

    /**
     * Dynamically decide category based on:
     *  - whether they paid up this year
     *  - how many years they’ve been in business (tourism_start_date)
     */
    public static function assign(bool $paidUpThisYear, DateTime $tourismStartDate): self
    {
        $yearsInBusiness = (int) $tourismStartDate->diff(new DateTime())->y;



        // Example logic:
        if (! $paidUpThisYear) {
            return self::ASSOCIATE_MEMBER;      // still renewing
        }

        if ($yearsInBusiness >= 5) {
            return self::FULL_MEMBER;           // veteran, reward full
        }

        return self::CORPORATE_MEMBER;          // default middle tier
    }
}

