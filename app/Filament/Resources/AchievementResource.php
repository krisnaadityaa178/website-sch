<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AchievementResource\Pages;
use App\Models\Achievement;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class AchievementResource extends Resource
{
    protected static ?string $model = Achievement::class;

    protected static ?string $navigationIcon = 'heroicon-o-trophy';

    protected static ?string $navigationLabel = 'Prestasi';

    protected static ?string $navigationGroup = 'Konten Website';

    protected static ?int $navigationSort = 4;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Prestasi')
                    ->schema([
                        Forms\Components\TextInput::make('title')
                            ->label('Judul Prestasi')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),

                        Forms\Components\Select::make('category')
                            ->label('Kategori')
                            ->options([
                                'akademik' => 'Akademik',
                                'non-akademik' => 'Non-Akademik',
                                'lainnya' => 'Lainnya',
                            ])
                            ->required()
                            ->default('akademik'),

                        Forms\Components\DatePicker::make('achievement_date')
                            ->label('Tanggal Prestasi')
                            ->native(false),

                        Forms\Components\TextArea::make('description')
                            ->label('Deskripsi')
                            ->required()
                            ->rows(4)
                            ->columnSpanFull(),

                        Forms\Components\FileUpload::make('image')
                            ->label('Foto')
                            ->image()
                            ->required()
                            ->directory('achievements')
                            ->imageEditor()
                            ->maxSize(2048)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Detail Prestasi')
                    ->schema([
                        Forms\Components\TextInput::make('student_name')
                            ->label('Nama Siswa/Tim')
                            ->maxLength(255),

                        Forms\Components\TextInput::make('competition')
                            ->label('Nama Lomba/Kompetisi')
                            ->maxLength(255),

                        Forms\Components\TextInput::make('rank')
                            ->label('Peringkat/Juara')
                            ->maxLength(255)
                            ->placeholder('Contoh: Juara 1, Finalis, dll'),
                    ])
                    ->columns(3),

                Forms\Components\Section::make('Pengaturan')
                    ->schema([
                        Forms\Components\TextInput::make('order')
                            ->label('Urutan')
                            ->numeric()
                            ->default(0),

                        Forms\Components\Toggle::make('is_active')
                            ->label('Aktif')
                            ->default(true),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image')
                    ->label('Foto')
                    ->size(60),

                Tables\Columns\TextColumn::make('title')
                    ->label('Judul')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->limit(40),

                Tables\Columns\TextColumn::make('category')
                    ->label('Kategori')
                    ->badge()
                    ->colors([
                        'primary' => 'akademik',
                        'success' => 'non-akademik',
                        'warning' => 'lainnya',
                    ])
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'akademik' => 'Akademik',
                        'non-akademik' => 'Non-Akademik',
                        'lainnya' => 'Lainnya',
                        default => $state,
                    }),

                Tables\Columns\TextColumn::make('student_name')
                    ->label('Siswa/Tim')
                    ->limit(30)
                    ->toggleable(),

                Tables\Columns\TextColumn::make('rank')
                    ->label('Peringkat')
                    ->badge()
                    ->color('success'),

                Tables\Columns\TextColumn::make('achievement_date')
                    ->label('Tanggal')
                    ->date('d M Y')
                    ->sortable(),

                Tables\Columns\ToggleColumn::make('is_active')
                    ->label('Aktif'),
            ])
            ->defaultSort('achievement_date', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('category')
                    ->label('Kategori')
                    ->options([
                        'akademik' => 'Akademik',
                        'non-akademik' => 'Non-Akademik',
                        'lainnya' => 'Lainnya',
                    ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAchievements::route('/'),
            'create' => Pages\CreateAchievement::route('/create'),
            'edit' => Pages\EditAchievement::route('/{record}/edit'),
        ];
    }
}