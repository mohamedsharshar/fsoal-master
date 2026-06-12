<?php

namespace Modules\Parent\Filament\Pages;

use App\Models\Feedback;
use App\Models\TeacherGroup;
use Filament\Pages\Page;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Table;
use Filament\Tables;
use Filament\Forms;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Actions\Action;
use Illuminate\Database\Eloquent\Builder;
use Modules\Parent\Filament\Widgets\StatsOverviewWidget;

class StudentStats extends Page implements HasForms, HasTable
{
    use InteractsWithForms, InteractsWithTable;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static string $view = 'parent::filament.pages.student-stats';
    protected static bool $shouldRegisterNaviagtion = false;
    
   
    protected static ?string $navigationLabel = 'تقرير التقدم الدراسي';

   
    protected static ?int $navigationSort = 4;
    
    public $monthlyHours = 12;
    public $completedSessions = 8;
    public $subjectsData = [
        'الرياضيات' => 5,
        'الفيزياء' => 3,
        'الكيمياء' => 2,
        'اللغة العربية' => 4
    ];

   
    protected bool $hasWidgets = true;

    public function table(Table $table): Table
    {
        return $table
            ->query(TeacherGroup::query())
            ->columns([
                TextColumn::make('class_start_time')
                    ->label('تاريخ الجلسة')
                    ->dateTime('d/m/Y')
                    ->sortable(),
                TextColumn::make('title')
                    ->label('المادة')
                    ->searchable(),
                TextColumn::make('teacher.name')
                    ->label('اسم المدرس')
                    ->searchable(),
                TextColumn::make('type')
                    ->label('نوع الجلسة')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'class' => 'success',
                        'package' => 'info',
                        'private' => 'info',
                    }),
              
            ])
            ->filters([
              
            ])
            ->actions([
                Action::make('view')
                    ->label('عرض التفاصيل')
                    ->modalHeading('تفاصيل الجلسة')
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('إغلاق')
                    ->form([
                        // Forms\Components\View::make('filament.forms.components.feedback-details')
                    ])
            ])
            ->defaultSort('class_start_time', 'desc');
    }

    public function getHeaderWidgetsColumns(): int|array
    {
        return 4;
    }

    protected function getHeaderWidgets(): array
    {
        return [
            StatsOverviewWidget::class,
        ];
    }

    // Helper method to check if we have widgets
    public function shouldShowWidgets(): bool
    {
        return $this->hasWidgets && count($this->getHeaderWidgets()) > 0;
    }
}