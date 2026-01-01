<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LessonPurchaseResource\Pages;
use App\Filament\Resources\LessonPurchaseResource\RelationManagers;
use App\Models\LessonPurchase;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class LessonPurchaseResource extends Resource
{
    protected static ?string $model = LessonPurchase::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                //
                Forms\Components\Select::make('student_id')->relationship('student.user', 'name')->required(),
                Forms\Components\Select::make('lesson_id')->relationship('lesson', 'title')->required(),
                Forms\Components\DatePicker::make('purchase_date')->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('student.user.name'),
                Tables\Columns\TextColumn::make('lesson.title'),
                Tables\Columns\TextColumn::make('purchase_date'),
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
            'index' => Pages\ListLessonPurchases::route('/'),
            'create' => Pages\CreateLessonPurchase::route('/create'),
            'edit' => Pages\EditLessonPurchase::route('/{record}/edit'),
        ];
    }
}
