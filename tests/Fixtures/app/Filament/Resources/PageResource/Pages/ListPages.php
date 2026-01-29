<?php

namespace Tests\Fixtures\App\Filament\Resources\PageResource\Pages;

use Filament\Actions\CreateAction;
use Tests\Fixtures\App\Filament\Resources\PageResource;
use Filament\Resources\Pages\ListRecords;

class ListPages extends ListRecords
{
    protected static string $resource = PageResource::class;

    protected function getActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}