<?php

namespace Fomvasss\LaravelStaticLists\Traits;

use Fomvasss\StaticLists\StaticListBuilder;

trait HasStaticLists
{
    /**
     * Проксі до core-білдера.
     *
     * @param iterable<array> $records
     */
    protected static function staticListBuild(
        iterable $records = [],
        ?string $columnKey = null,
        ?string $indexKey = null,
        array $options = [],
    ): array {
        return StaticListBuilder::build($records, $columnKey, $indexKey, $options);
    }
}
