<?php

namespace Modules\Teacher\Filament\Resources;

use App\Models\Category;

use Filament\Tables\Enums\FiltersLayout;
use Filament\Support\Enums\Alignment;
use Modules\Teacher\Filament\Resources\QuestionResource\Pages;
use Modules\Teacher\Filament\Resources\QuestionResource\RelationManagers;
use App\Models\Question;
use App\Models\Stage;
use App\Models\Subject;
use App\Models\User;
use App\Models\UserCurriculumSubject;
use App\Models\UserSubject;
use Filament\Actions\ActionGroup;
use Filament\Forms;
use Filament\Forms\Components\Grid;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Support\Enums\ActionSize;
use Filament\Support\Enums\FontWeight;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Auth;
use Monolog\Level;

class QuestionResource extends Resource
{
    protected static ?string $model = Question::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    // public static function form(Form $form): Form
    // {
    //     return $form
    //         ->schema(self::getFormInputs());
    // }

    public static function table(Table $table): Table
    {
        return $table
            ->query(Question::query()->where('added_by', Auth::id()))
            ->defaultSort('created_at', 'desc')
            ->columns([
                Tables\Columns\IconColumn::make('locked')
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
                Tables\Columns\TextColumn::make('question_text')
                    ->alignment(Alignment::Start)
                    ->label(__('ms_lang.question_text'))
                    ->searchable()
                    ->weight(FontWeight::Bold),
                Tables\Columns\TextColumn::make('type')
                    ->alignment(Alignment::Center)
                    ->label(__('ms_lang.question_type'))
                    ->default(__('ms_lang.Unknown'))
                    ->searchable()
                    ->sortable()
                    ->formatStateUsing(fn($state) => match ($state) {
                        'mcq' => __('ms_lang.mcq'),
                        'multi_choices' => __('ms_lang.multi_choices')
                    }),
                Tables\Columns\TextColumn::make('topic_id')
                    ->alignment(Alignment::Center)
                    ->label(__('ms_lang.topic'))
                    ->default(__('ms_lang.Unknown'))
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label(__('ms_lang.created_at'))
                    ->alignment(Alignment::Center)
                    ->dateTime()
                    ->sortable(),
            ])
            ->paginated(20)
            ->filtersFormColumns(4)
            // ->deferFilters()
            ->filters([
                Tables\Filters\TrashedFilter::make(),

                Tables\Filters\SelectFilter::make('subject_id')
                    ->label(__('ms_lang.subject'))
                    // ->relationship('subject', 'name')
                    ->options(UserCurriculumSubject::where('user_id', auth()->id())
                        ->with('subject')
                        ->get()
                        ->filter(fn($item) => $item->subject && $item->subject->name)
                        ->pluck('subject.name', 'subject.id')
                        ->unique()),

                Tables\Filters\SelectFilter::make('category_id')
                    ->label(__('ms_lang.category'))
                    ->options(
                        function () {
                            $categories = Question::select('category_id')
                                ->where('added_by', Auth::id())
                                ->distinct()
                                ->whereNotNull('category_id')
                                ->orderBy('category_id')
                                ->pluck('category_id', 'category_id')
                                ->toArray();
                            return $categories;
                        }
                    )
                    ->searchable()
                    ->preload(),

                Tables\Filters\SelectFilter::make('topic_id')
                    ->label(__('ms_lang.topic'))
                    ->options(function () {
                        $topics = Question::select('topic_id')
                            ->where('added_by', Auth::id())
                            ->distinct()
                            ->whereNotNull('topic_id')
                            ->orderBy('topic_id')
                            ->pluck('topic_id', 'topic_id')
                            ->toArray();
                        return $topics;
                    })
                    ->searchable()
                    ->preload(),

                Tables\Filters\SelectFilter::make('type')
                    ->label(__('ms_lang.type'))
                    ->options([
                        'mcq' => __('ms_lang.mcq'),
                        'multi_choices' => __('ms_lang.multi_choices')
                    ]),

                Tables\Filters\SelectFilter::make('difficulty')
                    ->label(__('ms_lang.difficulty')),

                Tables\Filters\SelectFilter::make('teacher.name')
                    ->label(__('ms_lang.created_by'))
                    ->relationship('teacher', 'name'),

                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'draft' => __('ms_lang.draft'),
                        'published' => __('ms_lang.published'),
                        'archived' => __('ms_lang.archived'),
                    ])
                    ->label(__('ms_lang.created_at')),

            ], FiltersLayout::AboveContent)
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\Action::make('duplicate')
                        ->extraAttributes(['class' => 'font-bold'])
                        ->label(__('ms_lang.duplicate'))
                        ->icon('heroicon-o-document-duplicate')
                        ->action(function (Question $record) {

                            $newRecord = $record->replicate();
                            $newRecord->question_text = $record->question_text . ' (' . __('ms_lang.copy') . ')';
                            // $newRecord->status = 'draft';
                            $newRecord->save();


                            foreach ($record->options as $option) {
                                $newOption = $option->replicate();
                                $newOption->question_id = $newRecord->id;
                                $newOption->save();
                            }

                            Notification::make()
                                ->title(__('ms_lang.duplicate_success'))
                                ->success()
                                ->send();

                            return redirect(static::getUrl('edit', ['record' => $newRecord]));
                        }),



                    ActionGroup::make([
                        Tables\Actions\ViewAction::make()
                            ->extraAttributes(['class' => 'font-bold']),
                    ])
                        ->dropdown(false),


                    ActionGroup::make([
                        Tables\Actions\EditAction::make()
                            ->extraAttributes(['class' => 'font-bold'])
                            ->visible(fn($record) => $record->quizzes->whereNull('archived_at')->count() === 0),
                    ])
                        ->dropdown(false),

                    ActionGroup::make([
                        Tables\Actions\ForceDeleteAction::make()
                            ->extraAttributes(['class' => 'font-bold'])
                            ->visible(fn($record) => $record?->status == 'draft' && ($record->added_by == Auth::id() || in_array(Auth::user()->role_id, [User::ADMIN, User::SUPER_ADMIN]))),
                    ])
                        ->dropdown(false),
                ])
                    ->size(ActionSize::ExtraLarge)
                    ->color('gray'),
                // ->button()
                // ->hiddenLabel()
            ])
            ->actionsColumnLabel(__('ms_lang.actions'))
            ->actionsAlignment('center');
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListQuestions::route('/'),
            'create' => Pages\CreateQuestion::route('/create'),
            'view' => Pages\ViewQuestion::route('/{record}'),
            'edit' => Pages\EditQuestion::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }

    public static function getTitle(): string
    {
        return __('ms_lang.question_bank');
    }

    public static function getNavigationLabel(): string
    {
        return __('ms_lang.question_bank');
    }

    public static function getNavigationGroup(): string
    {
        return __('ms_lang.quizzes');
    }

    public static function getModelLabel(): string
    {
        return __('ms_lang.question');
    }

    public static function getPluralModelLabel(): string
    {
        return __('ms_lang.questions');
    }
}
