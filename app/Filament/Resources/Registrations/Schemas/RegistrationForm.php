<?php

namespace App\Filament\Resources\Registrations\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class RegistrationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('full_name')
                    ->label('Nama Lengkap')
                    ->required(),
                TextInput::make('nim')
                    ->label('NIM')
                    ->required(),
                TextInput::make('faculty_major')
                    ->label('Fakultas / Program Studi')
                    ->required(),
                TextInput::make('phone')
                    ->label('Nomor WhatsApp')
                    ->tel()
                    ->required(),
                Select::make('interest')
                    ->label('Divisi Minat Utama')
                    ->options([
                        'nature' => 'Nature (Gunung Hutan, Panjat Tebing, Rafting)',
                        'art' => 'Art (Fotografi, Videografi, Musik, Jurnalistik)',
                        'organization' => 'Organization (Manajemen, Kepemimpinan)',
                    ])
                    ->required()
                    ->default('nature'),
                Select::make('status')
                    ->label('Status Seleksi')
                    ->options([
                        'pending' => 'Pending (Baru Mendaftar)',
                        'interview' => 'Wawancara',
                        'pra_diksar' => 'Pra-Diksar',
                        'diksar' => 'Pendidikan Dasar',
                        'accepted' => 'Diterima Menjadi Anggota',
                        'rejected' => 'Tidak Lolos',
                    ])
                    ->required()
                    ->default('pending'),
                Textarea::make('motivation')
                    ->label('Motivasi Bergabung')
                    ->required()
                    ->columnSpanFull(),
                Textarea::make('notes')
                    ->label('Catatan Pengurus / Pewawancara')
                    ->columnSpanFull(),
            ]);
    }
}
