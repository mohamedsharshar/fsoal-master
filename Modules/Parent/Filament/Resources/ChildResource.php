<?php

namespace Modules\Parent\Filament\Resources;

use Filament\Forms\Components\Placeholder;
use Michaeld555\FilamentCroppie\Components\Croppie;
use Modules\Parent\Filament\Resources\ChildResource\Pages;
use Modules\Parent\Filament\Resources\ChildResource\RelationManagers;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Components\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Tabs;
use Filament\Forms\Components\Tabs\Tab;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Actions\Action as ActionsAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;
use Modules\Parent\Filament\Clusters\Settings;
use Schmeits\FilamentCharacterCounter\Forms\Components\TextInput;
use Tapp\FilamentTimezoneField\Forms\Components\TimezoneSelect;
use Ysfkaya\FilamentPhoneInput\Forms\PhoneInput;
use Illuminate\Support\HtmlString;


class ChildResource extends Resource
{
    protected static ?string $model = User::class;
    protected static ?int $navigationSort = 4;
    // protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    // protected static ?string $cluster = Settings::class;

    public static function getNavigationGroup(): string
    {
        return __('ms_lang.account_settings');
    }
    public $recommendedStudents = [];

    public static function form(Form $form): Form
    {
        $settings = getSettings();
        return $form
            ->schema([
                Tabs::make('profile')
                    ->tabs([
                        Tab::make(__('ms_lang.general'))
                            ->schema([
                                // Forms\Components\TextInput::make('username')
                                //     ->label(__('ms_lang.username'))
                                //     ->readOnly()
                                //     ->columnSpanFull()
                                //     ->helperText(fn(Get $get) => config('app.url') . '/' . $get('username'))
                                //     ->default(),
                                TextInput::make('name')
                                    ->label(__('ms_lang.first_name'))
                                    ->required()
                                    ->minLength(2)
                                    ->columnSpanFull()
                                    ->inlineLabel()
                                    ->maxLength(length: 60),
                                TextInput::make('lname')
                                    ->label(__('ms_lang.last_name'))
                                    ->required()
                                    ->columnSpanFull()
                                    ->inlineLabel()
                                    ->minLength(2)
                                    ->maxLength(60),


                                TextInput::make('email')
                                    ->label(__('ms_lang.email'))
                                    ->email()
                                    ->columnSpanFull()
                                    ->inlineLabel()
                                    ->helperText(__('ms_lang.email_optional_auto_generated')),

                                    
                                TextInput::make('details.prefered_name')
                                    ->label(__('ms_lang.prefered_name'))
                                    ->columnSpanFull()
                                    ->inlineLabel()
                                    ->minLength(2)
                                    ->maxLength(60),
                                Select::make('gender')
                                    ->label(__('ms_lang.gender'))
                                    ->columnSpanFull()
                                    ->inlineLabel()
                                    ->options([
                                        'male' => __('ms_lang.male'),
                                        'female' => __('ms_lang.female'),
                                        'null' => __('ms_lang.prefer_not_to_say')
                                    ]),

                                DatePicker::make('date_of_birth')
                                    ->label(__('ms_lang.date_of_birth'))
                                    ->required()
                                    ->live()
                                    ->columnSpanFull()
                                    ->afterStateUpdated(function ($state, Set $set, Get $get) use ($settings) {
                                        if (getAge($state) < $settings->min_independent_login) {
                                            $set('login_type', 'pin');
                                        }
                                    })
                                    ->before(\Carbon\Carbon::today())
                                    ->inlineLabel()
                                    ->helperText(fn($get) => $get('date_of_birth') ? getAge($get('date_of_birth')) . ' ' . __('ms_lang.years') : null),

                                Select::make('country_id')
                                    ->label(__('ms_lang.nationality'))
                                    ->relationship('country', 'name')
                                    ->columnSpanFull()
                                    // ->default('SA')
                                    ->inlineLabel()
                                    ->preload()
                                    ->searchable(),
                                PhoneInput::make('phone')
                                    ->label(__('ms_lang.phone'))
                                    ->required()
                                    ->columnSpanFull()
                                    ->default('+966')
                                    ->inlineLabel()
                                    ->formatOnDisplay()
                                    ->formatAsYouType(),
                                // TimezoneSelect::make('timezone')
                                //     ->label(__('ms_lang.timezone'))
                                //     ->live()
                                //     ->columnSpanFull()
                                //     ->inlineLabel()
                                //     ->helperText(__('ms_lang.timezone_warning')),
                                Select::make('user_lang')
                                    ->label(__('ms_lang.notification_langauge'))
                                    ->columnSpanFull()
                                    ->inlineLabel()
                                    ->options([
                                        'ar' => __('ms_lang.arabic'),
                                        'en' => __('ms_lang.english'),
                                    ]),

                                Select::make('curriculum_id')
                                    ->label(__('ms_lang.curriculum'))
                                    ->options(fn() => \App\Models\Curriculum::pluck('name', 'id'))
                                    ->columnSpanFull()
                                    ->inlineLabel()
                                    ->live()
                                    ->preload()
                                    ->searchable(),

                                Select::make('subject_id')
                                    ->label(__('ms_lang.subject'))
                                    ->options(function (Get $get) {
                                        $curriculumId = $get('curriculum_id');
                                        if (!$curriculumId) {
                                            return [];
                                        }
                                        return \App\Models\Subject::where('curriculum_id', $curriculumId)
                                            ->pluck('name', 'id');
                                    })
                                    ->columnSpanFull()
                                    ->inlineLabel()
                                    ->required()
                                    ->visible(fn(Get $get) => !empty($get('curriculum_id')))
                                    ->searchable(),

                                TextInput::make('details.student_id')
                                    ->label(__('ms_lang.student_id'))
                                    ->columnSpanFull()
                                    ->inlineLabel()
                                    ->minLength(2)
                                    ->maxLength(60),

                                Toggle::make('can_login')
                                    ->label(__('ms_lang.can_login'))
                                    ->default(false)
                                    ->live(),

                                Select::make('login_type')
                                    ->label(__('ms_lang.login_type'))
                                    ->columnSpanFull()
                                    ->inlineLabel()
                                    ->live()
                                    ->options(function (Get $get) use ($settings) {
                                        if (getAge($get('date_of_birth')) < $settings->min_independent_login) {
                                            return [
                                                'pin' => __('ms_lang.PIN_code'),
                                            ];
                                        } else {
                                            return [
                                                'upwrd' => __('ms_lang.username_password'),
                                                'pin' => __('ms_lang.PIN_code'),
                                                'invite' => __('ms_lang.invite_link'),
                                            ];
                                        };
                                    })
                                    ->afterStateUpdated(function ($state, Set $set, Get $get) use ($settings) {
                                        if ($state == 'pin' && !$get('pin_code')) {
                                            $set('pin_code', random_int(10000000, 99999999));
                                        } elseif ($state == 'invite' && !$get('invite_link')) {
                                            $link = asset("/invitaion/" . base64_encode(Auth::id()) . "/" . random_int(10000000, 99999999));
                                            $set('invite_link', $link);
                                        }
                                    })
                                    ->visible(fn(Get $get) => $get('can_login')),

                                Section::make(__('ms_lang.username_password'))
                                    ->schema([
                                        TextInput::make('username')
                                            ->label(__('ms_lang.username'))
                                            ->unique(ignoreRecord: true)
                                            ->maxLength(255)
                                            ->columnSpanFull()
                                            ->inlineLabel()
                                            ->visible(fn(Get $get) => $get('can_login'))
                                            ->required(fn(Get $get) => $get('can_login')),

                                        TextInput::make('password')
                                            ->label(__('ms_lang.temp_password'))
                                            ->password()
                                            ->columnSpanFull()
                                            ->inlineLabel()
                                            ->revealable()
                                            ->rules([
                                                Password::min(8)
                                                    ->mixedCase()
                                                    ->letters()
                                                    ->numbers()
                                                    ->symbols()
                                                    ->uncompromised(),
                                            ])
                                            ->maxLength(255)
                                            ->visible(fn(Get $get) => $get('can_login'))
                                            ->required(fn(Get $get, $context) => $get('can_login') && $context == 'create'),
                                    ])
                                    ->visible(fn(Get $get) => $get('can_login') && $get('login_type') == 'upwrd'),

                                Section::make(__('ms_lang.PIN_code'))
                                    ->schema([
                                        TextInput::make('pin_code')
                                            ->label(__('ms_lang.PIN_code'))
                                            ->unique(ignoreRecord: true)
                                            ->maxLength(8)
                                            ->minLength(8)
                                            ->columnSpanFull()
                                            ->inlineLabel()
                                            ->live()
                                            ->numeric()
                                            // ->disabled()
                                            ->readOnly()
                                            ->visible(fn(Get $get) => $get('can_login'))
                                            ->required(fn(Get $get) => $get('can_login')),
                                    ])
                                    ->visible(fn(Get $get) => $get('can_login') && $get('login_type') == 'pin'),

                                Section::make(__('ms_lang.invite_link'))
                                    ->schema([
                                        TextInput::make('invite_link')
                                            ->label(__('ms_lang.PIN_code'))
                                            ->unique(ignoreRecord: true)
                                            ->columnSpanFull()
                                            ->inlineLabel()
                                            // ->disabled()
                                            ->readOnly()
                                            ->live()
                                            ->visible(fn(Get $get) => $get('can_login'))
                                            ->required(fn(Get $get) => $get('can_login')),
                                    ])
                                    ->visible(fn(Get $get) => $get('can_login') && $get('login_type') == 'invite'),

                                // Section::make('Calendar Sync')
                                //     ->schema([

                                //         \Filament\Forms\Components\View::make('modules.Parent.filament.forms.calendar-sync-section')
                                //             ->viewData([
                                //                 'user' => fn ($record) => $record,
                                //             ]),
                                //     ]),

                                // Section::make(__('ms_lang.recommended_student'))
                                //     ->schema([
                                //         Select::make('recommended_student')
                                //             ->label(__('ms_lang.recommended_student'))
                                //             ->columnSpanFull()
                                //             ->inlineLabel()
                                //             ->options(function (Get $get){
                                //                         $users = User::selectRaw('CONCAT_WS(" ", name, lname) as full_name, id')
                                //                             ->where('parent_id', 0)
                                //                             ->where('name', $get('name'))
                                //                             ->where('lname', $get('lname'))
                                //                             ->whereNot('parent_id', Auth::id())
                                //                             ->whereDate('date_of_birth', $get('date_of_birth'))
                                //                             ->pluck('full_name', 'id')
                                //                             ->toArray();
                                //                         return $users;
                                //                     })
                                //             ->live()
                                //             ->helperText(__('ms_lang.recommended_student_helptext'))
                                //             ->suffixAction(
                                //             Action::make(__('ms_lang.choose_student'))
                                //                     ->icon('heroicon-o-link')
                                //                     ->action(function (Get $get) {
                                //                         User::find($get('recommended_student'))->update([
                                //                             'parent_id' => Auth::id(),
                                //                         ]);
                                //                         return redirect(self::getUrl('view', ['record' => $get('recommended_student')]));
                                //                     })
                                //             ),

                                //     ])
                                //     ->visible(fn(Get $get, $context) => User::where('parent_id', 0)
                                //                             ->where( 'name', $get('name'))
                                //                             ->where('lname', $get('lname'))
                                //                             ->whereNot('parent_id', Auth::id())
                                //                             ->whereDate('date_of_birth', $get('date_of_birth'))
                                //                             ->pluck('name', 'id')
                                //                             ->toArray() && ($context == 'create')),

                            ])->columns(2),

                        Tab::make(__('ms_lang.photo & video'))
                            ->schema([
                                Croppie::make('img')
                                    ->label(__('ms_lang.profile_image'))
                                    ->image()
                                    ->live()
                                    ->avatar()
                                    ->helperText(__('ms_lang.Profile picture info text 2.00 MB png, jpg, jpeg, gif, bmp'))
                                    // ->imageEditor()
                                    ->imageEditorAspectRatios(["1:1"])
                                    ->acceptedFileTypes(['image/png', 'image/jpg', 'image/jpeg'])
                                    ->maxSize(5243)
                                    ->showZoomer(true)
                                    ->directory('Parents/photos')
                                    ->columnSpan(1),
                                Placeholder::make('image_previews')
                                    ->label(__('ms_lang.image_previews'))
                                    ->visible(fn(Get $get) => !empty($get('img')))
                                    ->hidden(fn(Get $get) => empty($get('img')))
                                    ->content(function ($get) {
                                        $image = is_string(array_values($get('img'))[0]) ? asset('uploads/' . array_values($get('img'))[0]) : null;
                                        $imageUrl = $image ?: array_values($get('img'))[0]->temporaryUrl();
                                        if (!$imageUrl) {
                                            return new \Illuminate\Support\HtmlString('
                                                <div class="p-4 border border-dashed border-gray-300 rounded-lg text-center bg-gray-50 dark:bg-gray-800 dark:border-gray-700 mt-4">
                                                    <div class="text-gray-400 dark:text-gray-500 text-sm">' . __('ms_lang.no_image_uploaded') . '</div>
                                                </div>
                                            ');
                                        }

                                        $sizes = [
                                            ['style' => 'width:240px; height:240px;', 'label' => 'BG (240×240)'],
                                            ['style' => 'width:120px; height:120px;', 'label' => 'MD (120×120)'],
                                            ['style' => 'width:40px; height:40px;', 'label' => 'SM (40×40)'],
                                        ];

                                        $html = '
                                        <div class="mt-6">
                                            <div class="flex flex-wrap items-end justify-center gap-6 p-4 bg-gray-50 dark:bg-gray-800 rounded-lg">';

                                        foreach ($sizes as $item) {
                                            $html .= '
                                            <div class="flex flex-col items-center">
                                                <div class="text-sm font-medium mb-2 text-gray-700 dark:text-gray-300">' . $item['label'] . '</div>
                                                <div class=" rounded-full overflow-hidden border-4 border-white dark:border-gray-700 shadow-lg" style="' . $item['style'] . '">
                                                    <img
                                                        src="' . $imageUrl . '"
                                                        alt="Circular preview"
                                                        class="w-full h-full object-cover"
                                                    >
                                                </div>
                                            </div>';
                                        }

                                        $html .= '</div></div>';

                                        return new HtmlString($html);
                                    })
                                    ->columnSpan(1),
                            ]),
                    ])
                    ->columnSpanFull()
                // ->persistTabInQueryString(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn($query) => $query->where('parent_id', Auth::id()))
            ->columns([
                TextColumn::make('name')
                    ->label(__('ms_lang.name'))
                    ->formatStateUsing(fn($record) => "$record->name $record->lname")
                    ->searchable(),
                TextColumn::make('date_of_birth')
                    ->label(__('ms_lang.age'))
                    ->formatStateUsing(fn($record) => \Carbon\Carbon::parse($record->date_of_birth)->age)
                    ->searchable(),
                TextColumn::make('gender')
                    ->label(__('ms_lang.gender'))

            ])
            ->filters([])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
                Tables\Actions\Action::make('archive')
                    ->visible(fn($record) => $record->status !== 'suspended')
                    ->label(__('ms_lang.archive'))
                    ->color('danger')
                    ->requiresConfirmation()
                    ->modalContent(fn($record) => view('modules.parent.filament.pages.archive', ['image' => $record->img, 'name' => $record->title]))
                    // ->modalHeading(fn ($record) => __('ms_lang.archive_child', ['child' => "$record->name $record->lname"]))
                    ->modalDescription(fn($record) => __('ms_lang.archive_child_desc'))
                    ->action(function ($record) {
                        $record->update([
                            'status' => 'suspended',
                        ]);
                        Notification::make()
                            ->title(__('ms_lang.archived_successfully'))
                            ->success()
                            ->send();
                    })
                    ->icon('heroicon-o-archive-box-arrow-down'),
                Tables\Actions\Action::make('restore')
                    ->visible(fn($record) => $record->status == 'suspended')
                    ->label(__('ms_lang.restore'))
                    ->color('success')
                    // ->requiresConfirmation()
                    // ->modalContent(fn($record) => view('modules.parent.filament.pages.archive', ['record' => $record]))
                    // ->modalHeading(fn ($record) => __('ms_lang.archive_child', ['child' => "$record->name $record->lname"]))
                    // ->modalDescription(fn ($record) => __('ms_lang.archive_child_desc'))
                    ->action(function ($record) {
                        $record->update([
                            'status' => 'active',
                        ]);

                        Notification::make()
                            ->title(__('ms_lang.restored_successfully'))
                            ->success()
                            ->send();
                    })
                    ->icon('heroicon-o-archive-box-x-mark'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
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
            'index' => Pages\ListChildren::route('/'),
            'create' => Pages\CreateChild::route('/create'),
            'view' => Pages\ViewChild::route('/{record}'),
            'edit' => Pages\EditChild::route('/{record}/edit'),
        ];
    }

    public static function getNavigationLabel(): string
    {
        return __('ms_lang.children');
    }

    public static function getModelLabel(): string
    {
        return __('ms_lang.children');
    }

    public static function getPluralModelLabel(): string
    {
        return __('ms_lang.children');
    }
}
