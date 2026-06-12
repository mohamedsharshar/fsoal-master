<?php

namespace Modules\Adminpanel\Filament\Resources\AuditResource\Pages;

use Modules\Adminpanel\Filament\Resources\AuditResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;
use Filament\Infolists\Infolist;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\KeyValueEntry;
use Filament\Infolists\Components\Grid;
use Filament\Infolists\Components\Group;
use Filament\Actions\Action;

class ViewAudit extends ViewRecord
{
    protected static string $resource = AuditResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('back')
                ->label(__('ms_lang.back_to_list'))
                ->icon('heroicon-o-arrow-left')
                ->url(fn () => static::getResource()::getUrl('index'))
                ->color('gray'),
        ];
    }

    public function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Section::make(__('ms_lang.audit_details'))
                    ->icon('heroicon-o-document-magnifying-glass')
                    ->collapsible()
                    ->extraAttributes(['class' => 'bg-white shadow-sm rounded-lg p-6'])
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                TextEntry::make('id')
                                    ->label('ID')
                                    ->icon('heroicon-o-identification')
                                    ->columnSpan(1),

                                TextEntry::make('event')
                                    ->label(__('ms_lang.event'))
                                    ->icon('heroicon-o-flag')
                                    ->badge()
                                    ->color(fn (string $state): string => match ($state) {
                                        'created' => 'success',
                                        'updated' => 'warning',
                                        'deleted' => 'danger',
                                        'restored' => 'info',
                                        default => 'gray',
                                    })
                                    ->columnSpan(1),

                                TextEntry::make('created_at')
                                    ->label(__('ms_lang.date'))
                                    ->icon('heroicon-o-calendar')
                                    ->dateTime()
                                    ->columnSpan(1),
                            ]),

                        Grid::make(2)
                            ->schema([
                                TextEntry::make('user.name')
                                    ->label(__('ms_lang.user'))
                                    ->icon('heroicon-o-user')
                                    ->default('N/A')
                                    ->hidden(fn ($record) => empty($record->user))
                                    ->columnSpan(1),

                                TextEntry::make('user_type')
                                    ->label(__('ms_lang.user_type'))
                                    ->icon('heroicon-o-user-group')
                                    ->default('N/A')
                                    ->hidden(fn ($record) => empty($record->user_type))
                                    ->columnSpan(1),
                            ]),

                        Grid::make(2)
                            ->schema([
                                TextEntry::make('auditable_type')
                                    ->label(__('ms_lang.model_type'))
                                    ->icon('heroicon-o-cube')
                                    ->formatStateUsing(fn ($state) => class_basename($state))
                                    ->default('N/A')
                                    ->hidden(fn ($record) => empty($record->auditable_type))
                                    ->columnSpan(1),

                                TextEntry::make('auditable_id')
                                    ->label(__('ms_lang.model_id'))
                                    ->icon('heroicon-o-hashtag')
                                    ->default('N/A')
                                    ->hidden(fn ($record) => empty($record->auditable_id))
                                    ->columnSpan(1),
                            ]),

                        Grid::make(2)
                            ->schema([
                                TextEntry::make('ip_address')
                                    ->label(__('ms_lang.ip_address'))
                                    ->icon('heroicon-o-globe-alt')
                                    ->default('N/A')
                                    ->hidden(fn ($record) => empty($record->ip_address))
                                    ->columnSpan(1),

                                TextEntry::make('user_agent')
                                    ->label(__('ms_lang.user_agent'))
                                    ->icon('heroicon-o-computer-desktop')
                                    ->default('N/A')
                                    ->hidden(fn ($record) => empty($record->user_agent))
                                    ->columnSpan(1),
                            ]),

                        TextEntry::make('url')
                            ->label(__('ms_lang.url'))
                            ->icon('heroicon-o-link')
                            ->default('N/A')
                            ->hidden(fn ($record) => empty($record->url))
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Section::make(__('ms_lang.old_values'))
                    ->icon('heroicon-o-archive-box')
                    ->collapsible()
                    ->collapsed(fn ($record) => empty($record->old_values))
                    ->extraAttributes(['class' => 'bg-white shadow-sm rounded-lg p-6'])
                    ->schema([
                        KeyValueEntry::make('old_values')
                            ->label('')
                            ->keyLabel(__('ms_lang.field'))
                            ->valueLabel(__('ms_lang.old_value'))
                            ->columnSpanFull()
                    ])
                    ->description(fn ($record) => empty($record->old_values) ? __('ms_lang.no_old_values') : null),

                Section::make(__('ms_lang.new_values'))
                    ->icon('heroicon-o-sparkles')
                    ->collapsible()
                    ->collapsed(fn ($record) => empty($record->new_values))
                    ->extraAttributes(['class' => 'bg-white shadow-sm rounded-lg p-6'])
                    ->schema([
                        KeyValueEntry::make('new_values')
                            ->label('')
                            ->keyLabel(__('ms_lang.field'))
                            ->valueLabel(__('ms_lang.new_value'))
                            ->columnSpanFull()
                    ])
                    ->description(fn ($record) => empty($record->new_values) ? __('ms_lang.no_new_values') : null),

                Section::make(__('ms_lang.additional_data'))
                    ->icon('heroicon-o-information-circle')
                    ->collapsible()
                    ->collapsed(fn ($record) => empty($record->getRawOriginal('tags') ?? []))
                    ->extraAttributes(['class' => 'bg-white shadow-sm rounded-lg p-6'])
                    ->schema([
                        KeyValueEntry::make('additional_data')
                            ->label('')
                            ->keyLabel(__('ms_lang.key'))
                            ->valueLabel(__('ms_lang.value'))
                            ->columnSpanFull()
                    ])
                    ->description(fn ($record) => empty($record->getRawOriginal('tags') ?? []) ? __('ms_lang.no_additional_data') : null),
            ]);
    }

    public function getBreadcrumb(): string
    {
        return __('ms_lang.audits');
    }

    public function getTitle(): string|\Illuminate\Contracts\Support\Htmlable{
        return __('ms_lang.view_audit');
    }
}
