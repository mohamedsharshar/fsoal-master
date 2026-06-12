<?php

namespace Modules\Parent\Filament\Widgets;

use App\Models\Lesson;
use App\Models\User;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Notifications\Notification;
use Filament\Tables;
use Filament\Tables\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Support\Facades\Auth;

class UpcomingSessions extends BaseWidget
{

     protected static bool $isDiscovered = false;

    public $childId;

    public function table(Table $table): Table
    {

        return $table
            ->query(
                 Lesson::query()
                                ->with(['student', 'teacher', 'notes', 'subject'])
                                ->where('student_id', $this->childId)
                                ->whereDate('start_time', '>=', now()->format('Y-m-d'))
            )
            ->columns([
                TextColumn::make('subject.name')
                    ->label(__('ms_lang.subject name')),
                TextColumn::make('start_time')
                    ->dateTime()
                    ->label(__('ms_lang.start_time')),
                TextColumn::make('end_time')
                    ->dateTime()
                    ->label(__('ms_lang.end_time')),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\Action::make('cancel')
                    ->label(__('ms_lang.cancel'))
                    ->color('danger')
                    ->requiresConfirmation()
                    ->modalContent()
                    ->action(function($record) {
                        $record->update([
                            'status' => 'cancelled',
                        ]);

                        Notification::make()
                            ->title(__('ms_lang.cancelled_successfully'))
                            ->success()
                            ->send();
                    })
                    ->visible(fn($record) => $record->status !== 'cancelled'),
                    Action::make('reschedule')
                        ->label(__('ms_lang.reschedule'))
                        ->color('primary')
                        ->requiresConfirmation()
                        ->modalContent()
                        ->form([
                            DatePicker::make('start_time')
                                ->label(__('ms_lang.start_time'))
                        ])
                        ->action(function($record, $data) {
                            $record->update([
                                'start_time' => $data['start_time'],
                            ]);
                            $record->upadate([
                                'end_time' => $data['end_time']
                            ]);

                            Notification::make()
                                ->title(__('ms_lang.rescheduled_successfully'))
                                ->success()
                                ->send();
                        }),
                    
            ])
            ->emptyStateHeading(__('ms_lang.no_upcoming_sessions'));
    }
    
    public function getTableHeading(): string
    {
        return __('ms_lang.upcoming_sessions');
    }

}
