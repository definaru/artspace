<?php

namespace App\Filament\Resources\Documents;

use App\Filament\Resources\Documents\Pages\CreateDocument;
use App\Filament\Resources\Documents\Pages\EditDocument;
use App\Filament\Resources\Documents\Pages\ListDocuments;
use App\Filament\Resources\Documents\Pages\ViewDocument;
use App\Filament\Resources\Documents\Schemas\DocumentForm;
use App\Filament\Resources\Documents\Schemas\DocumentInfolist;
use App\Filament\Resources\Documents\Tables\DocumentsTable;
use App\Models\Document;
use Illuminate\Support\Facades\Storage;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use BackedEnum;
use UnitEnum;


class DocumentResource extends Resource
{

    protected static ?string $model = Document::class;
    protected static ?string $modelLabel = 'Документ';
    protected static ?string $pluralModelLabel = 'Документы';
    protected static string|UnitEnum|null $navigationGroup = 'Материалы';
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;
    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return DocumentForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return DocumentInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DocumentsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListDocuments::route('/'),
            'create' => CreateDocument::route('/create'),
            'view' => ViewDocument::route('/{record}'),
            'edit' => EditDocument::route('/{record}/edit'),
        ];
    }


    public static function mutateFormDataBeforeFill(array $data): array
    {
        $record = request()->route('record');
        if ($record) {
            $path = storage_path('app/public/documents/' . $record->slug . '.md');
            if (Storage::disk('public')->exists($path)) {
                $data['content'] = Storage::disk('public')->get($path);
            } else {
                $data['content'] = '';
            }
        }
        return $data;
    }


    public static function mutateFormDataBeforeSave(array $data): array
    {
        if (isset($data['content'])) {
            $slug = $data['slug'] ?? 'untitled';
            $path = storage_path('app/public/documents/' . $slug . '.md');
            //Storage::disk('public')->put($path, $data['content']);
            file_put_contents($path, $data['content']);
            //unset($data['content']);
        }
        return $data;
    }

}
