<?php

namespace App\Filament\Desk;

use App\Filament\Desk\CustomReportResource\Pages;
use App\Models\CustomReport;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class CustomReportResource extends Resource
{
    protected static ?string $model = CustomReport::class;

    protected static ?string $navigationIcon = 'heroicon-o-table-cells';

    protected static ?string $navigationLabel = 'Custom reports';

    protected static ?string $modelLabel = 'Custom Reports';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('name')->label('Report')->required()->maxLength(180),
                Forms\Components\TextInput::make('filter')->label('Filter')->required()->maxLength(180),
                Forms\Components\TextInput::make('audience')->label('For')->required()->maxLength(180),
                Forms\Components\Toggle::make('saved')->label('Saved'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->label('Report')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('filter')->label('Filter')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('audience')->label('For')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('saved')->label('Saved')->boolean(),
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
