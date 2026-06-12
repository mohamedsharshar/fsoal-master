<?php

namespace Modules\Teacher\Filament\Resources;

use Modules\Teacher\Filament\Clusters\Settings;
use Modules\Teacher\Filament\Resources\TeacherProfileResource\Pages;
use Modules\Teacher\Filament\Resources\TeacherProfileResource\RelationManagers;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Forms;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Tabs;
use Filament\Forms\Components\Tabs\Tab;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\View;
use Filament\Forms\Components\ViewField;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Support\RawJs;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\HtmlString;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Michaeld555\FilamentCroppie\Components\Croppie;
use Modules\Teacher\Filament\Clusters\Teacher as ClustersTeacher;
use Modules\Teacher\Filament\Resources\TeacherProfileResource\RelationManagers\AddressesRelationManager;
use Modules\Teacher\Filament\Resources\TeacherProfileResource\Widgets\ProfileProgressWidget;
use Tapp\FilamentTimezoneField\Forms\Components\TimezoneSelect;
use Ysfkaya\FilamentPhoneInput\Forms\PhoneInput;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile as TempFile;
use Schmeits\FilamentCharacterCounter\Forms\Components\Textarea as ComponentsTextarea;

class TeacherProfileResource extends Resource
{
    protected static ?string $model = User::class;
    protected static ?int $navigationSort = 1;
    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    // protected static ?string $cluster = Settings::class;

