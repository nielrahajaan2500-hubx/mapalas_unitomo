<?php

namespace App\Filament\Resources\Articles\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ArticleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->label('Judul Artikel')
                    ->required()
                    ->live(onBlur: true),
                TextInput::make('slug')
                    ->label('Slug URL')
                    ->required(),
                TextInput::make('category')
                    ->label('Kategori')
                    ->required()
                    ->default('Berita'),
                FileUpload::make('thumbnail')
                    ->label('Sampul Artikel')
                    ->image()
                    ->directory('articles'),
                RichEditor::make('content')
                    ->label('Konten Artikel')
                    ->required()
                    ->columnSpanFull(),
                Select::make('author_id')
                    ->label('Penulis')
                    ->relationship('author', 'name'),
                DateTimePicker::make('published_at')
                    ->label('Waktu Publikasi'),
            ]);
    }
}
