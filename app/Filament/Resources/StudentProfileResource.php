<?php

namespace App\Filament\Resources;

use App\Filament\Resources\StudentProfileResource\Pages;
use App\Models\StudentProfile;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use App\Models\User; // Assuming 'users' table exists for user_id
use App\Models\Level; // Assuming 'levels' table exists for level_id

class StudentProfileResource extends Resource
{
    protected static ?string $model = StudentProfile::class;

    protected static ?string $navigationIcon = 'heroicon-o-user'; // Changed icon to a user one

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Card::make()
                    ->schema([
                        // Foreign Keys
                        Select::make('user_id')
                            ->relationship('user', 'name') // Assumes the User model has a 'name' field
                            ->searchable()
                            ->preload()
                            ->required(),

                        Select::make('level_id')
                            ->relationship('level', 'name') // Assumes the Level model has a 'name' field
                            ->searchable()
                            ->preload()
                            ->required(),

                        // Profile Details
                        TextInput::make('wallet_balance')
                            ->label('Wallet Balance')
                            ->numeric()
                            ->prefix('$') // Assuming currency is in dollars or a local equivalent
                            ->required()
                            ->default(0)
                            ,

                        FileUpload::make('profile_picture')
                            ->label('Profile Picture')
                            ->image()
                            ->disk('public') // Adjust disk as necessary
                            ->directory('profile_pictures') // Adjust directory as necessary
                            ->nullable(),

                        DatePicker::make('date_of_birth')
                            ->label('Date of Birth')
                            ->required()
                            ->maxDate(now()),

                        Select::make('gender')
                            ->options([
                                'male' => 'Male',
                                'female' => 'Female',
                            ])
                            ->required(),

                        TextInput::make('address')
                            ->required(),
                            
                        TextInput::make('city')
                            ->required(),

                        TextInput::make('phone')
                            ->label('Student Phone')
                            ->tel()
                            ->required(),

                        TextInput::make('parent_phone')
                            ->label('Parent Phone')
                            ->tel()
                            ->required(),

                        TextInput::make('slug')
                            ->label('Slug (Unique ID)')
                            ->maxLength(10)
                            ->unique(ignoreRecord: true), // Ensures uniqueness on creation/update

                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('profile_picture')
                    ->label('Photo')
                    ->square(), // Makes the image column square

                TextColumn::make('user.name') // Assumes relationship and 'name' field
                    ->label('Student Name')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('level.name') // Assumes relationship and 'name' field
                    ->label('Level')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('wallet_balance')
                    ->label('Balance')
                    ->money('usd', true) // Format as currency, adjust 'usd' as needed
                    ->sortable(),
                
                TextColumn::make('city')
                    ->searchable(),

                TextColumn::make('phone')
                    ->label('Student Phone')
                    ->searchable(),
                
                TextColumn::make('parent_phone')
                    ->label('Parent Phone')
                    ->searchable(),

                TextColumn::make('slug')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true), // Hide by default

                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                // Example filter by level
                Tables\Filters\SelectFilter::make('level')
                    ->relationship('level', 'name')
                    ->preload(),
                
                // Example filter by gender
                Tables\Filters\SelectFilter::make('gender')
                    ->options([
                        'male' => 'Male',
                        'female' => 'Female',
                    ]),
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
            // Add relation managers here if needed
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListStudentProfiles::route('/'),
            'create' => Pages\CreateStudentProfile::route('/create'),
            'edit' => Pages\EditStudentProfile::route('/{record}/edit'),
        ];
    }
}