<?php

namespace Fomvasss\LaravelStaticLists\Support;

use Illuminate\Support\Collection;
use Fomvasss\StaticLists\StaticListBuilder;

final class CollectionMacros
{
    public static function register(): void
    {
        if (!Collection::hasMacro('listBuild')) {
            Collection::macro('listBuild', function (
                string|array|null $columnKey = null,
                ?string $indexKey = null,
                array $options = []
            ) {
                /** @var \Illuminate\Support\Collection $this */
                return StaticListBuilder::build($this->all(), $columnKey, $indexKey, $options);
            });
        }
    }
}
