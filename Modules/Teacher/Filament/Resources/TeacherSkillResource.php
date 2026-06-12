<?php

namespace Modules\Teacher\Filament\Resources;

use App\Models\Skill;
use Modules\Teacher\Filament\Resources\TeacherSkillResource\Pages;
use Modules\Teacher\Filament\Resources\TeacherSkillResource\RelationManagers;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\Fieldset;
use Filament\Forms\Components\Section;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Modules\Teacher\Filament\Clusters\Settings;


use Filament\Forms\Components\Card;


class TeacherSkillResource extends Resource
{
    protected static ?string $model = User::class;
    // protected static ?string $cluster = Settings::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    public static function form(Form $form): Form
    {
        $parentSkills = Skill::whereNull('parent_id')
            ->orderBy(App::isLocale('ar') ? 'type' : 'type_en')
            ->get();
        $inputs = [];
        foreach ($parentSkills as $parent) {
            $children = Skill::where('parent_id', $parent->id)->get();

            if ($children->isEmpty()) {
                continue;
            }

            $checks = [];

            foreach ($children as $child) {
                $checks[] = Checkbox::make('skills.' . $child->id)
                    ->label(App::isLocale('ar') ? $child->name : $child->name_en)
                    ->inline(true);
            }


            $parentName = $parent->name;

            $inputs[] = Forms\Components\Group::make([
                Forms\Components\Placeholder::make('parent_' . $parent->id)
                    ->label($parentName)
                    ->content('')
                    ->extraAttributes([
                        'class' => 'mb-0 text-lg font-semibold text-gray-800',
                        'style' => 'font-weight: bold; margin-right: 10px;',
                    ]),

                Forms\Components\Fieldset::make()
                    ->schema($checks)
                    ->columns(3)
                    ->extraAttributes([
                        'class' => 'bg-white p-4 rounded-xl border border-gray-200 shadow-sm mt-0',
                    ]),
            ])->columnSpanFull();
        }

        return $form->schema($inputs);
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
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\EditTeacherSkill::route('/{record?}/edit'),
            // 'create' => Pages\CreateTeacherSkill::route('/create'),
            'edit' => Pages\EditTeacherSkill::route('/{record}/edit'),
        ];
    }

    // public static function getNavigationUrl(): string
    // {
    //     return static::getUrl('edit', ['record' => Auth::id()]);
    // }
    public static function getNavigationUrl(): string
        {
            if (Auth::check()) {
                return static::getUrl('edit', ['record' => Auth::id()]);
            }
    return url('/');

        }


    public static function getNavigationLabel(): string
    {
        return __('ms_lang.skills');
    }

    public static function getModelLabel(): string
    {
        return __('ms_lang.skills');
    }

    public static function getPluralModelLabel(): string
    {
        return __('ms_lang.skills');
    }

    public static function getNavigationGroup(): string
    {
        return __('ms_lang.profile');
    }
}
