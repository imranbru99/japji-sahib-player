<?php

namespace App\Filament\Desk;

use App\Filament\Desk\JapjiPlayResource\Pages;
use App\Models\JapjiPlay;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class JapjiPlayResource extends Resource
{
    protected static ?string $model = JapjiPlay::class;

    protected static ?string $navigationIcon = 'heroicon-o-musical-note';

    protected static ?string $navigationLabel = 'Japji';

    protected static ?string $modelLabel = 'Japji Sahib Player';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('reciter_name')->label('Reciter')->required()->maxLength(180),
                Forms\Components\DatePicker::make('heard_on')->label('Heard'),
                Forms\Components\TextInput::make('paused_pauri')->label('Paused pauri')->numeric(),
                Forms\Components\Toggle::make('finished')->label('Finished'),
                Forms\Components\Toggle::make('at_amrit_vela')->label('Amrit vela'),
                Forms\Components\TextInput::make('source_name')->label('Source')->required()->maxLength(180),
                Forms\Components\Textarea::make('note')->label('Note')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('reciter_name')->label('Reciter')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('heard_on')->label('Heard')->date()->sortable(),
                Tables\Columns\TextColumn::make('paused_pauri')->label('Paused pauri')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('finished')->label('Finished')->boolean(),
                Tables\Columns\IconColumn::make('at_amrit_vela')->label('Amrit vela')->boolean(),
                Tables\Columns\TextColumn::make('source_name')->label('Source')->searchable()->sortable(),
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
