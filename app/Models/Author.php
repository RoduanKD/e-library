<?php

namespace App\Models;

use Database\Factories\AuthorFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Author extends Model
{
    /** @use HasFactory<AuthorFactory> */
    use HasFactory;

    /**
     * @return Attribute<non-falsy-string, never>
     */
    protected function name(): Attribute
    {
        return Attribute::get(
            function (mixed $value, array $attributes): string {
                /** @var string $firstName */
                $firstName = $attributes['first_name'];

                /** @var string $lastName */
                $lastName = $attributes['last_name'];

                return "{$firstName} {$lastName}";
            },
        );
    }
}
