<?php

namespace Modules\Userprofile\Filament\Resources\TutorActiveResource\Pages;

use App\Models\Seniority;
use App\Models\SeniorityLog;
use App\Models\SenioritySubject;
use App\Models\Subject;
use App\Models\TeacherSubjectPrice;
use App\Models\User;
use App\Models\UserCurriculumSubject;
use Filament\Support\Enums\ActionSize;
use Modules\Userprofile\Filament\Resources\TutorActiveResource;
use Filament\Actions;
use Filament\Forms\Components\Select;
use Filament\Resources\Pages\ListRecords;
use Filament\Tables\Table;
use Filament\Forms;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Tables;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Enums\FiltersLayout as FiltersLayoutEnum;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\DB;

class ListTutorSeniorities extends ListRecords
{
    protected static string $resource = TutorActiveResource::class;

    public function getHeaderActions(): array
    {
        return [];
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([

                Tables\Columns\TextColumn::make('serial')
                    ->label('#')
                    ->alignCenter()
                    ->state(function ($record, $livewire, $rowLoop) {
                        return $rowLoop->iteration;
                    }),

                Tables\Columns\TextColumn::make('name')
                    ->label(__('ms_lang.name'))
                    ->alignCenter()
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('email')
                    ->label(__('ms_lang.email'))
                    ->alignCenter()
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('seniority.display_name.' . App::getLocale())
                    ->label(__('ms_lang.seniority'))
                    ->alignCenter()
                    ->searchable()
                    ->default(__('ms_lang.Unknown'))
                    ->sortable(),


                Tables\Columns\TextColumn::make('last_seniority_edit')
                    ->label(__('ms_lang.last_edit'))
                    ->state(fn($record) => $record->seniority_logs->last()?->created_at)
                    ->alignCenter()
                    ->dateTime()
                    ->sortable(),
            ])



            /////////////////////////////////////////////////////////////////////////
            ->filters([
                Filter::make('search')
                    ->form([
                        \Filament\Forms\Components\TextInput::make('search')
                            ->label(__('ms_lang.name') . '/' . __('ms_lang.email')),
                    ])
                    ->query(function (Builder $query, array $data) {
                        if ($search = $data['search'] ?? null) {
                            $query->where(function ($q) use ($search) {

                                $q->where('name', 'like', "%$search%")
                                    ->orWhere('email', 'like', "%$search%")
                                    ->orWhere('subjects.name', 'like', "%$search%");
                            });
                        }
                    })
                    ->columnSpan(2),
                /*********************************************************** */
                SelectFilter::make('seniority')
                    ->label(__('ms_lang.seniority'))
                    ->options(
                        Seniority::active()
                            ->orderBy('order')
                            ->get()
                            ->pluck('display_name.' . App::getLocale(), 'id')
                            ->toArray()
                    )
                    ->searchable()
                    ->preload(),

                /*************************************************** */
                SelectFilter::make('subjects')
                    ->label(__('ms_lang.subjects'))
                    ->relationship('subjects', 'name')
                    ->searchable()
                    ->preload(),

                /*************************************************** */

            ], layout: FiltersLayoutEnum::AboveContent)
            ->filtersFormColumns(2) // Adjust the number of columns in the filter form
            ->filtersFormWidth('full') // Make the filter form take full width



            ////////////////////////////////////////////////////////////////


            ->actions([

                Tables\Actions\Action::make('edit')
                    ->label(__('ms_lang.edit'))
                    ->icon('heroicon-o-pencil-square')
                    ->modalContent(fn($record) => view('teacher::filament.modals.teacher-summary', ['record' => $record]))
                    ->form(fn($record) => [
                        Select::make('seniority_id')
                            ->columnSpanFull()
                            ->searchable()
                            ->preload()
                            ->label(__('ms_lang.seniority'))
                            ->default($record->seniority_id)
                            ->required()
                            ->options(
                                Seniority::active()
                                    ->orderBy('order')
                                    ->get()
                                    ->pluck('display_name.' . App::getLocale(), 'id')
                                    ->toArray()
                            ),

                        Textarea::make('seniority_notes')
                            ->columnSpanFull()
                            ->label(__('ms_lang.notes'))
                            ->nullable(),
                    ])
                    ->action(function ($record, $data) {

                        if ($record->seniority_id == $data['seniority_id']) {
                            return;
                        }

                        DB::transaction(function () use ($record, $data) {

                            SeniorityLog::create([
                                'user_id' => $record->id,
                                'old_seniority_id' => $record->seniority_id,
                                'new_seniority_id' => $data['seniority_id'],
                                'notes' => $data['seniority_notes'] ?? null,
                            ]);

                            $subjectsIds = UserCurriculumSubject::where('user_id', $record->id)->pluck('subject_id')->toArray();

                            if ($data['seniority_id'] != $record->seniority_id) {
                                TeacherSubjectPrice::where('teacher_id', $record->id)
                                    ->whereIn('subject_id', $subjectsIds)
                                    ->delete();
                            }

                            $record->seniority_id = $data['seniority_id'];
                            $record->save();

                            $seniorities = SenioritySubject::where('seniority_id', $data['seniority_id'])
                                ->whereIn('subject_id', $subjectsIds)
                                ->get();

                            $prices = $seniorities
                                ->filter(fn($seniority) => $seniority->price !== null)
                                ->map(function ($seniority) use ($record) {
                                    if ($seniority->price !== null) {
                                        return [
                                            'teacher_id'   => $record->id,
                                            'subject_id'   => $seniority->subject_id,
                                            'hourly_rate'  => $seniority->price,
                                        ];
                                    }
                                })->toArray();

                            if ($prices) {
                                TeacherSubjectPrice::upsert(
                                    $prices,
                                    ['teacher_id', 'subject_id'],
                                    ['hourly_rate']
                                );
                            }
                        });
                    }),

            ]);
        //////////////////////////////////////////////////////////



    }
}
