<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LessonResource\Pages;
use App\Filament\Resources\LessonResource\RelationManagers;
use App\Models\Lesson;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class LessonResource extends Resource
{
    protected static ?string $model = Lesson::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                //
                Forms\Components\TextInput::make('title')->required(),
                Forms\Components\TextInput::make('description')->required(),
                Forms\Components\TextInput::make('lesson_url')->required(),
                Forms\Components\FileUpload::make('lesson_img')->required()
                ->directory('lesson_images')
                ->image(),
                Forms\Components\TextInput::make('duration')->required(),
Forms\Components\Select::make('teacher_id')
    ->options(function () {
        // يرجع array بالشكل [id => name]
        return \App\Models\TeacherProfile::with('user')->get()->pluck('user.name', 'id')->toArray();
    })
    ->searchable() // اختياري لتسهيل البحث
    ->required()
    ->label('Teacher Name'),
            
                Forms\Components\Select::make('subject_id')->relationship('subject', 'name')->required(),
                Forms\Components\Select::make('level_id')->relationship('level', 'name')->required(),
               /*
                               Forms\Components\TextInput::make('homework_form_id')->relationship('homework_form', 'name')->required(),

               Forms\Components\TextInput::make('exam_form_id')->relationship('exam_form', 'name')->required(),
                */
                Forms\Components\TextInput::make('price')->required(),
                    

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                //
                Tables\Columns\TextColumn::make('title')->sortable()->searchable(),
                Tables\Columns\TextColumn::make('description')->limit(50)->sortable(),
                Tables\Columns\ImageColumn::make('lesson_img_url')->sortable(),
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
            'index' => Pages\ListLessons::route('/'),
            'create' => Pages\CreateLesson::route('/create'),
            'edit' => Pages\EditLesson::route('/{record}/edit'),
        ];
    }
}
