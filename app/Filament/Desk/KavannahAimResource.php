<?php

namespace App\Filament\Desk;

use App\Filament\Desk\KavannahAimResource\Pages;
use App\Models\KavannahAim;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class KavannahAimResource extends Resource
{
    protected static ?string $model = KavannahAim::class;

    protected static ?string $navigationIcon = 'heroicon-o-flag';

    protected static ?string $navigationLabel = 'Aims';

    protected static ?string $modelLabel = 'Jewish Goals Tracker';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('aim_name')->label('Aim')->required()->maxLength(180),
                Forms\Components\DatePicker::make('review_on')->label('Review'),
                Forms\Components\TextInput::make('proof')->label('Proof')->required()->maxLength(180),
                Forms\Components\TextInput::make('chavruta')->label('Chavruta')->required()->maxLength(180),
                Forms\Components\Toggle::make('seen')->label('Seen'),
                Forms\Components\TextInput::make('weeks')->label('Weeks')->numeric(),
                Forms\Components\Textarea::make('review')->label('Review')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('aim_name')->label('Aim')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('review_on')->label('Review')->date()->sortable(),
                Tables\Columns\TextColumn::make('proof')->label('Proof')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('chavruta')->label('Chavruta')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('seen')->label('Seen')->boolean(),
                Tables\Columns\TextColumn::make('weeks')->label('Weeks')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('review')->label('Review')->limit(40)->toggleable(),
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
