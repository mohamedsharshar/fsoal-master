<?php

namespace Modules\Teacher\Filament\Resources;

use App\Models\SenioritySubject;
use App\Models\Subject;
use App\Models\TeacherSubjectPrice;
use Modules\Teacher\Filament\Resources\UserCurriculumSubjectResource\Pages;
use Modules\Teacher\Filament\Resources\UserCurriculumSubjectResource\RelationManagers;
use App\Models\UserCurriculumSubject;
use Filament\Forms;
use Filament\Forms\Components\Fieldset;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Auth;
use Modules\Teacher\Filament\Clusters\Settings;

class UserCurriculumSubjectResource extends Resource
{
    protected static ?string $model = UserCurriculumSubject::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function getEloquentQuery(): Builder
    {
        // dd(auth()->id());
        return parent::getEloquentQuery()
            ->where('user_id', auth()->id());
    }
    public static function getModelLabel(): string
    {
        return __('ms_lang.curriculum_subject');
    }

    public static function getPluralModelLabel(): string
    {
        return __('ms_lang.curriculum_subjects');
    }

    public static function getNavigationLabel(): string
    {
        return __('ms_lang.curriculum_subjects');
    }

    public static function getNavigationGroup(): string
    {
        return __('ms_lang.profile');
    }

    // protected static ?string $cluster = Settings::class;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([

                Hidden::make('user_id')->default(auth()->user()->id),

                // Section::make('')
                //     ->columns(2)
                //     ->schema([
                //         Placeholder::make('seniority_id')
                //             ->label(__('ms_lang.your_seniority'))
                //             // ->visible(fn() => Auth::user()->seniority_id)
                //             ->content(fn() => Auth::user()->seniority?->name ?: __('ms_lang.Unknown')),

                //         Placeholder::make('hourly_rate')
                //             ->label(__('ms_lang.price_per_hour'))
                //             // ->visible(fn(Get $get) => Auth::user()->seniority_id && $get('subject_id'))
                //             ->content(function (Get $get) {
                //                 $subjectId = $get('subject_id');
                //                 $senioritySubject = SenioritySubject::where('subject_id', $subjectId)
                //                     ->where('seniority_id', Auth::user()->seniority_id)
                //                     ->first();
                //                 return $senioritySubject?->price ?: __('ms_lang.Unknown');
                //             }),

                //         Placeholder::make('seniority')
                //             ->label(__('ms_lang.seniority'))
                //             ->visible(fn() => !Auth::user()->seniority_id)
                //             ->content(fn() => __('ms_lang.you_dont_have_seniority_contact_management')),
                //     ]),

                Select::make('stage_id')
                    ->label(__('ms_lang.stages'))
                    ->relationship('stage', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),

                Select::make('curriculum_id')
                    ->label(__('ms_lang.curriculums'))
                    ->relationship('curriculum', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),

                Select::make('subject_id')
                    ->label(__('ms_lang.subjects'))
                    ->relationship('subject', 'name')
                    ->live()
                    ->searchable()
                    ->preload()
                    ->required(),

                Select::make('lang_id')
                    ->label(__('ms_lang.languages'))
                    ->options(
                        \App\Models\CountryCity::query()
                            ->get()
                            ->mapWithKeys(fn($city) => [
                                $city->id => $city->lang . ' - ' . $city->name
                            ])
                    )
                    ->searchable()
                    ->preload()
                    ->required(),

            ]);
    }


    public static function table(Table $table): Table
    {
        return $table

            ->columns([
                TextColumn::make('stage.name')->label(__('ms_lang.stages'))->alignment('center'),
                TextColumn::make('curriculum.name')->label(__('ms_lang.curriculums'))->alignment('center'),
                TextColumn::make('subject.name')->label(__('ms_lang.subjects'))->alignment('center'),
                TextColumn::make('lang.lang')->label(__('ms_lang.languages'))->alignment('center'),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->label('')
                    ->icon('heroicon-o-pencil-square')
                    ->extraAttributes([
                        'class' => 'border rounded-md p-2',
                        'style' => '
                            display:inline-flex;
                            align-items:center;
                            justify-content:center;
                            color:#000 !important;
                            font-size:28px !important;
                        ',
                    ])
                    ->iconButton()
                    ->after(function ($record, $livewire) {
                        $livewire->dispatch('record-saved-successfully');
                    }),

                Tables\Actions\DeleteAction::make()
                    ->modalHeading('')
                    ->modalDescription('')
                    ->modalIcon('heroicon-o-exclamation-triangle')
                    ->modalIconColor('danger')
                    ->modalContent(function ($record) {
                        if ($record->file && str_contains($record->file, ['.jpg', '.jpeg', '.png', '.gif'])) {
                            return view('teacher::filament.experiences.delete-modal', [
                                'record' => $record,
                            ]);
                        }

                        return view('teacher::filament.experiences.delete-modal', [
                            'record' => null,
                        ]);
                    })
                    ->label('')
                    ->icon('heroicon-o-trash')
                    ->extraAttributes([
                        'class' => 'border rounded-md p-2',
                        'style' => '
                                    display:inline-flex;
                                    align-items:center;
                                    justify-content:center;
                                    margin-left:6px;
                                    margin-right:5px;
                                    color:#000 !important;
                                    font-size:28px !important;
                                ',
                    ])
                    ->before(function ($record) {
                        TeacherSubjectPrice::where('teacher_id', Auth::id())
                            ->where('subject_id', $record->subject_id)
                            ->delete();
                    })
                    ->iconButton(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->before(function ($records) {
                            TeacherSubjectPrice::where('teacher_id', Auth::id())
                                ->whereIn('subject_id', $records->pluck('subject_id')->toArray())
                                ->delete();
                        }),
                ]),
            ]);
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
            'index' => Pages\ListUserCurriculumSubjects::route('/'),
            //'create' => Pages\CreateUserCurriculumSubject::route('/create'),
            //'edit' => Pages\EditUserCurriculumSubject::route('/{record}/edit'),
        ];
    }
}