    public static function form(Form $form): Form
    {


        $youtubeId = null;

        return $form
            ->schema([
                Tabs::make('profile')
                    ->tabs([
                        Tab::make(__('ms_lang.general'))
                            ->schema([

                                ViewField::make('')
                                    ->view('teacher::filament.components.account-info')
                                    ->columnSpanFull(),

                                TextInput::make('name')
                                    ->label(__('ms_lang.first_name'))
                                    ->required()
                                    ->minLength(2)
                                    ->columnSpan(1)
                                    ->maxLength(length: 50),
                                TextInput::make('lname')
                                    ->label(__('ms_lang.last_name'))
                                    ->required()
                                    ->columnSpan(1)
                                    ->minLength(2)
                                    ->maxLength(50),
                                Select::make('gender')
                                    ->label(__('ms_lang.gender'))
                                    ->required()
                                    ->columnSpan(1)
                                    ->options([
                                        'male' => __('ms_lang.male'),
                                        'female' => __('ms_lang.female'),
                                        'null' => __('ms_lang.prefer_not_to_say')
                                    ]),
                                Select::make('country_id')
                                    ->label(__('ms_lang.country'))
                                    ->relationship('country', 'name')
                                    ->searchable()
                                    ->columnSpan(1)
                                    ->preload(),
                                PhoneInput::make('phone')
                                    ->label(__('ms_lang.phone'))
                                    ->required()
                                    ->formatOnDisplay()
                                    ->formatAsYouType(),
                                TimezoneSelect::make('timezone')
                                    ->label(__('ms_lang.timezone'))
                                    ->live()
                                    ->helperText(__('ms_lang.timezone_warning')),
                                Select::make('user_lang')
                                    ->label(__('ms_lang.notification_langauge'))
                                    ->options([
                                        'ar' => __('ms_lang.arabic'),
                                        'en' => __('ms_lang.english'),
                                    ]),
                                Select::make('lesson_buffer_time')
                                    ->label(__('ms_lang.lesson_buffer_time'))
                                    ->options([
                                        0 => __('ms_lang.buffer_time.immediate'),
                                        180 => __('ms_lang.buffer_time.3h'),
                                        360 => __('ms_lang.buffer_time.6h'),
                                        720 => __('ms_lang.buffer_time.12h'),
                                        1440 => __('ms_lang.buffer_time.24h'),
                                        'custom' => __('ms_lang.buffer_time.custom'),
                                    ])
                                    ->live()
                                    ->required()
                                    ->default(0),
                                TextInput::make('custom_buffer_time')
                                    ->label(__('ms_lang.custom_buffer_time'))
                                    ->placeholder(__('ms_lang.time_buffer_placeholder'))
                                    ->regex('/^\d+(h|m)$/')
                                    ->default(0)
                                    ->hidden(fn(Get $get) => $get('lesson_buffer_time') !== 'custom')
                                    ->required(fn(Get $get) => $get('lesson_buffer_time') === 'custom'),
                                Toggle::make('trial_lesson')
                                    ->label(__('ms_lang.trial_lesson'))
                                    ->default(false),

                                // Toggle::make('details.trial_lesson')
                                //     ->label(__('ms_lang.trial_lesson'))
                                //     ->default(false),

                                // Section::make('Calendar Sync')
                                //     ->schema([

                                //         \Filament\Forms\Components\View::make('modules.teacher.filament.forms.calendar-sync-section')
                                //             ->viewData([
                                //                 'user' => fn ($record) => $record,
                                //             ]),
                                //     ]),
                            ])->columns(2),

                        Tab::make(__('ms_lang.photo & video'))
                            ->schema([

                                Croppie::make('img')
                                    ->label(__('ms_lang.profile_image'))
                                    ->image()
                                    ->live()
                                    ->imageEditorAspectRatios(["1:1"])
                                    ->acceptedFileTypes(['image/png', 'image/jpg', 'image/jpeg'])
                                    ->maxSize(5243)
                                    ->disk('public')
                                    ->showZoomer(true)
                                    ->directory('teachers/photos')
                                    ->columnSpan(1)
                                    ->extraAttributes(['style' => 'max-width: 300px;']),

                                Placeholder::make('image_previews')
                                    ->label(__('ms_lang.image_previews'))
                                    ->visible(fn(Get $get) => !empty($get('img')))
                                    ->hidden(fn(Get $get) => empty($get('img')))
                                    ->content(function ($get) {
                                        if (is_string(array_values($get('img'))[0])) {
                                            $imageUrl = asset('uploads/' . array_values($get('img'))[0]);
                                        } else {
                                            $imageUrl = $get('img') ? array_values($get('img'))[0]->temporaryUrl() : null;
                                        }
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
                                            <div class="flex flex-wrap items-end justify-start gap-6 p-4 bg-gray-50 dark:bg-gray-800 rounded-lg">';

                                        foreach ($sizes as $item) {
                                            $html .= '
                                            <div class="flex flex-col items-center">
                                                <div class="text-sm font-medium mb-2 text-gray-700 dark:text-gray-300">' . $item['label'] . '</div>
                                                <div class=" rounded-full overflow-hidden border-4 border-white dark:border-gray-700 shadow-lg" style="' . $item['style'] . '">
                                                    <img
                                                        src="' . $imageUrl . '"
                                                        alt="Circular preview"
                                                        class="w-full h-full object-cover"
                                                        loading="lazy"
                                                    >
                                                </div>
                                            </div>';
                                        }

                                        $html .= '</div></div>';

                                        return new HtmlString($html);
                                    })
                                    ->columnSpan(1),

                                TextInput::make('intro_video')
                                    ->label(__('ms_lang.intro_video'))
                                    ->placeholder('https://www.youtube.com/watch?v=...')
                                    ->url()
                                    ->extraAttributes([
                                        'style' => 'direction: ltr',
                                    ])
                                    ->columnSpan(1)
                                    ->live(),
                                Placeholder::make('video_preview')
                                    ->label(__('ms_lang.video_preview'))
                                    ->visible(fn(Get $get) => !empty($get('intro_video')))
                                    ->hidden(fn(Get $get) => empty($get('intro_video')))
                                    ->content(function ($get) use ($youtubeId) {
                                        if (preg_match('/(?:youtube\.com\/(?:[^\/\n\s]+\/\S+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([a-zA-Z0-9_-]{11})/', $get('intro_video'), $matches)) {
                                            $youtubeId = $matches[1];
                                        } else {
                                            $youtubeId = null;
                                        }

                                        $embedUrl = "https://www.youtube.com/embed/{$youtubeId}";

                                        return new HtmlString('
                                            <div class="mt-6">
                                                <div class="bg-black rounded-lg overflow-hidden shadow-lg aspect-video max-w-2xl mx-auto">
                                                    <iframe
                                                        src="' . $embedUrl . '"
                                                        frameborder="0"
                                                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                                        allowfullscreen
                                                        class="w-full h-full"
                                                        style="min-height: 368px;"
                                                    ></iframe>
                                                </div>
                                                <div class="mt-2 text-sm text-gray-600 dark:text-gray-400">
                                                    Video ID: <code class="px-1 py-0.5 bg-gray-100 dark:bg-gray-700 rounded">' . $youtubeId . '</code>
                                                </div>
                                            </div>
                                        ');
                                    })
                                    ->columnSpan(1),

                                      View::make('teacher::filament.components.image-information'),

                            ]),

                        Tab::make(__('ms_lang.bio'))
                            ->schema([
                                Textarea::make('bio.ar')
                                    ->label(__('ms_lang.bio'))
                                    ->required()
                                    ->rows(5)


                                    ->columnSpanFull()
                                    ->extraAttributes([
                                        'style' => 'dir: rtl',
                                    ]),
                                Textarea::make('bio.en')
                                    ->label(__('ms_lang.bio_en'))
                                    ->required()
                                    ->rows(5)

                                    ->columnSpanFull()
                                    ->extraAttributes([
                                        'style' => 'direction: ltr',
                                    ]),
                            ]),




                    ])
                    ->columnSpanFull()
                // ->persistTabInQueryString(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label(__('ms_lang.name'))
                    ->searchable(),
                TextColumn::make('email')
                    ->label(__('ms_lang.email'))
                    ->searchable(),
                TextColumn::make('gender')
                    ->label(__('ms_lang.gender'))
                    ->formatStateUsing(fn($state) => $state === 'male' ? __('ms_lang.male') : __('ms_lang.female')),
                TextColumn::make('country.name')
                    ->label(__('ms_lang.country')),
                TextColumn::make('phone')
                    ->label(__('ms_lang.phone')),
                TextColumn::make('lessons_count')
                    ->label(__('ms_lang.lessons'))
                    ->sortable(),


                TextColumn::make('created_at')
                    ->label(__('ms_lang.registered_at'))
                    ->date()
                    ->sortable(),

                TextColumn::make('status')
                    ->label(__('ms_lang.status'))
                    ->badge()
                    ->formatStateUsing(function ($state) {
                        return __('ms_lang.' . $state);
                    })
                    ->colors([
                        'gray' => 'pending',
                        'success' => 'active',
                        'warning' => 'suspended',
                        'danger' => 'banned',
                    ]),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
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
            // AddressesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        // dd($this->authId);
        return [
            'index' => Pages\EditTeacherProfile::route('/{record?}/edit'),
            // 'create' => Pages\CreateTeacherProfile::route('/create'),
            'edit' => Pages\EditTeacherProfile::route('/{record}/edit'),
        ];
    }

    public static function getWidgets(): array
    {
        return [
            ProfileProgressWidget::class,
        ];
    }

    public static function getNavigationUrl(): string
    {
        //return self::getUrl('edit', ['record' => Auth::id()]);
        if (Auth::check()) {
            return self::getUrl('edit', ['record' => Auth::id()]);
        }
    return url('/');
    }

    public static function getNavigationLabel(): string
    {
        return __('ms_lang.personal_information');
    }

    public static function getModelLabel(): string
    {
        return __('ms_lang.personal_information');
    }

    public static function getPluralModelLabel(): string
    {
        return __('ms_lang.personal_information');
    }

    public static function getNavigationBadge(): ?string
    {
        return '';
    }
    public static function getNavigationBadgeColor(): ?string
    {
        $user = Auth::user();
        return $user?->username ? 'success' : 'danger';
    }

    public static function getNavigationGroup(): string
    {
        return __('ms_lang.profile');
    }
}
