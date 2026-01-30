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
        return $form->schema([

            /* ===============================
             *  SECTION: BASIC INFO
             * =============================== */
            Forms\Components\Section::make('Informasi Dasar')
                ->schema([
                    Forms\Components\Select::make('type')
                        ->label('Tipe Konten')
                        ->options([
                            'profile' => 'Profil Sekolah',
                            'vision_mission' => 'Visi, Misi & Nilai',
                            'advantages' => 'Keunggulan Sekolah',
                            'structure' => 'Struktur Organisasi',
                        ])
                        ->required()
                        ->unique(ignoreRecord: true)
                        ->reactive()
                        ->helperText('Setiap tipe konten hanya boleh memiliki satu data'),

                    Forms\Components\TextInput::make('title')
                        ->label('Judul')
                        ->required()
                        ->maxLength(255)
                        ->columnSpanFull(),

                    Forms\Components\FileUpload::make('image')
                        ->label('Gambar')
                        ->image()
                        ->directory('about')
                        ->imageEditor()
                        ->maxSize(2048)
                        ->columnSpanFull(),
                ])
                ->columns(2),

            /* ===============================
             *  SECTION: VISION MISSION
             * =============================== */
            Forms\Components\Section::make('Konten Visi, Misi & Nilai')
                ->schema([
                    Forms\Components\Placeholder::make('vision_info')
                        ->content('Konten ini akan ditampilkan pada halaman Visi, Misi & Nilai sekolah.')
                        ->columnSpanFull(),

                    Forms\Components\Textarea::make('introduction')
                        ->label('Pendahuluan Sekolah')
                        ->rows(4)
                        ->helperText('Deskripsi singkat tentang sekolah')
                        ->columnSpanFull(),

                    Forms\Components\Textarea::make('vision')
                        ->label('Visi Sekolah')
                        ->rows(4)
                        ->required(fn ($get) => $get('type') === 'vision_mission')
                        ->columnSpanFull(),

                    Forms\Components\Textarea::make('mission')
                        ->label('Misi Sekolah')
                        ->rows(6)
                        ->required(fn ($get) => $get('type') === 'vision_mission')
                        ->helperText('Pisahkan setiap poin misi dengan baris baru')
                        ->columnSpanFull(),

                    Forms\Components\Textarea::make('values')
                        ->label('Nilai-Nilai Sekolah')
                        ->rows(6)
                        ->required(fn ($get) => $get('type') === 'vision_mission')
                        ->helperText('Pisahkan setiap nilai dengan baris baru')
                        ->columnSpanFull(),

                    // SAFETY NET: content auto-filled (DB aman)
                    Forms\Components\Hidden::make('content')
                        ->default('-'),
                ])
                ->visible(fn ($get) => $get('type') === 'vision_mission')
                ->collapsible(),

            /* ===============================
             *  SECTION: GENERIC CONTENT
             * =============================== */
            Forms\Components\Section::make('Konten Umum')
                ->schema([
                    Forms\Components\RichEditor::make('content')
                        ->label('Isi Konten')
                        ->required(fn ($get) => $get('type') !== 'vision_mission')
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

                    Forms\Components\KeyValue::make('meta_data')
                        ->label('Data Tambahan')
                        ->helperText('Opsional, format key-value')
                        ->columnSpanFull(),
                ])
                ->visible(fn ($get) => $get('type') !== 'vision_mission')
                ->collapsible(),

            /* ===============================
             *  SECTION: SETTINGS
             * =============================== */
            Forms\Components\Section::make('Pengaturan')
                ->schema([
                    Forms\Components\Toggle::make('is_active')
                        ->label('Aktif')
                        ->default(true),
                ]),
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
                        'info' => 'advantages',
                        'warning' => 'structure',
                    ])
                    ->formatStateUsing(fn (string $state) => match ($state) {
                        'profile' => 'Profil',
                        'vision_mission' => 'Visi, Misi & Nilai',
                        'advantages' => 'Keunggulan',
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
            ->defaultSort('type');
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
