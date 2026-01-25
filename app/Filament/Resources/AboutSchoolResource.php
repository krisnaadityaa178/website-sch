<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AboutSchoolResource\Pages;
use App\Models\AboutSchool;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class AboutSchoolResource extends Resource
{
    protected static ?string $model = AboutSchool::class;

    protected static ?string $navigationIcon = 'heroicon-o-information-circle';

    protected static ?string $navigationLabel = 'Profil Sekolah';

    protected static ?string $navigationGroup = 'Manajemen Sekolah';

    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make()
                    ->schema([
                        Forms\Components\Select::make('type')
                            ->label('Tipe Konten')
                            ->options([
                                'profile' => 'Profil Sekolah',
                                'vision_mission' => 'Visi & Misi',
                                'history' => 'Sejarah',
                                'structure' => 'Struktur Organisasi',
                            ])
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->helperText('Setiap tipe hanya boleh ada 1 data'),

                        Forms\Components\TextInput::make('title')
                            ->label('Judul')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),

                        Forms\Components\RichEditor::make('content')
                            ->label('Konten')
                            ->required()
                            ->toolbarButtons([
                                'bold',
                                'italic',
                                'underline',
                                'heading',
                                'bulletList',
                                'orderedList',
                                'link',
                                'blockquote',
                            ])
                            ->columnSpanFull(),

                        Forms\Components\FileUpload::make('image')
                            ->label('Gambar')
                            ->image()
                            ->directory('about')
                            ->imageEditor()
                            ->maxSize(2048)
                            ->columnSpanFull(),

                        Forms\Components\KeyValue::make('meta_data')
                            ->label('Data Tambahan')
                            ->helperText('Untuk visi/misi bisa menggunakan format: visi_1, visi_2, misi_1, misi_2, dst.')
                            ->columnSpanFull(),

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
                Tables\Columns\TextColumn::make('type')
                    ->label('Tipe')
                    ->badge()
                    ->colors([
                        'primary' => 'profile',
                        'success' => 'vision_mission',
                        'info' => 'history',
                        'warning' => 'structure',
                    ])
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'profile' => 'Profil',
                        'vision_mission' => 'Visi & Misi',
                        'history' => 'Sejarah',
                        'structure' => 'Struktur',
                        default => $state,
                    }),

                Tables\Columns\TextColumn::make('title')
                    ->label('Judul')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                Tables\Columns\ImageColumn::make('image')
                    ->label('Gambar')
                    ->size(60),

                Tables\Columns\ToggleColumn::make('is_active')
                    ->label('Aktif'),

                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Terakhir Diubah')
                    ->dateTime('d M Y, H:i')
                    ->sortable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->defaultSort('type', 'asc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAboutSchools::route('/'),
            'create' => Pages\CreateAboutSchool::route('/create'),
            'edit' => Pages\EditAboutSchool::route('/{record}/edit'),
        ];
    }
}