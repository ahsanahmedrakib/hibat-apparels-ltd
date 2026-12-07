<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'subject',
        'message',
    ];

    /**
     * The creation time shown in the company's local timezone.
     */
    protected function createdAtLocal(): Attribute
    {
        return Attribute::get(fn (): ?CarbonInterface => $this->created_at?->copy()->setTimezone(config('site.timezone')));
    }
}
