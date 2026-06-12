<?php

namespace Modules\Parent\Filament\Widgets;

use App\Models\Notification;
use App\Models\NotificationUsersStatuses;
use Filament\Tables;
use Filament\Tables\Actions\Action;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Support\Facades\App;

class MessagesAnnouncements extends BaseWidget
{
     protected static bool $isDiscovered = false;
     public $childId;
    public function table(Table $table): Table
    {
        return $table
            ->query(
                NotificationUsersStatuses::query()
                                ->with(['notification'])
                                ->where('user_id', $this->childId)
                                ->whereHas('notification', fn($q) => $q->where('type', 'message'))
                                ->orderBy('created_at', 'desc'),
            )
            ->columns([
                TextColumn::make('notification.title')
                    ->label(__('ms_lang.title')),
                TextColumn::make('status')
                    ->label('ms_lang.is_read')
                    ->badge()
                    ->colors([
                        'read' => 'success',
                        'unread' => 'danger',
                    ])
            ])
            ->actions([
                Action::make('details')
                    ->label(__('ms_lang.details'))
                    ->color('primary')
                    ->modal()
                    ->modalHeading(fn($record) => App::isLocale('ar') ? $record->notification->title : $record->notification->title_en)
                    ->modalContent(fn($record) => App::isLocale('ar') ? $record->notification->details : $record->notification->details_en)
            ])
            ->emptyStateHeading(__('ms_lang.no_messages'));
    }


    public function getTableHeading(): string
    {
        return __('ms_lang.messages_announcements');
    }
}
