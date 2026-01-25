<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Pages\Page;
use Filament\Notifications\Notification;

class Settings extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static string $view = 'filament.pages.settings';

    protected static ?string $navigationLabel = 'Pengaturan Website';

    protected static ?string $title = 'Pengaturan Website';

    protected static ?string $navigationGroup = 'Pengaturan';

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill([
            'site_name' => Setting::get('site_name', ''),
            'site_tagline' => Setting::get('site_tagline', ''),
            'site_description' => Setting::get('site_description', ''),
            'total_students' => Setting::get('total_students', '0'),
            'total_teachers' => Setting::get('total_teachers', '0'),
            'total_achievements' => Setting::get('total_achievements', '0'),
            'footer_about' => Setting::get('footer_about', ''),
        ]);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Umum')
                    ->schema([
                        Forms\Components\TextInput::make('site_name')
                            ->label('Nama Website')
                            ->required()
                            ->maxLength(255),

                        Forms\Components\TextInput::make('site_tagline')
                            ->label('Tagline')
                            ->maxLength(255),

                        Forms\Components\Textarea::make('site_description')
                            ->label('Deskripsi Website')
                            ->rows(3),
                    ]),

                Forms\Components\Section::make('Statistik')
                    ->schema([
                        Forms\Components\TextInput::make('total_students')
                            ->label('Total Siswa')
                            ->numeric()
                            ->required()
                            ->default(0),

                        Forms\Components\TextInput::make('total_teachers')
                            ->label('Total Guru')
                            ->numeric()
                            ->required()
                            ->default(0),

                        Forms\Components\TextInput::make('total_achievements')
                            ->label('Total Prestasi')
                            ->numeric()
                            ->required()
                            ->default(0),
                    ])
                    ->columns(3),

                Forms\Components\Section::make('Footer')
                    ->schema([
                        Forms\Components\Textarea::make('footer_about')
                            ->label('Tentang (Footer)')
                            ->rows(3)
                            ->helperText('Teks yang akan ditampilkan di footer website'),
                    ]),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();

        foreach ($data as $key => $value) {
            Setting::set($key, $value);
        }

        Notification::make()
            ->title('Pengaturan berhasil disimpan')
            ->success()
            ->send();
    }
}