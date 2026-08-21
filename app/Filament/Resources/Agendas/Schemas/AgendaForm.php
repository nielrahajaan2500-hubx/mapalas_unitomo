<?php

namespace App\Filament\Resources\Agendas\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class AgendaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->label('Nama Kegiatan / Ekspedisi')
                    ->required(),
                TextInput::make('location')
                    ->label('Lokasi Kegiatan')
                    ->required(),
                DateTimePicker::make('start_date')
                    ->label('Waktu Mulai')
                    ->required(),
                DateTimePicker::make('end_date')
                    ->label('Waktu Selesai'),
                Textarea::make('description')
                    ->label('Deskripsi & Rincian Agenda')
                    ->columnSpanFull(),
                Select::make('status')
                    ->label('Status')
                    ->options([
                        'upcoming' => 'Akan Datang (Upcoming)',
                        'ongoing' => 'Sedang Berlangsung (Ongoing)',
                        'completed' => 'Selesai (Completed)',
                    ])
                    ->required()
                    ->default('upcoming'),
            ]);
    }
}
