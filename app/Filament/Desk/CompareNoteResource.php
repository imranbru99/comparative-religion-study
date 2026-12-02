<?php

namespace App\Filament\Desk;

use App\Filament\Desk\CompareNoteResource\Pages;
use App\Models\CompareNote;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class CompareNoteResource extends Resource
{
    protected static ?string $model = CompareNote::class;

    protected static ?string $navigationIcon = 'heroicon-o-book-open';

    protected static ?string $navigationLabel = 'Study';

    protected static ?string $modelLabel = 'Comparative Religion Study';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('theme_name')->label('Theme')->required()->maxLength(180),
                Forms\Components\TextInput::make('first_tradition')->label('First tradition')->required()->maxLength(180),
                Forms\Components\TextInput::make('second_tradition')->label('Second tradition')->required()->maxLength(180),
                Forms\Components\DatePicker::make('studied_on')->label('Studied'),
                Forms\Components\Toggle::make('checked')->label('Checked with a teacher'),
                Forms\Components\TextInput::make('source_pair')->label('Sources')->required()->maxLength(180),
                Forms\Components\Textarea::make('finding')->label('What each says')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('theme_name')->label('Theme')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('first_tradition')->label('First tradition')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('second_tradition')->label('Second tradition')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('studied_on')->label('Studied')->date()->sortable(),
                Tables\Columns\IconColumn::make('checked')->label('Checked with a teacher')->boolean(),
                Tables\Columns\TextColumn::make('source_pair')->label('Sources')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('finding')->label('What each says')->limit(40)->toggleable(),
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
