<?php

namespace App\Filament\Desk;

use App\Filament\Desk\SacredBookResource\Pages;
use App\Models\SacredBook;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class SacredBookResource extends Resource
{
    protected static ?string $model = SacredBook::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-library';

    protected static ?string $navigationLabel = 'Library';

    protected static ?string $modelLabel = 'Sacred Texts Library';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('book_title')->label('Title')->required()->maxLength(180),
                Forms\Components\TextInput::make('tradition')->label('Tradition')->required()->maxLength(180),
                Forms\Components\TextInput::make('translation')->label('Translation')->required()->maxLength(180),
                Forms\Components\DatePicker::make('borrowed_on')->label('Borrowed'),
                Forms\Components\TextInput::make('borrower')->label('Borrower')->required()->maxLength(180),
                Forms\Components\Toggle::make('returned')->label('Returned'),
                Forms\Components\Textarea::make('care_note')->label('How the copy is handled')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('book_title')->label('Title')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('tradition')->label('Tradition')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('translation')->label('Translation')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('borrowed_on')->label('Borrowed')->date()->sortable(),
                Tables\Columns\TextColumn::make('borrower')->label('Borrower')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('returned')->label('Returned')->boolean(),
                Tables\Columns\TextColumn::make('care_note')->label('How the copy is handled')->limit(40)->toggleable(),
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
