<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FollowResource\Pages;
use App\Filament\Resources\FollowResource\RelationManagers;
use App\Models\Follow;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class FollowResource extends Resource
{
    protected static ?string $model = Follow::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                //
                Forms\Components\Select::make('teacher_id')->relationship('teacher', 'name')->required(),
                Forms\Components\Select::make('student_id')->relationship('student', 'name')->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                //
                Tables\Columns\TextColumn::make('teacher.name')->sortable()->searchable(),
                Tables\Columns\TextColumn::make('student.name')->sortable()->searchable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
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
            'index' => Pages\ListFollows::route('/'),
            'create' => Pages\CreateFollow::route('/create'),
            'edit' => Pages\EditFollow::route('/{record}/edit'),
        ];
    }
}
