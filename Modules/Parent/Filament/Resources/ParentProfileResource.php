<?php

namespace Modules\Parent\Filament\Resources;

use Modules\Parent\Filament\Clusters\Settings;
use Modules\Parent\Filament\Resources\ParentProfileResource\Pages;
use Modules\Parent\Filament\Resources\ParentProfileResource\RelationManagers;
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
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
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
// use Modules\Parent\Filament\Clusters\Parent as ClustersParent;
use Modules\Parent\Filament\Resources\ParentProfileResource\RelationManagers\AddressesRelationManager;
use Modules\Parent\Filament\Resources\ParentProfileResource\Widgets\ProfileProgressWidget;
use Modules\Parent\Filament\Resources\ChildResource;
use Tapp\FilamentTimezoneField\Forms\Components\TimezoneSelect;
use Ysfkaya\FilamentPhoneInput\Forms\PhoneInput;

class ParentProfileResource extends Resource
{
    protected static ?string $model = User::class;
    protected static ?int $navigationSort = 1;
    protected static ?string $navigationIcon = 'heroicon-o-cog-8-tooth';

    public static function form(Form $form): Form
    {

        return $form
            ->schema([
                Tabs::make('profile')
                    ->tabs([
                        Tab::make(__('ms_lang.general'))
                            ->schema([
                                Placeholder::make('croppie_styles')
                                    ->label('')
                                    ->content(new HtmlString('
                                        <style>
                                            .croppie-center-square {
                                                display: flex;
                                                justify-content: center;
                                                align-items: center;
                                                width: 100%;
                                            }
                                            .croppie-center-square .fi-fo-field-wrapper {
                                                display: flex;
                                                justify-content: center;
                                                align-items: center;
                                                width: 100%;
                                            }
                                            .croppie-center-square .fi-fo-field-wrapper-label {
                                                text-align: center;
                                                width: 100%;
                                            }
                                            .croppie-center-square .fi-input-wrp,
                                            .croppie-center-square .fi-btn {
                                                display: flex;
                                                justify-content: center;
                                                margin: 0 auto;
                                            }
                                            .croppie-center-square .croppie-wrapper,
                                            .croppie-center-square [wire\:id],
                                            .croppie-center-square > div > div {
                                                width: 200px !important;
                                                height: 200px !important;
                                                border-radius: 32px !important;
                                                overflow: hidden !important;
                                                margin: 0 auto !important;
                                            }
                                            .croppie-center-square .croppie-container,
                                            .croppie-center-square .croppie-container canvas,
                                            .croppie-center-square .croppie-container img {
                                                width: 200px !important;
                                                height: 200px !important;
                                                border-radius: 32px !important;
                                                object-fit: cover !important;
                                            }
                                            .croppie-center-square button.fi-btn {
                                                border-radius: 32px !important;
                                                margin-top: 1rem;
                                            }
                                            .croppie-center-square .fi-fo-upload {
                                                border-radius: 32px !important;
                                                overflow: hidden !important;
                                            }
                                        </style>
                                    '))
                                    ->columnSpan(2),
                                Grid::make(1)
                                    ->schema([
                                        FileUpload::make('img')
                                            ->label(__('ms_lang.profile_image'))
                                            ->image()
                                            ->live()
                                            ->avatar()
                                            ->acceptedFileTypes(['image/png', 'image/jpg', 'image/jpeg'])
                                            ->maxSize(5243)
                                            ->disk('public')
                                     
                                            ->directory('parents/photos')
                                            ->extraAttributes([
                                                'class' => 'croppie-center-square',
                                            ]),
                                    ])
                                    ->extraAttributes([
                                        'style' => 'display: flex; justify-content: center; align-items: center; width: 100%;',
                                    ])
                                    ->columnSpan(2),




                                Forms\Components\TextInput::make('username')
                                    ->label(__('ms_lang.username'))
                                    // ->readOnly()
                                    ->columnSpan(1)

                                    ->default(Auth::user()->username),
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
                                    ->columnSpan(1)
                                    
                                    ->formatOnDisplay()
                                    ->formatAsYouType(),
                                TimezoneSelect::make('timezone')
                                    ->label(__('ms_lang.timezone'))
                                    ->live()
                                    ->columnSpan(1)
                                    
                                    ->helperText(__('ms_lang.timezone_warning')),
                                Select::make('user_lang')
                                    ->label(__('ms_lang.notification_langauge'))
                                    ->columnSpan(1)
                                    
                                    ->options([
                                        'ar' => __('ms_lang.arabic'),
                                        'en' => __('ms_lang.english'),
                                    ]),
                                // Section::make('Calendar Sync')
                                //     ->schema([

                                //         \Filament\Forms\Components\View::make('modules.Parent.filament.forms.calendar-sync-section')
                                //             ->viewData([
                                //                 'user' => fn ($record) => $record,
                                //             ]),
                                //     ]),
                            ])->columns(2),

                        Tab::make(__('ms_lang.photo & video'))
                            ->schema([
                                Placeholder::make('croppie_styles')
                                    ->label('')
                                    ->content(new HtmlString('
                                    <style>
                                        .croppie-center-square {
                                            display: flex;
                                            justify-content: center;
                                            align-items: center;
                                            width: 100%;
                                        }
                                        .croppie-center-square .fi-fo-field-wrapper {
                                            display: flex;
                                            justify-content: center;
                                            align-items: center;
                                            width: 100%;
                                        }
                                        .croppie-center-square .fi-fo-field-wrapper-label {
                                            text-align: center;
                                            width: 100%;
                                        }
                                        .croppie-center-square .fi-input-wrp,
                                        .croppie-center-square .fi-btn {
                                            display: flex;
                                            justify-content: center;
                                            margin: 0 auto;
                                        }
                                        .croppie-center-square .croppie-wrapper,
                                        .croppie-center-square [wire\:id],
                                        .croppie-center-square > div > div {
                                            width: 200px !important;
                                            height: 200px !important;
                                            border-radius: 32px !important;
                                            overflow: hidden !important;
                                            margin: 0 auto !important;
                                        }
                                        .croppie-center-square .croppie-container,
                                        .croppie-center-square .croppie-container canvas,
                                        .croppie-center-square .croppie-container img {
                                            width: 200px !important;
                                            height: 200px !important;
                                            border-radius: 32px !important;
                                            object-fit: cover !important;
                                        }
                                        .croppie-center-square button.fi-btn {
                                            border-radius: 32px !important;
                                            margin-top: 1rem;
                                        }
                                        .croppie-center-square .fi-fo-upload {
                                            border-radius: 32px !important;
                                            overflow: hidden !important;
                                        }
                                    </style>
                                '))
                                    ->columnSpan(2),
                                Grid::make(1)
                            ->schema([
                                FileUpload::make('img')
                                    ->label(__('ms_lang.profile_image'))
                                    ->image()
                                    ->live()
                                    ->avatar()
                                    ->acceptedFileTypes(['image/png', 'image/jpg', 'image/jpeg'])
                                    ->maxSize(5243)
                                    ->disk('public')
                                 
                                    ->directory('parents/photos')
                                            ->extraAttributes([
                                                'class' => 'croppie-center-square',
                                            ]),
                                    ])
                                    ->extraAttributes([
                                        'style' => 'display: flex; justify-content: center; align-items: center; width: 100%;',
                                    ])
                                    ->columnSpan(2),
                                TextInput::make('email')
                                    ->label(__('ms_lang.email'))
                                    ->required()
                                    ->minLength(2)
                                    ->extraAttributes([
                                        'style' => 'width: 70%;',
                                    ]),









                            ]),

                        Tab::make('الأبناء')
                            ->schema([
                                Tabs::make('children_tabs')
                                    ->tabs([
                                        Tab::make('الأبناء')
                                            ->schema([
                                                Placeholder::make('children_cards')
                                                    ->content(function (?\Illuminate\Database\Eloquent\Model $record) {
                                                        if (! $record) {
                                                            return new HtmlString('<div style="text-align:center; color:#777;"><p>لا يوجد بيانات.</p></div>');
                                                        }

                                                        $children = method_exists($record, 'children') ? $record->children : collect();
                                                        if ($children->isEmpty()) {
                                                            $addUrl = ChildResource::getUrl('create');
                                                            return new HtmlString('<div style="text-align:center; color:#777;">'
                                                                .'<p>لا يوجد أبناء.</p>'
                                                                .'<a href="'.$addUrl.'" style="display:inline-block; margin-top:12px; padding:8px 16px; border:1px solid #16a34a; color:#16a34a; border-radius:8px; text-decoration:none;">إضافة ابن</a>'
                                                                .'</div>');
                                                        }

                                                        $cardsHtml = '<div style="display:flex; flex-wrap:wrap; gap:20px; justify-content:center;">';
                                                        foreach ($children as $child) {
                                                            $name = e($child->name ?? '');
                                                            $grade = e($child->grade_name ?? '');
                                                            $defaultImage = asset('uploads/avatar.png');
                                                            $imageUrl = $defaultImage;
                                                            if (! empty($child->img)) {
                                                                if (is_string($child->img)) {
                                                                    $imagePath = 'uploads/' . $child->img;
                                                                    $fullPath = public_path($imagePath);
                                                                    $imageUrl = file_exists($fullPath) && !empty($child->img)
                                                                        ? asset($imagePath)
                                                                        : $defaultImage;
                                                                } elseif (is_array($child->img)) {
                                                                    $first = array_values($child->img)[0] ?? null;
                                                                    if (is_string($first)) {
                                                                        $imagePath = 'uploads/' . $first;
                                                                        $fullPath = public_path($imagePath);
                                                                        $imageUrl = file_exists($fullPath) && !empty($first)
                                                                            ? asset($imagePath)
                                                                            : $defaultImage;
                                                                    }
                                                                }
                                                            }
                                                            $editUrl = ChildResource::getUrl('edit', ['record' => $child->id]);

                                                            $cardsHtml .= '
                                                                <div style="width:250px; border:1px solid #eee; border-radius:12px; overflow:hidden; text-align:center; box-shadow:0 0 10px rgba(0,0,0,0.1); background:#fff;">
                                                                    <img src="'.e($imageUrl).'" alt="child" style="width:100%; height:200px; object-fit:cover;">
                                                                    <div style="padding:15px;">
                                                                        <h4 style="margin:0;">'.$name.'</h4>
                                                                        '.($grade ? '<p style="color:#777; margin:5px 0;">'.$grade.'</p>' : '').'
                                                                        <div style="display:flex; justify-content:center; gap:10px; margin-top:10px;">
                                                                            <a href="'.$editUrl.'" style="border:1px solid #ff6600; color:#ff6600; padding:6px 14px; border-radius:8px; background:white; text-decoration:none;">تعديل</a>
                                                                            </div>
                                                                            
                                                                            </div>
                                            </div>';
                                        }
                                                        $addUrl = ChildResource::getUrl('create');
                                                        $cardsHtml .= '</div><div style="text-align:center; margin-top:16px;">'
                                                            .'<a href="'.$addUrl.'" style="display:inline-block; padding:10px 18px; border:1px solid #16a34a; color:#16a34a; border-radius:10px; text-decoration:none;">إضافة ابن</a>'
                                                            .'</div>';

                                                        return new HtmlString($cardsHtml);
                                                    }),
                                            ]),

                                        Tab::make('الأبناء المؤرشفون')
                                            ->schema([
                                                Placeholder::make('')
                                                    ->content(new HtmlString('
                                                        <div style="text-align:center; color:#777;">
                                                            <p>لا يوجد أبناء مؤرشفون حالياً.</p>
                                                        </div>
                                                    ')),
                                            ]),
                                    ])
                                    ->columnSpanFull(),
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

    public static function getPages(): array
    {
        return [
            'edit' => Pages\EditParentProfile::route('/{record}/edit'),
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
        if (!Auth::check()) {
            return '#';
        }

        return self::getUrl('edit', ['record' => Auth::id()]);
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
}
