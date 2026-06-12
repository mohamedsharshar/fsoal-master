<?php

namespace Modules\Teacher\Filament\Resources;

use App\Models\UserCurriculumSubject;
use Modules\Teacher\Filament\Clusters\Settings;
use Modules\Teacher\Filament\Resources\TeacherPriceResource\Pages;
use App\Models\TeacherSubjectPrice;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Toggle;
use Schmeits\FilamentCharacterCounter\Forms\Components\TextInput;
use Filament\Forms\Get;
use Filament\Support\RawJs;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\TextInputColumn;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\HtmlString;
use Filament\Notifications\Notification;

class TeacherPriceResource extends Resource
{
    protected static ?string $model = TeacherSubjectPrice::class;
    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static bool $shouldRegisterNavigation = false;

    protected static ?int $navigationSort = 4;

    public static function getNavigationLabel(): string
    {
        return __('ms_lang.pricing');
    }

    public static function getModelLabel(): string
    {
        return __('ms_lang.pricing');
    }

    public static function getPluralModelLabel(): string
    {
        return __('ms_lang.pricing');
    }


    public static function getNavigationGroup(): string
    {
        return __('ms_lang.profile');
    }

    public static function form(Form $form): Form
    {
        $isAdminManaged = config('teacher.pricing.admin_managed', false);
        $baseCurrency = config('app.currency', 'USD');
        $currencySymbol = config('teacher.currency_symbol.' . $baseCurrency, '$');
        $isEditMode = 1;

        return $form
            ->schema([
                Section::make(__('ms_lang.pricing'))
                    ->schema([
                        Placeholder::make(__('ms_lang.pricing_mode_banner'))
                            ->content(function () use ($isAdminManaged, $baseCurrency) {
                                if ($isAdminManaged) {
                                    return new HtmlString('
                                        <div class="p-4 bg-blue-100 border border-blue-300 rounded-md text-blue-800">
                                            ' . __('ms_lang.pricing_admin_managed_banner', ['currency' => $baseCurrency]) . '
                                        </div>
                                    ');
                                } else {
                                    return new HtmlString('
                                        <div class="p-4 bg-green-100 border border-green-300 rounded-md text-green-800">
                                            ' . __('ms_lang.pricing_teacher_managed_banner') . '
                                        </div>
                                    ');
                                }
                            }),

                        Section::make(__('ms_lang.subject_pricing'))
                            ->schema([
                                Placeholder::make(__('ms_lang.pricing_table'))
                                    ->content(__('ms_lang.pricing_table_info'))
                                    ->columnSpanFull(),

                                Repeater::make('subject_prices')
                                    ->label('')
                                    ->schema([
                                        Forms\Components\Select::make('subject_id')
                                            ->label(__('ms_lang.subject'))
                                            ->options(function (Get $get, $record = null) {
                                                $allSubjects = UserCurriculumSubject::where('user_id', Auth::id())
                                                    ->with('subject')
                                                    ->get()
                                                    ->filter(fn($item) => $item->subject && $item->subject->name)
                                                    ->pluck('subject.name', 'subject.id')
                                                    ->unique();

                                                $selectedSubjects = collect($get('../../subject_prices'))
                                                    ->pluck('subject_id')
                                                    ->filter()
                                                    ->toArray();

                                                $existingSubjects = collect();
                                                if (auth()->check()) {
                                                    $existingSubjects = TeacherSubjectPrice::where('teacher_id', auth()->id())
                                                        ->pluck('subject_id')
                                                        ->toArray();
                                                }

                                                $currentSubjectId = null;
                                                if ($record) {
                                                    $currentSubjectId = $record->subject_id;
                                                } else {
                                                    $currentSubjectId = $get('subject_id');
                                                }

                                                return $allSubjects->reject(function ($value, $key) use ($selectedSubjects, $existingSubjects, $currentSubjectId) {
                                                    if ($key == $currentSubjectId) {
                                                        return false;
                                                    }

                                                    return in_array($key, $selectedSubjects) || in_array($key, $existingSubjects);
                                                });
                                            })
                                            ->searchable()
                                            ->required()
                                            ->live()
                                            ->columnSpan(2),

                                        TextInput::make('hourly_rate')
                                            ->label(__('ms_lang.hourly_price'))
                                            ->required()
                                            ->numeric()
                                            ->default(0)
                                            ->minValue(0)
                                            ->step(0.5)
                                            ->mask(RawJs::make('$money($input)'))
                                            ->stripCharacters(',')
                                            ->disabled($isAdminManaged)
                                            ->live(onBlur: true)
                                            ->columnSpan(2),

                                        Section::make(__('ms_lang.offer_durations'))
                                            ->schema([
                                                Grid::make(3)
                                                    ->schema([
                                                        Toggle::make('duration_30_enabled')
                                                            ->label(__('ms_lang.30_minutes'))
                                                            ->default(true),
                                                        Toggle::make('duration_45_enabled')
                                                            ->label(__('ms_lang.45_minutes'))
                                                            ->default(true),
                                                        Toggle::make('duration_60_enabled')
                                                            ->label(__('ms_lang.60_minutes'))
                                                            ->default(true),
                                                    ])
                                            ])
                                            ->columnSpanFull(),

                                        Section::make(__('ms_lang.price_preview'))
                                            ->schema([
                                                Placeholder::make('price_30')
                                                    ->label(__('ms_lang.price_30_min'))
                                                    ->content(function (Get $get) use ($currencySymbol) {
                                                        $hourlyRate = (float) $get('hourly_rate');
                                                        if (!$hourlyRate) return "$currencySymbol 0.00";

                                                        $price = round($hourlyRate * 0.5, 2);
                                                        return "$currencySymbol " . number_format($price, 2);
                                                    })
                                                    ->hidden(fn(Get $get) => !$get('duration_30_enabled')),

                                                Placeholder::make('price_45')
                                                    ->label(__('ms_lang.price_45_min'))
                                                    ->content(function (Get $get) use ($currencySymbol) {
                                                        $hourlyRate = (float) $get('hourly_rate');
                                                        if (!$hourlyRate) return "$currencySymbol 0.00";

                                                        $price = round($hourlyRate * 0.75, 2);
                                                        return "$currencySymbol " . number_format($price, 2);
                                                    })
                                                    ->hidden(fn(Get $get) => !$get('duration_45_enabled')),

                                                Placeholder::make('price_60')
                                                    ->label(__('ms_lang.price_60_min'))
                                                    ->content(function (Get $get) use ($currencySymbol) {
                                                        $hourlyRate = (float) $get('hourly_rate');
                                                        if (!$hourlyRate) return "$currencySymbol 0.00";

                                                        $price = round($hourlyRate, 2);
                                                        return "$currencySymbol " . number_format($price, 2);
                                                    })
                                                    ->hidden(fn(Get $get) => !$get('duration_60_enabled')),
                                            ])
                                            ->columns(3)
                                            ->columnSpanFull()
                                    ])
                                    ->columns(4)
                                    ->itemLabel(
                                        fn(array $state): ?string =>
                                        isset($state['subject_id']) && $state['subject_id']
                                            ? UserCurriculumSubject::where('subject_id', $state['subject_id'])
                                            ->with('subject')
                                            ->first()?->subject?->name
                                            : null
                                    )
                                    ->defaultItems(1)
                                    // ->addActionLabel(__('ms_lang.add_subject'))
                                    ->addable(!$isEditMode)
                                    ->when(!$isEditMode, function ($repeater) {
                                        return $repeater->addActionLabel(__('ms_lang.add_subject'));
                                    })
                                    // ->deletable(false)
                                    ->columnSpanFull()
                                    ->reactive()
                            ])
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        $currencySymbol = 'SAR';

        return $table
            ->modifyQueryUsing(fn(Builder $query) => $query->where('teacher_id', Auth::id()))
            ->columns([
                TextColumn::make('subject.name')
                    ->label(__('ms_lang.subject'))
                    ->searchable()
                    ->sortable()
                    ->weight('medium')
                    ->alignCenter(),

                TextInputColumn::make('hourly_rate')
                    ->label(__('ms_lang.hourly_price'))
                    ->type('number')
                     ->default(0)
                     ->step(0.1)
                    ->rules(['required', 'numeric', 'min:0'])
                    ->sortable()
                    ->extraAttributes([
                        'class' => 'text-center align-middle',
                        'style' => 'vertical-align: middle; text-align: center; height: 100%; display: flex; justify-content: center; align-items: center;',
                    ])
                    ->extraInputAttributes([
                        'class' => 'text-center',
                        'style' => 'text-align: center; width: 100%;',
                    ])
                    ->updateStateUsing(callback: function ($state, $record, $livewire) {
                        $livewire->updatePendingPrice($record->id, $state);
                        return $state;
                    })
                    ->state(function ($record, $livewire) {
                        if (isset($livewire->pendingPrices[$record->id])) {
                            return $livewire->pendingPrices[$record->id];
                        }
                        return $record->hourly_rate ?? 0;
                    }),

                TextColumn::make('price_60')
                    ->label(__('ms_lang.price_60_min'))
                    ->getStateUsing(function ($record, $livewire) use ($currencySymbol) {
                        if (isset($livewire->pendingPrices[$record->id])) {
                            return $currencySymbol . ' ' . $livewire->pendingPrices[$record->id];
                        }
                        return $currencySymbol . ' ' . ($record->hourly_rate ?? 0);
                    })
                    ->weight('medium')
                    ->alignCenter(),

                TextColumn::make('created_at')
                    ->label(__('ms_lang.created_at'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->alignCenter(),
            ])
            ->actions([])
            ->bulkActions([])
            ->paginated([10, 25, 50])
            ->emptyStateHeading(__('ms_lang.no_subjects'))
            ->emptyStateDescription(__('ms_lang.add_your_first_subject_pricing'))
            ->emptyStateIcon('heroicon-o-currency-dollar');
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
            // 'index' => Pages\ListTeacherPrices::route('/'),
            // 'create' => Pages\CreateTeacherPrice::route('/create'),
            // 'edit' => Pages\EditTeacherPrice::route('/{record}/edit'),
        ];
    }
}
