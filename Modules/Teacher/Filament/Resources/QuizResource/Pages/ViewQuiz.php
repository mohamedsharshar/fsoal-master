<?php

namespace Modules\Teacher\Filament\Resources\QuizResource\Pages;

use App\Models\Quiz;
use Modules\Teacher\Filament\Resources\QuizResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;
use Filament\Infolists\Infolist;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\Grid;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\Fieldset;

class ViewQuiz extends ViewRecord
{
    protected static string $resource = QuizResource::class;

    public function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Section::make(__('ms_lang.quiz_details'))
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                TextEntry::make('title')
                                    ->label(__('ms_lang.title'))
                                    ->weight('bold')
                                    ->size('lg'),
                                
                                TextEntry::make('topic_id')
                                    ->label(__('ms_lang.topic'))
                                    ->weight('bold'),
                                
                                TextEntry::make('subject.name')
                                    ->label(__('ms_lang.subject'))
                                    ->weight('bold'),
                            ]),
                        
                        Grid::make(3)
                            ->schema([
                                TextEntry::make('gradeLevel.name')
                                    ->label(__('ms_lang.level'))
                                    ->weight('bold'),
                                
                                TextEntry::make('duration')
                                    ->label(__('ms_lang.duration'))
                                    ->formatStateUsing(fn($state) => $state . ' ' . __('ms_lang.minutes'))
                                    ->weight('bold'),
                                
                                TextEntry::make('max_attempts')
                                    ->label(__('ms_lang.max_attempts'))
                                    ->formatStateUsing(fn($state) => $state ?? __('ms_lang.unlimited'))
                                    ->weight('bold'),
                            ]),
                        
                        Grid::make(3)
                            ->schema([
                                TextEntry::make('status')
                                    ->label(__('ms_lang.status'))
                                    ->formatStateUsing(fn($state) => match ($state) {
                                        Quiz::STATUS_ACTIVE => __('ms_lang.active'),
                                        Quiz::STATUS_DRAFT => __('ms_lang.draft'),
                                        Quiz::STATUS_SCHEDULED => __('ms_lang.scheduled'),
                                        default => $state
                                    })
                                    ->badge()
                                    ->color(fn($state) => match ($state) {
                                        Quiz::STATUS_ACTIVE => 'success',
                                        Quiz::STATUS_DRAFT => 'gray',
                                        Quiz::STATUS_SCHEDULED => 'warning',
                                        default => 'gray'
                                    })
                                    ->weight('bold'),
                                
                                IconEntry::make('is_shuffled')
                                    ->label(__('ms_lang.shuffle_questions'))
                                    ->boolean()
                                   ,
                                
                                TextEntry::make('created_at')
                                    ->label(__('ms_lang.created_at'))
                                    ->dateTime('Y-m-d H:i:s')
                                    ->weight('bold'),
                            ]),
                    ]),
                
                Section::make(__('ms_lang.quiz_statistics'))
                    ->schema([
                        Grid::make(4)
                            ->schema([
                                TextEntry::make('questions_count')
                                    ->label(__('ms_lang.questions_count'))
                                    ->weight('bold')
                                    ->size('lg')
                                    ->color('primary'),
                                
                                TextEntry::make('attempts_count')
                                    ->label(__('ms_lang.total_attempts'))
                                    ->weight('bold')
                                    ->size('lg')
                                    ->color('info'),
                                
                                TextEntry::make('assigned_students_count')
                                    ->label(__('ms_lang.assigned_students'))
                                    ->weight('bold')
                                    ->size('lg')
                                    ->color('warning'),
                                
                                TextEntry::make('completed_attempts')
                                    ->label(__('ms_lang.completed_attempts'))
                                    ->getStateUsing(fn($record) => $record->attempts->where('status', 'completed')->count())
                                    ->weight('bold')
                                    ->size('lg')
                                    ->color('success'),
                            ]),
                    ]),
                
                Section::make(__('ms_lang.quiz_questions'))
                    ->schema([
                        // You can add a questions table here if needed
                        // Or use a relation manager to show questions
                        TextEntry::make('questions_summary')
                            ->label('')
                            ->getStateUsing(function ($record) {
                                $questionTypes = $record->questions->groupBy('type')->map(function ($questions, $type) {
                                    return $questions->count() . ' ' . __('ms_lang.' . $type);
                                })->implode(', ');
                                
                                return __('ms_lang.total_questions') . ': ' . $record->questions_count . 
                                       ($questionTypes ? ' (' . $questionTypes . ')' : '');
                            })
                            ->weight('bold')
                            ->color('gray'),
                    ])
                    ->visible(fn($record) => $record->questions_count > 0),
            ]);
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make()
                ->visible(fn($record) => $record->status == Quiz::STATUS_DRAFT && !$record->archived_at),
            
            Actions\Action::make('back_to_quizzes')
                ->label(__('ms_lang.back_to_quizzes'))
                ->url(QuizResource::getUrl())
                ->color('gray')
                ->icon('heroicon-o-arrow-left'),
        ];
    }
}