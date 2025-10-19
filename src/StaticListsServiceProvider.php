<?php

namespace Fomvasss\LaravelStaticLists;

use Illuminate\Support\ServiceProvider;
use Fomvasss\LaravelStaticLists\Support\CollectionMacros;

final class StaticListsServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // nothing
    }

    public function boot(): void
    {
        CollectionMacros::register();
    }
}