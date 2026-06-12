<?php

namespace Modules\Userprofile\Filament\Resources;

use Modules\Userprofile\Filament\Resources\ParentResource\Pages;
use Modules\Userprofile\Filament\Resources\ParentResource\RelationManagers;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\App;


use Filament\Tables\Enums\FiltersLayout as FiltersLayoutEnum;


use Filament\Forms\Components\{DatePicker, DateTimePicker, TextInput, Hidden, Select, Section,
   Textarea, FileUpload, Grid, Group, Repeater, Toggle};
use Filament\Forms\Get;
use Filament\Tables\Filters\Filter;
use Illuminate\Validation\Rule;
class ParentResource extends Resource
{
    protected static ?string $model = User::class;


   protected static ?string $navigationIcon = 'heroicon-o-user-group';
    protected static ?int $navigationSort = 4;

     public static function getNavigationGroup(): ?string
    {
        return __('ms_lang.user_management');
    }

    public static function getLabel(): string
    {
        return __('ms_lang.parent');
    }
     public static function getPluralLabel(): string
    {
        return __('ms_lang.parents');
    }

    public static function getNavigationLabel(): string
    {
        return __('ms_lang.parents_list');
    }

        public static function getNavigationBadge(): ?string
    {
        $count = User::where('role_id', 5)
        ->where('deleted_at', null)
          ->where(function ($query) {
            $query->where('status', '!=', 'suspended')
                  ->where('status', '!=', 'banned');
                  
        })
        // ->where('status', 'active')
        ->count();
        return $count > 0 ? (string) $count : 0; // null hides the badge
    }

    public static function getNavigationBadgeColor(): string | null
    {
        $count = User::where('role_id', 5)
        ->where('deleted_at', null)
          ->where(function ($query) {
            $query->where('status', '!=', 'suspended')
                  ->where('status', '!=', 'banned');
                  
        })
        // ->where('status', 'active')
        ->count();
        return $count > 0 ? 'success' : 'gray'; // or return null to use default
    }

