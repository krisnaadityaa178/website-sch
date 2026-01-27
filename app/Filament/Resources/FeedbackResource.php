<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FeedbackResource\Pages;
use App\Models\Feedback;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class FeedbackResource extends Resource
{
    protected static ?string $model = Feedback::class;

    protected static ?string $navigationIcon = 'heroicon-o-chat-bubble-left-right';

    protected static ?string $navigationLabel = 'Masukan & Saran';

    protected static ?string $navigationGroup = 'Komunikasi';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Pengirim')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label('Nama')
                            ->disabled(),
                        Forms\Components\TextInput::make('email')
                            ->label('Email')
                            ->email()
                            ->disabled(),
                        Forms\Components\TextInput::make('phone')
                            ->label('No. Telepon')
                            ->disabled(),
                        Forms\Components\Select::make('type')
                            ->label('Tipe')
                            ->options([
                                'Saran' => 'Saran',
                                'Kritik' => 'Kritik',
                                'Pertanyaan' => 'Pertanyaan',
                                'Keluhan' => 'Keluhan',
                                'Pujian' => 'Pujian',
                            ])
                            ->disabled(),
                    ])->columns(2),
                
                Forms\Components\Section::make('Pesan')
                    ->schema([
                        Forms\Components\Textarea::make('message')
                            ->label('Pesan')
                            ->rows(5)
                            ->disabled(),
                    ]),
                
                Forms\Components\Section::make('Status & Respons Admin')
                    ->schema([
                        Forms\Components\Select::make('status')
                            ->label('Status')
                            ->options([
                                'pending' => 'Pending',
                                'reviewed' => 'Sudah Ditinjau',
                                'responded' => 'Sudah Direspons',
                                'featured' => 'Ditampilkan di Homepage',
                            ])
                            ->required()
                            ->default('pending'),
                        
                        Forms\Components\Textarea::make('admin_response')
                            ->label('Respons Admin')
                            ->rows(4)
                            ->placeholder('Tulis respons untuk feedback ini...'),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Nama')
                    ->searchable()
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('email')
                    ->label('Email')
                    ->searchable()
                    ->toggleable(),
                
                Tables\Columns\TextColumn::make('type')
                    ->label('Tipe')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Saran' => 'success',
                        'Kritik' => 'warning',
                        'Pertanyaan' => 'info',
                        'Keluhan' => 'danger',
                        'Pujian' => 'success',
                        default => 'gray',
                    })
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('message')
                    ->label('Pesan')
                    ->limit(50)
                    ->searchable(),
                
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'warning',
                        'reviewed' => 'info',
                        'responded' => 'success',
                        'featured' => 'primary',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'pending' => 'Pending',
                        'reviewed' => 'Ditinjau',
                        'responded' => 'Direspons',
                        'featured' => 'Featured',
                        default => $state,
                    })
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Tanggal Dikirim')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'pending' => 'Pending',
                        'reviewed' => 'Ditinjau',
                        'responded' => 'Direspons',
                        'featured' => 'Featured',
                    ]),
                
                Tables\Filters\SelectFilter::make('type')
                    ->label('Tipe')
                    ->options([
                        'Saran' => 'Saran',
                        'Kritik' => 'Kritik',
                        'Pertanyaan' => 'Pertanyaan',
                        'Keluhan' => 'Keluhan',
                        'Pujian' => 'Pujian',
                    ]),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    Tables\Actions\BulkAction::make('mark_as_reviewed')
                        ->label('Tandai Ditinjau')
                        ->icon('heroicon-o-check-circle')
                        ->requiresConfirmation()
                        ->action(fn ($records) => $records->each->update(['status' => 'reviewed'])),
                    Tables\Actions\BulkAction::make('mark_as_featured')
                        ->label('Tampilkan di Homepage')
                        ->icon('heroicon-o-star')
                        ->requiresConfirmation()
                        ->action(fn ($records) => $records->each->update(['status' => 'featured'])),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }
    
    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Section::make('Informasi Pengirim')
                    ->schema([
                        Infolists\Components\TextEntry::make('name')
                            ->label('Nama'),
                        Infolists\Components\TextEntry::make('email')
                            ->label('Email'),
                        Infolists\Components\TextEntry::make('phone')
                            ->label('No. Telepon'),
                        Infolists\Components\TextEntry::make('type')
                            ->label('Tipe')
                            ->badge()
                            ->color(fn (string $state): string => match ($state) {
                                'Saran' => 'success',
                                'Kritik' => 'warning',
                                'Pertanyaan' => 'info',
                                'Keluhan' => 'danger',
                                'Pujian' => 'success',
                                default => 'gray',
                            }),
                    ])->columns(2),
                
                Infolists\Components\Section::make('Pesan')
                    ->schema([
                        Infolists\Components\TextEntry::make('message')
                            ->label('Pesan')
                            ->columnSpanFull(),
                    ]),
                
                Infolists\Components\Section::make('Status & Respons')
                    ->schema([
                        Infolists\Components\TextEntry::make('status')
                            ->label('Status')
                            ->badge()
                            ->color(fn (string $state): string => match ($state) {
                                'pending' => 'warning',
                                'reviewed' => 'info',
                                'responded' => 'success',
                                'featured' => 'primary',
                                default => 'gray',
                            })
                            ->formatStateUsing(fn (string $state): string => match ($state) {
                                'pending' => 'Pending',
                                'reviewed' => 'Ditinjau',
                                'responded' => 'Direspons',
                                'featured' => 'Featured',
                                default => $state,
                            }),
                        Infolists\Components\TextEntry::make('admin_response')
                            ->label('Respons Admin')
                            ->columnSpanFull()
                            ->placeholder('Belum ada respons'),
                        Infolists\Components\TextEntry::make('created_at')
                            ->label('Tanggal Dikirim')
                            ->dateTime('d M Y H:i'),
                        Infolists\Components\TextEntry::make('responded_at')
                            ->label('Tanggal Direspons')
                            ->dateTime('d M Y H:i')
                            ->placeholder('-'),
                    ])->columns(2),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListFeedback::route('/'),
            'view' => Pages\ViewFeedback::route('/{record}'),
            'edit' => Pages\EditFeedback::route('/{record}/edit'),
        ];
    }
    
    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::where('status', 'pending')->count() ?: null;
    }
    
    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }
}