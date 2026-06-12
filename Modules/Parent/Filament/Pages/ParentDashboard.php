<?php

namespace Modules\Parent\Filament\Pages;

use App\Models\User;
use Filament\Pages\Page;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Support\Facades\Auth;
use Modules\Parent\Filament\Resources\ChildResource;
use Modules\Parent\Filament\Widgets\ChildSubjectsFocusedOn;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Table;

class ParentDashboard extends Page
{

    // use InteractsWithTable;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static string $view = 'modules.parent.filament.pages.parent-dashboard';

    // Title in navigation
    // protected static ?string $navigationLabel = 'Parent Dashboard';

    public static function getNavigationLabel(): string
    {
        return __('ms_lang.parent_dashboard');
    }

    // Position in sidebar
    protected static ?int $navigationSort = 1;

    // Props
    public ?array $activeChild = [];
    public array $children = [];
    public array $stats = [];

    public function mount(): void
    {
        $this->children = User::query()
            ->where('parent_id', Auth::id())
            ->whereNot('status', 'suspended')
            ->get()
            ->toArray();
        // dd($this->children);
        // $indexUrl = ChildResource::getUrl('index');
        // $createUrl = ChildResource::getUrl('create');
        // $viewUrl = ChildResource::getUrl('view', ['record' => 1]);
        // $editUrl = ChildResource::getUrl('edit', ['record' => 1]);
        // dd($createUrl, $indexUrl, $viewUrl, $editUrl);
        if (! empty($this->children)) {
            $this->activeChild = $this->children[0];
        }
    }

    public function updatedActiveChild($childId): void
    {
        $this->loadStats();
    }

    protected function loadStats(): void
    {
        if (! $this->activeChild) {
            $this->stats = [
                'monthHours' => 0,
                'sessionsCompleted' => 0,
            ];
            return;
        }

        $this->stats = [
            'monthHours' => rand(5, 40),
            'sessionsCompleted' => rand(1, 10),
        ];
    }

    public function new_child(): void
    {
        $this->redirect('/parent/settings/children/create');
    }

    public function archive_child(): void
    {
        if ($this->activeChild) {
            User::where('id', $this->activeChild)
                ->where('parent_id', Auth::id())
                ->update(['archived' => true]);

            $this->children = User::where('parent_id', Auth::id())
                ->whereNull('archived')
                ->get()
                ->toArray();

            $this->activeChild = $this->children[0] ?? null;
        }
    }

    // protected function getFooterWidgets(): array
    // {
    //     return [
    //         ChildSubjectsFocusedOn::class,
    //     ];
    // }

    public function manage_schedules(): void
    {
        $this->redirect('/schedules');
    }

    public function contact_support(): void
    {
        $this->redirect('/support');
    }

}
