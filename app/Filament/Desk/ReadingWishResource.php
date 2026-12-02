<?php

namespace App\Filament\Desk;

use App\Filament\Desk\ReadingWishResource\Pages;
use App\Models\ReadingWish;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ReadingWishResource extends Resource
{
    protected static ?string $model = ReadingWish::class;

    protected static ?string $navigationIcon = 'heroicon-o-book-open';

    protected static ?string $navigationLabel = 'To read';

    protected static ?string $modelLabel = 'Reading List';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('book')->label('Book')->required()->maxLength(180),
                Forms\Components\TextInput::make('suggested_by')->label('Suggested by')->required()->maxLength(180),
                Forms\Components\Select::make('want')->label('Want')->options(['curious' => 'Curious', 'soon' => 'Soon', 'now' => 'Now'])->required(),
                Forms\Components\Textarea::make('note')->label('Note')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('book')->label('Book')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('suggested_by')->label('Suggested by')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('want')->label('Want')->badge()->searchable(),
                Tables\Columns\TextColumn::make('note')->label('Note')->limit(40)->toggleable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRecords::route('/'),
            'create' => Pages\CreateRecord::route('/create'),
            'edit' => Pages\EditRecord::route('/{record}/edit'),
        ];
    }
}
