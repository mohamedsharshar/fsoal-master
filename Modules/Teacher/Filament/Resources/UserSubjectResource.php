<?php

namespace Modules\Teacher\Filament\Resources;

use App\Models\CountryCity;
use App\Models\Subject;
use Illuminate\Support\HtmlString;
use Modules\Teacher\Filament\Clusters\Settings;
use Modules\Teacher\Filament\Resources\UserSubjectResource\Pages;
use Modules\Teacher\Filament\Resources\UserSubjectResource\RelationManagers;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\Fieldset;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;

class UserSubjectResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $cluster = Settings::class;

    protected static bool $shouldRegisterNavigation = false;

    public static function form(Form $form): Form
    {

        $subjects = Subject::all()->groupBy('type')->sortBy('type');

        $sections = [];

        foreach ($subjects as $type => $groupSubjects) {
            $sections[] = Section::make($type)
                            ->schema([
                                CheckboxList::make('subjects')
                                    ->label('')
                                    ->relationship('teacherSubjects', 'name')
                                    ->options(
                                        $groupSubjects->sortBy('name')->pluck('name', 'id')->toArray()
                                    )
                                ])
                                ->extraAttributes([
                                    'style' => 'background-color: #f2f2f2;'
                                ])
                                ->collapsed();
        }

        $langs = CountryCity::orderBy('name')->get();

        $langSection = [];

        foreach ($langs as $lang) {
            if (!empty($lang->lang)) {
                $langSection[] = Select::make($lang->lang)
                                        ->label(function(Get $get) use ($lang) {
                                            if($get($lang->lang)) {
                                                return new HtmlString('<span class="text-sm font-medium leading-6 text-gray-950 dark:text-white" style="color: black;">' . $lang->lang . '</span>');
                                            } else {
                                                return new HtmlString('<span class="text-sm font-medium leading-6 text-gray-950 dark:text-white" style="color: gray;">' . $lang->lang . '</span>');
                                            }
                                        })
                                        ->options([
                                            '' => __('ms_lang.dont_speak_language'),
                                            'beginner' => __('ms_lang.beginner'),
                                            'intermediate' => __('ms_lang.intermediate'),
                                            'advanced' => __('ms_lang.advanced'),
                                        ])
                                        ->live()
                                        ->inlineLabel();
            }
        }

        return $form
            ->schema([
                Section::make(__('ms_lang.subjects_i_teach'))
                    ->schema(
                        $sections
                    )
                    ->columnSpan(1),
                Section::make(__('ms_lang.languages_i_speak'))
                    ->columnSpan(1)
                    ->schema($langSection),
            ])
            ->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                //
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
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\EditUserSubject::route('/{record?}/edit'),
            // 'create' => Pages\CreateUserSubject::route('/create'),
            'edit' => Pages\EditUserSubject::route('/{record}/edit'),
        ];
    }

    // public static function getNavigationUrl(): string
    // {
    //     return self::getUrl('edit', ['record' => Auth::id()]);
    // }

    public static function getNavigationUrl(): string
        {
            if (Auth::check()) {
                return static::getUrl('edit', ['record' => Auth::id()]);
            }
    return url('/');

        }


}
