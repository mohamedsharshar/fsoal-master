<?php

namespace Modules\Parent\Filament\Resources\ChildResource\Pages;

use App\Models\UserDetail;
use Modules\Parent\Filament\Resources\ChildResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;
use Illuminate\Support\Facades\Auth;

class ViewChild extends ViewRecord
{
    protected static string $resource = ChildResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }

    public function getSubNavigation(): array
    {
        if (filled($cluster = static::getCluster())) {
            return $this->generateNavigationItems($cluster::getClusteredComponents());
        }

        return [];
    }

    public function mount($record): void
    {
        $this->record = $this->resolveRecord($record);

        if($this->record->parent_id !== Auth::id() && Auth::user()->role_id > 2){
            abort(403);
        }

        $details = UserDetail::where('user_id', $this->record->id)->first()->toArray();
        $fillForm['details'] = [
            'student_id' => $details['student_id'],
            'prefered_name' => $details['prefered_name'],
        ];

        $this->form->fill(array_merge($this->record->toArray(), $fillForm));
    }
}
