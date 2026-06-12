<?php

namespace Modules\Teacher\Filament\Resources;

use App\Models\UserCurriculumSubject;
use Filament\Forms\Components\DateTimePicker;
use Filament\Tables\Enums\FiltersLayout;
use Illuminate\Support\HtmlString;
use Modules\Teacher\Filament\Resources\LessonPlanResource\Pages;
use App\Models\LessonPlan;
use App\Models\TeacherGroup;
use Filament\Actions\ActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Filament\Support\Enums\FontWeight;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\ViewField;
use Filament\Forms\Get;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\Layout\Grid;
use Filament\Tables\Columns\Layout\Split;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\Layout\View;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class LessonPlanResource extends Resource
{
    protected static ?string $model = LessonPlan::class;

    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'title';

    

    public static function infolist(Infolist $infolist): Infolist
    {

        // dd($infolist->getRecord()->getTranslations('materials'));
        return $infolist;
        // ->schema([
        //     Infolists\Components\Section::make(__('ms_lang.lesson_overview'))
        //         ->schema([
        //             Infolists\Components\Grid::make(2)
        //                 ->schema([
        //                     Infolists\Components\TextEntry::make('title')
        //                         ->label(__('ms_lang.title'))
        //                         ->size(Infolists\Components\TextEntry\TextEntrySize::Large)
        //                         ->weight(FontWeight::Bold)
        //                         ->columnSpanFull(),

        //                     Infolists\Components\TextEntry::make('subject.name')
        //                         ->label(__('ms_lang.subject'))
        //                         ->badge()
        //                         ->color('primary'),

        //                     Infolists\Components\TextEntry::make('level.name')
        //                         ->label(__('ms_lang.level')),

        //                     Infolists\Components\TextEntry::make('lesson_date')
        //                         ->label(__('ms_lang.date_time'))
        //                         ->dateTime('M d, Y H:i'),

        //                     Infolists\Components\TextEntry::make('duration')
        //                         ->label(__('ms_lang.duration'))
        //                         ->suffix(__('ms_lang.minutes')),

        //                     Infolists\Components\TextEntry::make('status')
        //                         ->label(__('ms_lang.status'))
        //                         ->badge()
        //                         ->color(fn(string $state): string => match ($state) {
        //                             'draft' => 'warning',
        //                             'published' => 'success',
        //                             'archived' => 'gray',
        //                         })
        //                         ->formatStateUsing(fn($state) => __("ms_lang.{$state}")),

        //                     Infolists\Components\IconEntry::make('is_template')
        //                         ->label(__('ms_lang.template'))
        //                         ->boolean(),

        //                     Infolists\Components\IconEntry::make('is_shared')
        //                         ->label(__('ms_lang.shared'))
        //                         ->boolean(),
        //                 ]),
        //         ]),

        //     Infolists\Components\Section::make(__('ms_lang.archive_information'))
        //         ->schema([
        //             Infolists\Components\Grid::make(2)
        //                 ->schema([
        //                     Infolists\Components\TextEntry::make('archived_at')
        //                         ->label(__('ms_lang.archived_date'))
        //                         ->dateTime('M d, Y H:i')
        //                         ->badge()
        //                         ->color('gray'),

        //                     Infolists\Components\TextEntry::make('archivedBy.name')
        //                         ->label(__('ms_lang.archived_by'))
        //                         ->badge()
        //                         ->color('gray'),

        //                     Infolists\Components\TextEntry::make('archive_reason')
        //                         ->label(__('ms_lang.archive_reason'))
        //                         ->columnSpanFull()
        //                         ->prose()
        //                         ->placeholder(__('ms_lang.no_reason_provided')),
        //                 ]),
        //         ])
        //         ->visible(fn($record) => $record->status === 'archived')
        //         ->collapsible(),

        //     Infolists\Components\Section::make(__('ms_lang.learning_objectives'))
        //         ->schema([
        //             // Infolists\Components\RepeatableEntry::make('objectives')
        //             //     ->schema([
        //             Infolists\Components\Grid::make(2)
        //                 ->schema([
        //                     Infolists\Components\TextEntry::make('objectives.en')
        //                         ->label(__('ms_lang.english'))
        //                         ->prose()
        //                         ->getStateUsing(fn($record) => $record->getTranslations('objectives')['ar'] ?? '')
        //                         ->html(),

        //                     // Infolists\Components\TextEntry::make('objectives.en')
        //                     //     ->label(__('ms_lang.english'))
        //                     //     ->prose()
        //                     //     ->html(),

        //                     Infolists\Components\TextEntry::make('objectives.ar')
        //                         ->label(__('ms_lang.arabic'))
        //                         ->prose()
        //                         ->html()
        //                         ->getStateUsing(fn($record) => $record->getTranslations('objectives')['en'] ?? '')
        //                         ->extraAttributes(['style' => 'text-align: right; direction: rtl;']),
        //                 ]),
        //             // ])
        //             // ->contained(false),
        //         ])
        //         ->collapsible(),

        //     Infolists\Components\Section::make(__('ms_lang.materials_resources'))
        //         ->schema([
        //             //         Infolists\Components\RepeatableEntry::make('materials')
        //             //             ->schema([
        //             Infolists\Components\Grid::make(2)
        //                 ->schema([
        //                     Infolists\Components\TextEntry::make('materials.ar')
        //                         ->label(__('ms_lang.material_en'))
        //                         ->weight(FontWeight::SemiBold)
        //                         ->getStateUsing(fn($record) => $record->getTranslations('materials')['ar'] ?? '')
        //                         ->html(),

        //                     Infolists\Components\TextEntry::make('materials.en')
        //                         ->label(__('ms_lang.material_ar'))
        //                         ->weight(FontWeight::SemiBold)
        //                         ->getStateUsing(fn($record) => $record->getTranslations('materials')['en'] ?? '')
        //                         ->extraAttributes(['style' => 'text-align: right; direction: rtl;'])
        //                         ->html(),
        //                 ]),

        //             //                 Infolists\Components\TextEntry::make('quantity')
        //             //                     ->label(__('ms_lang.quantity_notes'))
        //             //                     ->color('gray'),
        //             //             ])
        //             //             ->contained(false),
        //         ])
        //         ->collapsible(),

        //     // Infolists\Components\Section::make(__('ms_lang.lesson_timeline'))
        //     //     ->schema([
        //     //         Infolists\Components\RepeatableEntry::make('lesson_outline')
        //     //             ->schema([
        //     //                 Infolists\Components\Grid::make(3)
        //     //                     ->schema([
        //     //                         Infolists\Components\TextEntry::make('duration')
        //     //                             ->label(__('ms_lang.duration'))
        //     //                             ->suffix(__('ms_lang.minutes_short'))
        //     //                             ->badge()
        //     //                             ->color('gray'),

        //     //                         Infolists\Components\TextEntry::make('activity')
        //     //                             ->label(__('ms_lang.activity'))
        //     //                             ->weight(FontWeight::SemiBold)
        //     //                             ->columnSpan(2),
        //     //                     ]),

        //     //                 Infolists\Components\TextEntry::make('description')
        //     //                     ->label(__('ms_lang.description'))
        //     //                     ->color('gray')
        //     //                     ->prose(),
        //     //             ])
        //     //             ->contained(false),
        //     //     ])
        //     //     ->collapsible(),

        //     // Infolists\Components\Section::make(__('ms_lang.activities_assessment'))
        //     //     ->schema([
        //     //         // Infolists\Components\RepeatableEntry::make('activities')
        //     //         //     ->label(__('ms_lang.main_activities'))
        //     //         //     ->schema([
        //     //         Infolists\Components\Grid::make(2)
        //     //             ->schema([
        //     //                 Infolists\Components\TextEntry::make('activities')
        //     //                     ->label(__('ms_lang.activity_name_en'))
        //     //                     ->getStateUsing(fn($record) => $record->getTranslations('activities')['ar'] ?? '')
        //     //                     ->weight(FontWeight::SemiBold),

        //     //                 Infolists\Components\TextEntry::make('activities')
        //     //                     ->label(__('ms_lang.activity_name_ar'))
        //     //                     ->getStateUsing(fn($record) => $record->getTranslations('activities')['en'] ?? '')
        //     //                     ->weight(FontWeight::SemiBold)
        //     //                     ->extraAttributes(['style' => 'text-align: right; direction: rtl;']),
        //     //             ]),

        //     //         //     Infolists\Components\TextEntry::make('instructions.en')
        //     //         //         ->label(__('ms_lang.instructions_en'))
        //     //         //         ->prose(),

        //     //         //     Infolists\Components\TextEntry::make('instructions.ar')
        //     //         //         ->label(__('ms_lang.instructions_ar'))
        //     //         //         ->prose()
        //     //         //         ->extraAttributes(['style' => 'text-align: right; direction: rtl;']),

        //     //         //     Infolists\Components\TextEntry::make('type')
        //     //         //         ->label(__('ms_lang.activity_type'))
        //     //         //         ->badge()
        //     //         //         ->formatStateUsing(fn ($state) => __("ms_lang.{$state}")),
        //     //         // ])
        //     //         // ->contained(false),
        //     //     ])
        //     //     ->collapsible()
        //     //     ->visible(fn($record) => !empty($record->activities)),

        //     // Infolists\Components\Section::make(__('ms_lang.assessment_criteria'))
        //     //     ->schema([
        //     //         Infolists\Components\RepeatableEntry::make('assessment')
        //     //             ->schema([
        //     //                 Infolists\Components\Grid::make(2)
        //     //                     ->schema([
        //     //                         Infolists\Components\TextEntry::make('criteria.en')
        //     //                             ->label(__('ms_lang.criteria_en'))
        //     //                             ->weight(FontWeight::SemiBold),

        //     //                         Infolists\Components\TextEntry::make('criteria.ar')
        //     //                             ->label(__('ms_lang.criteria_ar'))
        //     //                             ->weight(FontWeight::SemiBold)
        //     //                             ->extraAttributes(['style' => 'text-align: right; direction: rtl;']),
        //     //                     ]),

        //     //                 Infolists\Components\TextEntry::make('method')
        //     //                     ->label(__('ms_lang.assessment_method'))
        //     //                     ->badge()
        //     //                     ->formatStateUsing(fn ($state) => __("ms_lang.{$state}")),
        //     //             ])
        //     //             ->contained(false),
        //     //     ])
        //     //     ->collapsible()
        //     //     ->visible(fn ($record) => !empty($record->assessment)),

        //     // Infolists\Components\Section::make(__('ms_lang.homework_assignments'))
        //     //     ->schema([
        //     //         Infolists\Components\RepeatableEntry::make('homework')
        //     //             ->schema([
        //     //                 Infolists\Components\Grid::make(2)
        //     //                     ->schema([
        //     //                         Infolists\Components\TextEntry::make('title.en')
        //     //                             ->label(__('ms_lang.assignment_title_en'))
        //     //                             ->weight(FontWeight::SemiBold),

        //     //                         Infolists\Components\TextEntry::make('title.ar')
        //     //                             ->label(__('ms_lang.assignment_title_ar'))
        //     //                             ->weight(FontWeight::SemiBold)
        //     //                             ->extraAttributes(['style' => 'text-align: right; direction: rtl;']),
        //     //                     ]),

        //     //                 Infolists\Components\TextEntry::make('due_date')
        //     //                     ->label(__('ms_lang.due_date'))
        //     //                     ->date('M d, Y')
        //     //                     ->badge()
        //     //                     ->color('warning'),

        //     //                 Infolists\Components\TextEntry::make('description.en')
        //     //                     ->label(__('ms_lang.description_en'))
        //     //                     ->prose(),

        //     //                 Infolists\Components\TextEntry::make('description.ar')
        //     //                     ->label(__('ms_lang.description_ar'))
        //     //                     ->prose()
        //     //                     ->extraAttributes(['style' => 'text-align: right; direction: rtl;']),
        //     //             ])
        //     //             ->contained(false),
        //     //     ])
        //     //     ->collapsible()
        //     //     ->visible(fn ($record) => !empty($record->homework)),

        //     // Infolists\Components\Section::make(__('ms_lang.additional_information'))
        //     //     ->schema([
        //     //         Infolists\Components\Grid::make(2)
        //     //             ->schema([
        //     //                 Infolists\Components\TextEntry::make('notes.en')
        //     //                     ->label(__('ms_lang.teacher_notes_en'))
        //     //                     ->prose()
        //     //                     ->columnSpan(1),

        //     //                 Infolists\Components\TextEntry::make('notes.ar')
        //     //                     ->label(__('ms_lang.teacher_notes_ar'))
        //     //                     ->prose()
        //     //                     ->extraAttributes(['style' => 'text-align: right; direction: rtl;'])
        //     //                     ->columnSpan(1),
        //     //             ]),

        //     //         Infolists\Components\TextEntry::make('attachments')
        //     //             ->label(__('ms_lang.attachments'))
        //     //             ->formatStateUsing(function ($state) {
        //     //                 if (empty($state)) return __('ms_lang.no_attachments');
        //     //                 return implode(', ', array_map('basename', $state));
        //     //             }),
        //     //     ])
        //     //     ->collapsible(),
        // ]);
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
            'index' => Pages\ListLessonPlans::route('/'),
            // 'create' => Pages\CreateLessonPlan::route('/create'),
            // 'view' => Pages\ViewLessonPlan::route('/{record}'),
            // 'edit' => Pages\EditLessonPlan::route('/{record}/edit'),
        ];
    }

    public static function getTitle(): string
    {
        return __('ms_lang.lesson_plans');
    }

    public static function getPluralTitle(): string
    {
        return __('ms_lang.lesson_plans');
    }

    public static function getModelLabel(): string
    {
        return __('ms_lang.lesson_plan');
    }

    public static function getPluralModelLabel(): string
    {
        return __('ms_lang.lesson_plans');
    }

    public static function getNavigationLabel(): string
    {
        return __('ms_lang.lesson_plans');
    }

    public static function getNavigationGroup(): string
    {
        return __('ms_lang.curriculum_management');
    }
}
