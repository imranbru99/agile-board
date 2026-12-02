<?php

namespace App\Filament\Desk;

use App\Filament\Desk\AgileCardResource\Pages;
use App\Models\AgileCard;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class AgileCardResource extends Resource
{
    protected static ?string $model = AgileCard::class;

    protected static ?string $navigationIcon = 'heroicon-o-view-columns';

    protected static ?string $navigationLabel = 'Agile';

    protected static ?string $modelLabel = 'Agile Board';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('story')->label('Story')->required()->maxLength(180),
                Forms\Components\Select::make('column')->label('Column')->options(['backlog' => 'Backlog', 'ready' => 'Ready', 'doing' => 'Doing', 'done' => 'Done'])->required(),
                Forms\Components\TextInput::make('points')->label('Points')->numeric(),
                Forms\Components\Toggle::make('ready')->label('Ready'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('story')->label('Story')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('column')->label('Column')->badge()->searchable(),
                Tables\Columns\TextColumn::make('points')->label('Points')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('ready')->label('Ready')->boolean(),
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
