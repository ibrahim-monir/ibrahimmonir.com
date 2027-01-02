<?php

namespace App\Filament\Resources\OutreachLeads\Schemas;

use App\Models\OutreachLead;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class OutreachLeadForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Grid::make(2)->schema([
                    Section::make('Business')->schema([
                        TextInput::make('business_name')->required()->maxLength(255),
                        TextInput::make('niche')->maxLength(255),
                        TextInput::make('country')->maxLength(100),
                        TextInput::make('city')->maxLength(100),
                        TextInput::make('website')->url()->maxLength(255),
                        Select::make('website_status')
                            ->options(array_combine(
                                OutreachLead::WEBSITE_STATUSES,
                                ['No website', 'Outdated', 'Slow', 'No e-commerce', 'OK'],
                            )),
                    ]),
                    Section::make('Contact & Pipeline')->schema([
                        TextInput::make('email')->email()->required()
                            ->unique(ignoreRecord: true)->maxLength(255),
                        TextInput::make('email_source_url')->url()->maxLength(255)
                            ->helperText('Where this public business email was found.'),
                        TextInput::make('phone_whatsapp')->maxLength(50),
                        TextInput::make('social_url')->url()->maxLength(255),
                        Select::make('suggested_service')->options([
                            'website' => 'Website',
                            'ecommerce' => 'E-commerce',
                            'redesign' => 'Redesign',
                            'business-system' => 'Business system / POS / CRM',
                            'saas-mvp' => 'SaaS / MVP',
                            'white-label' => 'White-label development',
                            'School website + online admission' => 'School website + online admission',
                            'School management software' => 'School management software',
                            'Admission / enquiry system' => 'Admission / enquiry system',
                            'Website redesign' => 'Website redesign',
                            'Student result / notice portal' => 'Student result / notice portal',
                            'Website + admission system' => 'Website + admission system',
                            'Custom web application' => 'Custom web application',
                        ]),
                        Select::make('priority')
                            ->options(['high' => 'High', 'medium' => 'Medium', 'low' => 'Low'])
                            ->default('medium')->required(),
                        Select::make('status')
                            ->options(array_combine(
                                OutreachLead::STATUSES,
                                array_map(fn ($s) => ucfirst(str_replace('_', ' ', $s)), OutreachLead::STATUSES),
                            ))
                            ->default('new')->required(),
                        TextInput::make('score')->numeric()->default(0),
                        DateTimePicker::make('next_followup_at')->native(false),
                    ]),
                ]),
                Section::make('Notes')->schema([
                    Textarea::make('relevance_note')->rows(2)
                        ->helperText('Why this lead is relevant / personalization hook.'),
                    Textarea::make('notes')->rows(3),
                ]),
            ]);
    }
}
