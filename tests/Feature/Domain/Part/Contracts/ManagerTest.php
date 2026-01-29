<?php

use Filament\Forms\Components\TextInput;

it('will provide views', function() {

    $manager = new \Tests\Fixtures\App\Domain\PartManager();

    expect($manager->views())->toEqual([
        'header' => 'cms.parts.header'
    ]);
})
->covers(\Titantwentyone\FilamentCMS\Domain\Part\Contracts\Manager::class);

it('will provide fields', function () {

    $manager = new \Tests\Fixtures\App\Domain\PartManager();

    dump($manager->fields('header'));

    expect($manager->fields('header'))->toHaveCount(1);
    /** @var TextInput $textComponent */
    $textComponent = collect($manager->fields('header'))->first();
    expect($textComponent->getName())->toEqual('test_part_field');
})
->covers(\Titantwentyone\FilamentCMS\Domain\Part\Contracts\Manager::class);