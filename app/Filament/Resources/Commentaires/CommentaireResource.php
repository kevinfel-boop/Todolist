<?php

namespace App\Filament\Resources\Commentaires;

use App\Filament\Resources\Commentaires\Pages\CreateCommentaire;
use App\Filament\Resources\Commentaires\Pages\EditCommentaire;
use App\Filament\Resources\Commentaires\Pages\ListCommentaires;
use App\Filament\Resources\Commentaires\Pages\ViewCommentaire;
use App\Filament\Resources\Commentaires\Schemas\CommentaireForm;
use App\Filament\Resources\Commentaires\Schemas\CommentaireInfolist;
use App\Filament\Resources\Commentaires\Tables\CommentairesTable;
use App\Models\Commentaire;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class CommentaireResource extends Resource
{
    protected static ?string $model = Commentaire::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'Commentaire';

    public static function form(Schema $schema): Schema
    {
        return CommentaireForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return CommentaireInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CommentairesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCommentaires::route('/'),
            'create' => CreateCommentaire::route('/create'),
            'view' => ViewCommentaire::route('/{record}'),
            'edit' => EditCommentaire::route('/{record}/edit'),
        ];
    }
}
