<?php

use Orchestra\Testbench\TestCase;
use Fomvasss\LaravelStaticLists\StaticListsServiceProvider;
use Illuminate\Support\Collection;

final class BridgeTest extends TestCase
{
    protected function getPackageProviders($app)
    {
        return [StaticListsServiceProvider::class];
    }

    public function test_collection_macro(): void
    {
        $records = collect([
            ['value'=>'paid','label'=>'Оплачено','priority'=>10],
            ['value'=>'new','label'=>'Новий','priority'=>30],
        ]);

        $out = $records->listBuild('label', 'value', ['only'=>['new','paid']]);

        $this->assertSame(['new'=>'Новий','paid'=>'Оплачено'], $out);
    }
}
