<?php

namespace Modules\Student\Filament\Resources;

use Modules\Student\Filament\Resources\StudentLessonPlanResource\Pages;
use App\Models\TeacherGroup;
use App\Models\Enrollment;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Modules\Student\Filament\Resources\StudentLessonPlanResource\Widgets\StudentNextClassGroup;

class StudentLessonPlanResource extends Resource
{
    protected static ?string $model = TeacherGroup::class;

    // protected static ?string $navigationIcon = 'heroicon-o-academic-cap';

    // protected static ?string $navigationLabel = 'الكورسات المشترك فيها';

    
    protected static ?int $navigationSort = 1;

    // protected static ?string $pluralModelLabel = 'الكورسات المشترك فيها';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // يمكنك إضافة حقول النموذج هنا إذا لزم الأمر
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\Layout\View::make('student::filament.class-package.class-card')
                    ->viewData(fn($record) => [
                        'record' => $record,
                    ])
            ])
            ->defaultSort('class_start_time', 'desc')
            ->contentGrid(['default' => 1])
            ->filters([

                Tables\Filters\SelectFilter::make('subject')
                    ->label('المادة')
                    ->relationship('subject', 'name')
                    ->searchable()
                    ->preload(),


                Tables\Filters\Filter::make('title')
                    ->label('البحث في العنوان')
                    ->form([
                        Forms\Components\TextInput::make('title')
                            ->label('العنوان')
                            ->placeholder('ابحث في عنوان الكورس...')
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['title'],
                                fn(Builder $query, $title): Builder => $query->where('title', 'like', "%{$title}%")
                            );
                    }),


                Tables\Filters\Filter::make('date')
                    ->label('التاريخ')
                    ->form([
                        Forms\Components\DatePicker::make('start_date')
                            ->label('من تاريخ'),

                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['start_date'],
                                fn(Builder $query, $date): Builder => $query->whereDate('class_start_time', '>=', $date)
                            );
                    }),


                Tables\Filters\SelectFilter::make('type')
                    ->label('نوع الكورس')
                    ->options([
                        'package' => 'دورة',
                        'class' => 'حصة جماعية',
                        'private' => 'حصة خاصة',
                    ]),


            ])
            ->filtersLayout(Tables\Enums\FiltersLayout::AboveContent)
            ->filtersFormColumns(4);
    }

    public static function getRelations(): array
    {
        return [
            // يمكنك إضافة العلاقات هنا
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListStudentLessonPlans::route('/'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        $data = TeacherGroup::query()
            ->with(['subject', 'gradeLevel', 'teacher', 'enrollments' => function($query) {
                $query->where('student_id', Auth::id());
            }])
            ->whereHas('enrollments', function($q) {
                $q->where('student_id', Auth::id())
                  ->whereNull('deleted_at');
            });
          //  dd($data->get());
            return $data;
    }
    public static function getNavigationGroup(): ?string
    {
        return __('ms_lang.my_classes');
    }



    public static function getNavigationLabel(): string
    {
        return __('ms_lang.my_classes');
    }

    public static function getModelLabel(): string
    {
        return __('ms_lang.my_classes');
    }

    public static function getPluralModelLabel(): string
    {
        return __('ms_lang.my_classes');
    }

}
