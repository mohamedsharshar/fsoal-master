<?php

namespace Modules\Adminpanel\Filament\Resources;

use Filament\Infolists\Components\TextEntry;
use Modules\Adminpanel\Filament\Resources\LessonResource\Pages;
use Modules\Adminpanel\Filament\Resources\LessonResource\RelationManagers;
use App\Models\Lesson;
use App\Models\Subject;
use App\Models\User;
use Filament\Actions\ViewAction;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Infolist;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class LessonResource extends Resource
{
    protected static ?string $model = Lesson::class;

    // protected static ?string $navigationLabel = __('ms_lang.Lessons');
    // protected static bool $shouldRegisterNavigation = false;
    public static function getLabel(): string
    {
        return __('ms_lang.Lessons');
    }

    public static function getNavigationLabel(): string
    {
        return __('ms_lang.Lessons');
    }
    public static function getPluralLabel(): ?string
    {
        return __('ms_lang.Lessons');
    }
  public static function getNavigationGroup(): ?string
    {
        return __('ms_lang.Subjects Management');
    }

      protected static ?int $navigationSort = 3;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('student_id')->label(__('ms_lang.Student Name'))
                    ->options(User::where('role_id', '4')->get()->pluck('name', 'id'))
                    ->searchable()
                    ->required(),
                Forms\Components\Select::make('teacher_id')->label(__('ms_lang.Teacher Name'))
                    ->options(User::where('role_id', '3')->get()->pluck('name', 'id'))
                    ->searchable()
                    ->required(),
                Forms\Components\Select::make('subject_id')->label(__('ms_lang.Subject Name'))
                    ->options(Subject::get()->pluck('name', 'id'))
                    ->searchable()
                    ->required(),
                Forms\Components\DateTimePicker::make('start_time'),
                Forms\Components\DateTimePicker::make('end_time'),
                Forms\Components\TextInput::make('duration')
                    ->numeric()
                    ->default(null),
                Forms\Components\TextInput::make('status')
                    ->maxLength(255)
                    ->default(null),
                Forms\Components\TextInput::make('notes_from_student')
                    ->maxLength(255)
                    ->default(null),
                Forms\Components\TextInput::make('recording_url')
                    ->maxLength(255)
                    ->default(null),
                Forms\Components\TextInput::make('price')
                    ->numeric()
                    ->default(null)
                    ->prefix('$'),
                Forms\Components\TextInput::make('techer_earning')
                    ->maxLength(255)
                    ->default(null),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('student.name')->label(__('ms_lang.Student Name'))
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('teacher.name')->label(__('ms_lang.Teacher Name'))
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('subject.name')->label(__('ms_lang.Subject Name'))
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('start_time')->label(__('ms_lang.Start Time'))
                    ->dateTime()
                    ->sortable(),
                Tables\Columns\TextColumn::make('end_time')->label(__('ms_lang.End Time'))
                    ->dateTime()
                    ->sortable(),
                Tables\Columns\TextColumn::make('duration')->label(__('ms_lang.Duration'))
                    ->numeric()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('status')->label(__('ms_lang.Status'))
                    ->searchable(),
                Tables\Columns\TextColumn::make('notes_from_student')->label(__('ms_lang.Notes From Student'))
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('recording_url')->label(__('ms_lang.Recording Url'))
                    ->searchable(),
                Tables\Columns\TextColumn::make('price')->label(__('ms_lang.Price'))
                    ->money()
                    ->sortable(),
                Tables\Columns\TextColumn::make('techer_earning')->label(__('ms_lang.Techer Earning'))
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('created_at')->label(__('ms_lang.Created At'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')->label(__('ms_lang.Updated At'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),

                 Tables\Actions\Action::make('عرض التقييمات')
                    ->label('عرض التقييمات')
                    ->icon('heroicon-o-chat-bubble-left-ellipsis')
                    ->url(fn($record) => route('filament.admin.resources.feedback.index', ['record' => $record->id]))
                    ->color('info'),
                // Tables\Actions\EditAction::make(),
                // Tables\Actions\DeleteAction::make(),

            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    // Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Section::make('Lesson info')->schema([
                    TextEntry::make('student.name')->label(__('ms_lang.Student Name')),
                    TextEntry::make('teacher.name')->label(__('ms_lang.Teacher Name')),
                    TextEntry::make('subject.name')->label(__('ms_lang.Subject Name')),
                    TextEntry::make('start_time')->label(__('ms_lang.Start Time')),
                    TextEntry::make('end_time')->label(__('ms_lang.End Time')),
                    TextEntry::make('duration')->label(__('ms_lang.Duration')),
                    TextEntry::make('status')->label(__('ms_lang.Status')),
                    TextEntry::make('notes_from_student')->label(__('ms_lang.Notes From Student')),
                    TextEntry::make('recording_url')->label(__('ms_lang.Recording Url'))->openUrlInNewTab(),
                    TextEntry::make('price')->label(__('ms_lang.Price')),
                    TextEntry::make('techer_earning')->label(__('ms_lang.Techer Earning')),

                ])->columns(2),

            ]);
    }


    public static function getRelations(): array
    {
        return [
            //
        ];
    }
    public function getHeaderActions(): array
    {
        return []; // يمنع زر الإضافة من الظهور
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListLessons::route('/'),
            // 'create' => Pages\CreateLesson::route('/create'),
            // 'edit' => Pages\EditLesson::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }

    public static function getGloballySearchableAttributes(): array
    {
        return ['status', 'notes_from_student'];
    }
}