    public static function getEloquentQuery(): Builder
    {
    return parent::getEloquentQuery()
        ->with('details','documents')
        ->where('deleted_at', null)
        ->where('role_id', 5)
        ->where(function ($query) {
            $query->where('status', '!=', 'suspended')
                  ->where('status', '!=', 'banned');
                  
        });
        //->where('status', 'active');
    }









public static function form(Form $form): Form
{
    return $form->schema([
        Hidden::make('role_id')->default(5),

        Section::make(__('ms_lang.basic_info'))
            ->columns(2)
            ->schema([
                TextInput::make('name')
                    ->label(__('ms_lang.name_ar'))
                    ->required()
                    ->validationMessages([
                        'required' => __('validation.name.required'),
                    ]),

                TextInput::make('name_en')
                    ->label(__('ms_lang.name_en'))
                    //->required()
                    ->validationMessages([
                        'required' => __('validation.name_en.required'),
                    ]),

                TextInput::make('email')
                    ->label(__('ms_lang.email'))
                    ->rules(fn ($record) => [
                        'required',
                        'email',
                        Rule::unique('users', 'email')->ignore($record?->id ?? null),
                    ])
                    ->validationMessages([
                        'required' => __('validation.email.required'),
                        'email' => __('validation.email.email'),
                        'unique' => __('validation.email.unique'),
                    ]),

                TextInput::make('password')
                    ->label(__('ms_lang.password'))
                    ->password()
                    ->required(fn ($livewire) => $livewire instanceof \Filament\Resources\Pages\CreateRecord)
                    ->dehydrateStateUsing(fn ($state) => filled($state) ? bcrypt($state) : null)
                    ->dehydrated(fn ($state) => filled($state))
                    ->validationMessages([
                        'required' => __('validation.password.required'),
                        'min' => __('validation.password.min'),
                    ]),

                Select::make('gender')
                    ->label(__('ms_lang.gender'))
                    ->required()
                    ->options([
                        'male' => __('ms_lang.male'),
                        'female' => __('ms_lang.female'),
                    ])
                    ->validationMessages([
                        'required' => __('validation.gender.required'),
                    ]),

                Select::make('status')
                    ->label(__('ms_lang.status'))
                    ->required()
                    ->default('active')
                    ->options([
                        'pending' => __('ms_lang.pending'),
                        'active' => __('ms_lang.active'),
                        'suspended' => __('ms_lang.suspended'),
                        'banned' => __('ms_lang.banned'),
                    ])
                    ->validationMessages([
                        'required' => __('validation.status.required'),
                    ]),

                Toggle::make('is_trusted')
                    ->label(__('ms_lang.is_trusted'))
                    ->default(false)
                    ->dehydrateStateUsing(fn ($state) => $state ? 'Y' : 'N')
                    ->formatStateUsing(fn ($state) => $state === 'Y'),

                Toggle::make('is_active')
                    ->label(__('ms_lang.is_active'))
                    ->default(true)
                    ->dehydrateStateUsing(fn ($state) => $state ? 'Y' : 'N')
                    ->formatStateUsing(fn ($state) => $state === 'Y'),

              FileUpload::make('img')
                    ->label(__('ms_lang.profile_image'))
                    ->image()
                    ->disk('public')
                    ->directory('')
                    ->avatar(),
            
            ]),

/*********************************contact **************************************** */
        Section::make(__('ms_lang.contact_info'))
            ->columns(2)
            ->schema([
                TextInput::make('phone')
                    ->label(__('ms_lang.phone'))
                    ->rules(fn (Get $get, $record) => array_merge(
                        $get('country') === 'EG'
                            ? ['required', 'regex:/^01[0-9]{9}$/']
                            : ['required', 'min:10'],
                        [Rule::unique('users', 'phone')->ignore($record?->id ?? null)]
                    ))
                    ->tel()
                    ->validationMessages([
                        'required' => __('validation.phone.required'),
                        'regex' => __('validation.phone.regex'),
                        'min' => __('validation.phone.min'),
                        'unique' => __('validation.phone.unique'),
                    ]),

                DateTimePicker::make('email_verified_at')
                    ->label(__('ms_lang.email_verified_at')),

                DateTimePicker::make('phone_verified_at')
                    ->label(__('ms_lang.phone_verified_at')), // fixed typo

              
                    ]),
            
/*************************details************************************************ */
            
      Section::make(__('ms_lang.details'))
            ->schema([
                Group::make()
                    ->relationship('details')
                    ->columns(2)
                    ->schema([
                  
                        Textarea::make('bio')->label(__('ms_lang.bio')),
                        Textarea::make('notes')->label(__('ms_lang.notes')),

                        TextInput::make('id_number')
                            ->label(__('ms_lang.national_id_number'))
                            ->required()
                            ->validationMessages([
                                'required' => __('validation.details.id_number.required'),
                            ]),

                      Toggle::make('is_open_notifications')
                            ->label(__('ms_lang.open_notifications'))
                            ->default(true)
                            ->dehydrateStateUsing(fn ($state) => $state ? 1 : 0) // Save 1/0
                            ->formatStateUsing(fn ($state) => (int) $state === 1) // Load 1 as true
                    ]),
            ]),



/******************************************************************** */

Repeater::make('documents')
    ->label(__('ms_lang.documents'))
    ->relationship()
    ->schema([

      Grid::make(3)->schema([

    Select::make('type')
        ->label(__('ms_lang.type_document'))
        ->options([
            'public' => __('ms_lang.public'),
            'private' => __('ms_lang.private'),
        ])
        ->required()
        ->default('public')
        ->reactive()
        ->columnSpan(1),

    Select::make('curriculum_id')
        ->label(__('ms_lang.curriculum'))
        ->options(fn () => \App\Models\Curriculum::pluck('name', 'id'))
        ->visible(fn (Get $get) => $get('type') === 'private') // ✅ use 'type' here
        ->required(fn (Get $get) => $get('type') === 'private')
        ->reactive()
        ->columnSpan(1),

    Select::make('subject_id')
        ->label(__('ms_lang.subject'))
        ->options(function (Get $get) {
            $curriculumId = $get('curriculum_id');
            if (!$curriculumId) return [];
            return \App\Models\Subject::where('curriculum_id', $curriculumId)->pluck('name', 'id');
        })
        ->visible(fn (Get $get) => $get('type') === 'private' && $get('curriculum_id')) // ✅ correct key
        ->required(fn (Get $get) => $get('type') === 'private' && $get('curriculum_id'))
        ->columnSpan(1),
]),


           Hidden::make('role_id')
          ->default(fn ($livewire) => $livewire->getRecord()?->role_id ?? 5),
                
/******************************************************************************* */


        TextInput::make('name.ar')
            ->label(__('ms_lang.name_ar'))
            ->required()
            ->columnSpan(1),
      
        TextInput::make('name.en')
            ->label(__('ms_lang.name_en'))
            ->required()
            ->columnSpan(1), // نصف العرض

        Textarea::make('description.ar')
            ->label(__('ms_lang.description_ar'))
            ->columnSpan(1),


        Textarea::make('description.en')
            ->label(__('ms_lang.description_en'))
            ->columnSpan(1), // يأخذ عرض كامل


        FileUpload::make('file')
            ->label(__('ms_lang.documents_file'))
            ->acceptedFileTypes(['image/*', 'application/pdf'])
            //->image()
            ->disk('public')
            ->directory('')
            ->required()
            ->columnSpanFull(),
    ])
    ->columns(2) 
    ->minItems(1)
    ->columnSpanFull(), 





  

        Section::make(__('ms_lang.location_info'))
            ->schema([
                Group::make()
                    ->relationship('details')
                    ->columns(2)
                    ->schema([
                        Textarea::make('address')
                            ->label(__('ms_lang.address'))
                            ->columnSpanFull(),

                        TextInput::make('latitude')
                            ->label(__('ms_lang.latitude'))
                            //->required()
                            ->validationMessages([
                                'required' => __('validation.details.latitude.required'),
                            ]),

                        TextInput::make('longitude')
                            ->label(__('ms_lang.longitude'))
                            //->required()
                            ->validationMessages([
                                'required' => __('validation.details.longitude.required'),
                            ]),
                    ]),
            ]),

        Section::make(__('ms_lang.bank_info'))
            ->schema([
                Group::make()
                    ->relationship('details')
                    ->columns(2)
                    ->schema([
                        TextInput::make('iban')
                            ->label(__('ms_lang.iban'))
                            //->required()
                            ->validationMessages([
                                'required' => __('validation.details.iban.required'),
                            ]),

                        TextInput::make('bank_name')
                            ->label(__('ms_lang.bank_name'))
                            //->required()
                            ->validationMessages([
                                'required' => __('validation.details.bank_name.required'),
                            ]),
                    ]),
            ])
    ]);
}











