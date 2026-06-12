<?php

namespace Modules\Parent\Filament\Widgets;

use App\Models\Lesson;
use App\Models\User;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Support\Facades\Auth;

class PastSessions extends BaseWidget
{
     protected static bool $isDiscovered = false;
    public $childId;

    public function table(Table $table): Table
    {

        $user = User::find($this->childId);

        return $table
            ->query(
                Lesson::query()
                                ->with(['student', 'teacher', 'notes', 'subject'])
                                ->where('student_id', $this->childId)
                                ->whereDate('end_time', '>=', now()->format('Y-m-d'))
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
            ->emptyStateHeading(__('ms_lang.no_past_sessions'));
    }

    public function getTableHeading(): string
    {
        return __('ms_lang.past_sessions');
    }
}
