<?php

namespace App\Filament\Books;

use App\Filament\Books\ManufacturingBudgetRecordResource\Pages;
use App\Models\ManufacturingBudgetRecord;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ManufacturingBudgetRecordResource extends Resource
{
    protected static ?string $model = ManufacturingBudgetRecord::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Manufacturing Budget';

    protected static ?string $modelLabel = 'Manufacturing Budget';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('budget_name')->label('Budget name')->required()->maxLength(180),
                Forms\Components\TextInput::make('period_label')->label('Period')->required()->maxLength(180),
                Forms\Components\TextInput::make('planned_amt')->label('Planned')->numeric(),
                Forms\Components\TextInput::make('qty_good')->label('Good quantity')->numeric(),
                Forms\Components\TextInput::make('unit_cost')->label('Unit cost')->numeric(),
                Forms\Components\Toggle::make('released')->label('Released'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('budget_name')->label('Budget name')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('period_label')->label('Period')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('planned_amt')->label('Planned')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('qty_good')->label('Good quantity')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('unit_cost')->label('Unit cost')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('released')->label('Released')->boolean(),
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
