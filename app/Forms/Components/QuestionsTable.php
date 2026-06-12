<?php

namespace App\Forms\Components;

use App\Models\Question;
use Filament\Forms\Components\Field;
use Filament\Support\Contracts\TranslatableContentDriver;
use Filament\Support\Enums\Alignment;
use Filament\Support\Enums\FontWeight;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class QuestionsTable extends Field implements HasTable
{
    use InteractsWithTable;

    protected string $view = 'forms.components.questions-table';

    public function makeFilamentTranslatableContentDriver(): ?TranslatableContentDriver
    {
        return null;
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(Question::query()->where('added_by', Auth::id()))
            ->columns([
                IconColumn::make('locked')
                    ->label('')
                    // ->state(fn($record) => $record->quizzes->whereNull('archived_at')->count() ? __('ms_lang.question_has_quizzes') : __('ms_lang.unlocked'))
                    ->color(
                        fn($record) => $record->quizzes->whereNull('archived_at')->count()
                            ? '#000'
                            : 'primary'
                    )
                    ->state('sds')
                    ->icon(
                        fn($record) => $record->quizzes->whereNull('archived_at')->count()
                            ? 'heroicon-o-lock-closed'
                            : 'heroicon-o-lock-open'
                    )
                    ->alignment(Alignment::Center),
                TextColumn::make('question_text')
                    ->alignment(Alignment::Start)
                    ->label(__('ms_lang.question_text'))
                    ->searchable()
                    ->weight(FontWeight::Bold),
                TextColumn::make('type')
                    ->alignment(Alignment::Center)
                    ->label(__('ms_lang.question_type'))
                    ->default(__('ms_lang.Unknown'))
                    ->searchable()
                    ->sortable()
                    ->formatStateUsing(fn($state) => match ($state) {
                        'mcq' => __('ms_lang.mcq'),
                        't_f' => __('ms_lang.true_false'),
                        'multi_choices' => __('ms_lang.multi_choices')
                    }),
                TextColumn::make('topic')
                    ->alignment(Alignment::Center)
                    ->label(__('ms_lang.topic'))
                    ->default(__('ms_lang.Unknown'))
                    ->searchable()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label(__('ms_lang.created_at'))
                    ->alignment(Alignment::Center)
                    ->dateTime()
                    ->sortable(),
            ]);
    }
}
