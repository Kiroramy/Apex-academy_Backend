<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PackagePurchaseResource\Pages;
use App\Filament\Resources\PackagePurchaseResource\RelationManagers;
use App\Models\PackagePurchase;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class PackagePurchaseResource extends Resource
{
    protected static ?string $model = PackagePurchase::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                //
                Forms\Components\Select::make('student_id')->relationship('student.user', 'name')->required(),
                Forms\Components\Select::make('package_id')->relationship('package', 'name')->required(),
                Forms\Components\DatePicker::make('purchase_date')->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('student.name'),
                Tables\Columns\TextColumn::make('package.name'),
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
            'index' => Pages\ListPackagePurchases::route('/'),
            'create' => Pages\CreatePackagePurchase::route('/create'),
            'edit' => Pages\EditPackagePurchase::route('/{record}/edit'),
        ];
    }
}
