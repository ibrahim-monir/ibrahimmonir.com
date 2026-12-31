<?php

namespace App\Filament\Resources\OutreachTemplates\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class OutreachTemplateForm
{
    public static function configure(Schema $schema): Schema
    {
        $variables = 'Variables: {business_name} {niche} {website_issue} {service} '
            . '{price_from} {proposal_url} — replaced per lead when sending. '
            . 'The unsubscribe footer is added automatically; do not add it here.';

        return $schema->columns(1)->components([
            Section::make('Template')->schema([
                TextInput::make('name')->required()->unique(ignoreRecord: true)->maxLength(255),
                Select::make('language')
                    ->options(['bn' => 'Bangla (BN)', 'en' => 'English (EN)'])
                    ->default('bn')->required(),
                TextInput::make('segment')->maxLength(100)
                    ->helperText('e.g. no-website, ecommerce, agency, saas'),
                Toggle::make('is_active')->default(true),
                TextInput::make('subject')->required()->maxLength(255)->helperText($variables),
                Textarea::make('body')->required()->rows(14)->helperText($variables),
            ]),
        ]);
    }
}
