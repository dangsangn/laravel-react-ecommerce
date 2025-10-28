<?php

namespace App\Filament\Admin\Resources\Products\Pages;

use App\Filament\Admin\Resources\Products\ProductResource;
use App\Filament\Admin\Resources\Products\Schemas\ProductForm;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Resources\Pages\EditRecord;
use Filament\Schemas\Schema;

class ImageProduct extends EditRecord
{
    protected static string $resource = ProductResource::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-s-folder-open';
    
    protected static string|null $navigationLabel = 'Product Images';

    public  function form(Schema $schema): Schema
    {
        return ProductForm::configure($schema)->schema([
            SpatieMediaLibraryFileUpload::make('images')
                ->image()
                ->collection('images')
                ->multiple()
                ->openable()
                ->panelLayout('grid')
                ->label('Product Images')
                ->reorderable()
                ->appendFiles()
                ->preserveFilenames()
                ->columnSpan(2),
        ]);
    }

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
