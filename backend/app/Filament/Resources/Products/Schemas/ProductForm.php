<?php

namespace App\Filament\Resources\Products\Schemas;

use App\Filament\Support\MediaSelect;
use App\Models\Media;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ProductForm
{
    public static function categories(): array
    {
        return [
            'android-app' => 'Android App',
            'wordpress'   => 'WordPress',
            'woocommerce' => 'WooCommerce',
            'theme'       => 'Theme',
            'plugin'      => 'Plugin',
            'system'      => 'System',
            'script'      => 'Script',
        ];
    }

    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Grid::make(2)->schema([
                    Section::make('Product Info')
                        ->description('Save korlei landing page auto toiri: ibrahimmonir.com/products/{slug}')
                        ->schema([
                            TextInput::make('title')
                                ->required()
                                ->maxLength(255)
                                ->live(onBlur: true)
                                ->afterStateUpdated(fn ($state, callable $set) => $set('slug', Str::slug($state))),

                            TextInput::make('slug')->required()->unique(ignoreRecord: true),

                            Select::make('category')
                                ->options(self::categories())
                                ->required(),

                            TextInput::make('price')->numeric()->prefix('$')->default(0)->required(),
                            TextInput::make('price_label')
                                ->label('Price Label (landing-e dekhabe)')
                                ->placeholder('Free / Ask / $49 — khali rakhle price theke hobe')
                                ->maxLength(50),
                            TextInput::make('sort_order')->label('Sort Order')->numeric()->default(0),
                            Toggle::make('is_featured')->label('Featured')->default(false),
                            Toggle::make('is_active')->label('Active')->default(true),
                        ]),

                    Section::make('Landing Page')->schema([
                        MediaSelect::make('image')->label('Banner Image'),
                        MediaSelect::make('logo')->label('Logo'),
                        Textarea::make('short_desc')->label('Short Description')->rows(3),
                        TextInput::make('tags')
                            ->label('Tags (comma diye)')
                            ->placeholder('WordPress, PHP'),
                        Textarea::make('features')
                            ->label('Features (proti line-e ekta)')
                            ->rows(5),
                        Textarea::make('faqs')
                            ->label('FAQ (proti line-e: Question|Answer)')
                            ->rows(4),
                    ]),
                ]),

                Section::make('CTA Button (click/download track hobe)')->schema([
                    Grid::make(3)->schema([
                        TextInput::make('cta_label')
                            ->label('Button Text')
                            ->placeholder('Download App · Free'),
                        TextInput::make('cta_url')
                            ->label('Button Link')
                            ->placeholder('https://github.com/... ba /amanat'),
                        Select::make('cta_type')
                            ->label('CTA Type')
                            ->options([
                                'download' => 'Download (download count hobe)',
                                'github'   => 'GitHub (download count hobe)',
                                'demo'     => 'Demo / Landing (sudhu click)',
                                'request'  => 'On Request (sudhu click)',
                            ])
                            ->default('download')
                            ->required(),
                    ]),
                    Grid::make(2)->schema([
                        TextInput::make('preview_url')->label('Preview URL')->url()->nullable(),
                        TextInput::make('demo_url')->label('Demo URL')->url()->nullable(),
                    ]),
                ]),

                Section::make('Full Description')->schema([
                    RichEditor::make('description')
                        ->toolbarButtons(['bold', 'italic', 'underline', 'h2', 'h3', 'bulletList', 'orderedList', 'link', 'redo', 'undo'])
                        ->fileAttachmentsDisk('public')
                        ->fileAttachmentsVisibility('public')
                        ->saveUploadedFileAttachmentUsing(fn ($file) => Media::storeUploadedFile($file)->path)
                        ->columnSpanFull(),
                ]),
            ]);
    }
}
