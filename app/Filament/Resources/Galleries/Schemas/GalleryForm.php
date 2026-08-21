<?php

namespace App\Filament\Resources\Galleries\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class GalleryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->label('Judul Dokumentasi')
                    ->required(),
                Select::make('category')
                    ->label('Kategori')
                    ->options([
                        'alam' => 'Divisi Alam',
                        'seni' => 'Divisi Seni',
                        'organisasi' => 'Divisi Organisasi',
                        'diksar' => 'Pendidikan Dasar (Diksar)',
                    ])
                    ->required()
                    ->default('alam'),
                FileUpload::make('image_path')
                    ->label('Foto / Media')
                    ->image()
                    ->directory('galleries')
                    ->required(),
                Textarea::make('caption')
                    ->label('Deskripsi / Keterangan')
                    ->columnSpanFull(),
                DatePicker::make('event_date')
                    ->label('Tanggal Kegiatan'),
                Toggle::make('is_featured')
                    ->label('Tampilkan di Beranda')
                    ->required(),
            ]);
    }
}
