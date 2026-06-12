<?php

namespace Modules\Userprofile\Filament\Resources;

use App\Filament\Exports\SenioritySubjectExporter;
use App\Models\Seniority;
use Modules\Userprofile\Filament\Resources\SenioritySubjectResource\Pages;
use Modules\Userprofile\Filament\Resources\SenioritySubjectResource\RelationManagers;
use App\Models\SenioritySubject;
use App\Models\Subject;
use App\Models\TeacherSubjectPrice;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Actions\ExportAction;
use Filament\Tables\Columns\TextInputColumn;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\App;

class SenioritySubjectResource extends Resource
{
    protected static ?string $model = Subject::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('subject_id')
                    ->required()
                    ->numeric(),
                Forms\Components\TextInput::make('seniority_id')
                    ->required()
                    ->numeric(),
                Forms\Components\TextInput::make('price')
                    ->numeric()
                    ->default(null)
                    ->prefix('$'),
            ]);
    }

    public static function table(Table $table): Table
    {
        $seniorities = Seniority::active()->with('users')->orderBy('order')->get();
        $loopIteration = 1;
        $columns[] = Tables\Columns\TextColumn::make('name')
            ->label(__('ms_lang.subject'))
            ->alignCenter()
            ->sortable()
            ->searchable();
        $labelsForExport[] = 'name';
        foreach ($seniorities as $id => $seniority) {
            $labelsForExport["subject$loopIteration"] = $seniority->display_name[App::getLocale()];
            $columns[] = TextInputColumn::make("subject$loopIteration")
                ->label(fn() => $seniority->display_name[App::getLocale()])
                ->state(
                    fn($record) => $record->seniority_subjects
                        ->where('seniority_id', $seniority->id)
                        ->first()?->price
                )
                ->grow(false)
                ->alignCenter()
                ->type('number')
                ->extraAttributes([
                    'class' => 'justify-center',
                ])
                ->step('0.1')
                ->rules(['nullable', 'numeric', 'min:0', 'max:9999'])
                ->updateStateUsing(function ($state, $record) use ($seniority) {
                    $record->seniority_subjects()
                        ->updateOrCreate([
                            'seniority_id' => $seniority->id
                        ], [
                            'price' => $state,
                        ]);

                    $usersIds = User::where('seniority_id', $seniority->id)
                        ->whereHas('curriculumSubjects', fn($q) => $q->where('subject_id', $record->id))
                        ->pluck('id')
                        ->toArray();

                    if (empty($usersIds)) {
                        return $state;
                    }

                    $data = collect($usersIds)->map(function ($userId) use ($record, $state) {
                        return [
                            'teacher_id'   => $userId,
                            'subject_id'   => $record->id,
                            'hourly_rate'  => $state,
                        ];
                    })->toArray();

                    if ($state === null) {
                        TeacherSubjectPrice::where('subject_id', $record->id)
                            ->whereIn('teacher_id', $usersIds)
                            ->delete();
                    } else {
                        TeacherSubjectPrice::upsert(
                            $data,
                            ['teacher_id', 'subject_id'],
                            ['hourly_rate']
                        );
                    }

                    return $state;
                });
            $loopIteration++;
        }
        return $table
            ->modifyQueryUsing(fn($query) => $query->with(['priced_seniorities', 'seniority_subjects']))
            ->columns($columns)
            ->filtersFormColumns(4)
            ->filters([
                SelectFilter::make('name')
                    ->label(__('ms_lang.subject'))
                    ->searchable()
                    ->preload()
                    ->options(
                        Subject::where('status', Subject::STATUS_ACTIVE)
                            ->pluck('name', 'id')
                            ->toArray()
                    ),

                SelectFilter::make('priced_seniorities')
                    ->label(__('ms_lang.seniority'))
                    ->options(
                        Seniority::active()
                            ->get()
                            ->pluck('display_name.' . App::getLocale(), 'id')
                            ->toArray()
                    )
                    ->query(function ($query, $state, $data) {
                        if ($data['value']) {
                            return $query->whereHas('priced_seniorities', fn($q) => $q->where('seniorities.id', $data['value']));
                        }
                    })
                    ->searchable()
                    ->preload(),

                Filter::make('price_from')
                    ->columns(2)
                    ->columnSpan(2)
                    ->form([
                        TextInput::make('from')
                            ->label(__('ms_lang.price_from'))
                            ->numeric()
                            ->minValue(0)
                            ->step(0.1),
                        TextInput::make('to')
                            ->label(__('ms_lang.price_to'))
                            ->minValue(0)
                            ->numeric()
                            ->step(0.1),
                    ])
                    ->indicateUsing(function ($data) {
                        $indicators = [];

                        if ($data['from'] !== null && $data['from'] !== '') {
                            $indicators[] = __('ms_lang.price_from') . ': ' . $data['from'];
                        }

                        if ($data['to'] !== null && $data['to'] !== '') {
                            $indicators[] = __('ms_lang.price_to') . ': ' . $data['to'];
                        }

                        return $indicators;
                    })
                    ->query(function ($query, $data) {
                        if ($data['from']) {
                            $query->whereHas('priced_seniorities', fn($q) => $q->where('price', '>=', $data['from']));
                        }
                        if ($data['to']) {
                            $query->whereHas('priced_seniorities', fn($q) => $q->where('price', '<=', $data['to']));
                        }
                        return $query;
                    })
            ], layout: FiltersLayout::AboveContent)
            ->actions([
                // Tables\Actions\ViewAction::make(),
                // Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                // Tables\Actions\BulkActionGroup::make([
                //     Tables\Actions\DeleteBulkAction::make(),
                // ]),
            ])
            ->headerActions([
                ExportAction::make()
                    ->formats(['csv', 'xlsx'])
                    ->exporter(SenioritySubjectExporter::class)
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
            'index' => Pages\ListSenioritySubjects::route('/'),
            // 'create' => Pages\CreateSenioritySubject::route('/create'),
            // 'view' => Pages\ViewSenioritySubject::route('/{record}'),
            // 'edit' => Pages\EditSenioritySubject::route('/{record}/edit'),
        ];
    }

    public static function getNavigationGroup(): ?string
    {
        return __('ms_lang.user_management');
    }

    public static function getLabel(): string
    {
        return __('ms_lang.seniority_based_pricing');
    }

    public static function getNavigationLabel(): string
    {
        return __('ms_lang.seniority_based_pricing');
    }

    public static function getPluralLabel(): ?string
    {
        return __('ms_lang.seniority_based_pricing');
    }
}
