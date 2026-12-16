<?php

declare(strict_types=1);

namespace Liberu\Foundation\SearchApi\Tests\Fixtures;

use Laravel\Sanctum\HasApiTokens;
use Liberu\Foundation\Search\Concerns\Searchable;
use Liberu\PackageTestbench\TestUser;

final class SearchableUser extends TestUser
{
    use HasApiTokens;
    use Searchable;

    protected $table = 'users';

    public function getProfilePhotoUrlAttribute(): string
    {
        return 'https://example.test/avatars/'.$this->getKey().'.png';
    }
}