    public static function table(Table $table): Table
    {
       return $table
            ->columns([
              
            Tables\Columns\TextColumn::make('serial')
                ->label('#')
                ->state(function ($record, $livewire, $rowLoop) {
                    return $rowLoop->iteration;
                }),
                
                Tables\Columns\TextColumn::make('name')
                    ->label(__('ms_lang.name'))
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('email')
                    ->label(__('ms_lang.email'))
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label(__('ms_lang.registered_at'))
                    ->date()
                    ->sortable(),

                Tables\Columns\TextColumn::make('status')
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


            //////////////////////////////////////////////////

      ->filters([        
            Filter::make('search')
                ->form([
                    \Filament\Forms\Components\TextInput::make('search')
                        ->label(__('ms_lang.name').'/'.__('ms_lang.email')),
                ])
                ->query(function (Builder $query, array $data) {
                    if ($search = $data['search'] ?? null) {
                        $query->where(function($q) use ($search) {
                          
                                  $q->where('name', 'like', "%$search%")
                                     ->orWhere('email', 'like', "%$search%");
                        });
                    }
                })
                ->columnSpan(3), // Take up more space
                Filter::make('created_at')
                ->form([
                    \Filament\Forms\Components\Grid::make(2) // This creates a 2-column grid
                        ->schema([
                            \Filament\Forms\Components\DatePicker::make('from')->label(__('ms_lang.from')),
                            \Filament\Forms\Components\DatePicker::make('to')->label(__('ms_lang.to')),
                        ]),
                ])
                ->query(function (Builder $query, array $data) {
                    if ($data['from'] ?? null) {
                        $query->whereDate('created_at', '>=', $data['from']);
                    }
                    if ($data['to'] ?? null) {
                        $query->whereDate('created_at', '<=', $data['to']);
                    }
                })
                ->columnSpan(3), // Take up more space
          
        ], layout: FiltersLayoutEnum::AboveContent)
        ->filtersFormColumns(6) // Adjust the number of columns in the filter form
        ->filtersFormWidth('full') // Make the filter form take full width




            ////////////////////////////////////////////


            // ->filters([
            //             Filter::make('registered_between')
            //     ->form([
            //         DatePicker::make('from')
            //             ->label(__('ms_lang.from_date')),
            //         DatePicker::make('to')
            //             ->label(__('ms_lang.to_date')),
            //     ])
            //     ->query(function ($query, array $data) {
            //         return $query
            //             ->when($data['from'], fn ($query, $date) => 
            //                 $query->whereDate('created_at', '>=', $date)
            //             )
            //             ->when($data['to'], fn ($query, $date) => 
            //                 $query->whereDate('created_at', '<=', $date)
            //             );
            //     }),
            // ])
              ->actions([

                          Tables\Actions\ActionGroup::make([

              Tables\Actions\Action::make('view')
                ->label(__('ms_lang.view'))
                ->icon('heroicon-o-eye')
                ->url(fn (User $record) => static::getUrl('view', ['record' => $record]))
                ->openUrlInNewTab(false),

                Tables\Actions\Action::make('change_status')
                    ->label(__('ms_lang.change_status'))
                    ->icon('heroicon-o-adjustments-horizontal')
                     ->form([
                        Forms\Components\Select::make('status')
                            ->label(__('ms_lang.select_status'))
                            ->options([
                                'pending' => __('ms_lang.status_pending'),
                                'active' => __('ms_lang.status_active'),
                                'suspended' => __('ms_lang.status_suspended'),
                                'banned' => __('ms_lang.status_banned'),
                            ])
                            ->required(),
                    ])

                    ->action(function (User $record, array $data) {
                        $record->update(['status' => $data['status']]);
                    })
                    ->requiresConfirmation()
                    ->modalHeading(__('ms_lang.change_status'))
                    ->color('primary'),



                    Tables\Actions\EditAction::make(),
                    Tables\Actions\DeleteAction::make(),

                        ])
             ->label('More actions')
              ->icon('heroicon-m-ellipsis-vertical')
              ->size(\Filament\Support\Enums\ActionSize::Small)
              ->color('primary')
              ->button(),
                    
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
            'index' => Pages\ListParents::route('/'),
            'create' => Pages\CreateParent::route('/create'),
            'edit' => Pages\EditParent::route('/{record}/edit'),
            'view' => Pages\ViewParent::route('/{record}'),
        ];
    }
}
