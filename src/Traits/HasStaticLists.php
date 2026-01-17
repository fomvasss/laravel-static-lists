<?php

namespace Fomvasss\LaravelStaticLists\Traits;

use Fomvasss\StaticLists\StaticListBuilder;

trait HasStaticLists
{
    /**
     *
     * @param iterable<array> $records
     */
    protected static function staticListBuild(
        iterable $records = [],
        string|array|null $columnKey = null,
        ?string $indexKey = null,
        array $options = [],
    ): array {
        return StaticListBuilder::build($records, $columnKey, $indexKey, $options);
    }
}
