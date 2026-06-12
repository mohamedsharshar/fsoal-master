<?php
namespace Modules\Community\Filament\Resources\ContentResource\Pages;

use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\ViewField;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\Page;
use Modules\Community\Filament\Resources\ContentResource;
use App\Models\Content;

class ReviewContent extends Page
{
    protected static string $resource = ContentResource::class;
    protected static string $view = 'community::filament.pages.review-content';

    public Content $record;
    public array $flaggedItems = [];
    public array $flaggedItemsDetails = [];
    public ?string $adminNotes = null;

    public function mount(Content $record): void
    {
        $this->record = $record;
        $this->adminNotes = $record->admin_notes;

        // Process AI reports and flagged items
        foreach ($record->aiReports as $report) {
            $items = json_decode($report->flagged_items, true) ?? [];
            foreach ($items as $itemKey => $item) {
                $this->flaggedItems[] = $itemKey;
                $this->flaggedItemsDetails[$itemKey] = [
                    'type' => $item['type'] ?? 'unknown',
                    'reason' => $item['reason'] ?? '',
                    'item' => $item['item'] ?? '',
                    'confidence' => $report->confidence ?? 0,
                    'report_reason' => $report->reason ?? '',
                    'report_details' => $report->details ?? '',
                ];
            }
        }
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('approve')
                ->label(__('ms_lang.approve_content'))
                ->color('success')
                ->icon('heroicon-o-check-circle')
                ->action('approveContent')
                ->requiresConfirmation()
                ->modalHeading(__('ms_lang.confirm_approval'))
                ->modalDescription(__('ms_lang.are_you_sure_approve'))
                ->modalSubmitActionLabel(__('ms_lang.confirm_approve')),

            Action::make('reject')
                ->label(__('ms_lang.reject_content'))
                ->color('danger')
                ->icon('heroicon-o-x-circle')
                ->action('rejectContent')
                ->requiresConfirmation()
                ->modalHeading(__('ms_lang.confirm_rejection'))
                ->modalDescription(__('ms_lang.are_you_sure_reject'))
                ->modalSubmitActionLabel(__('ms_lang.confirm_reject')),

            Action::make('back')
                ->label(__('ms_lang.back_to_list'))
                ->color('gray')
                ->icon('heroicon-o-arrow-left')
                ->url(ContentResource::getUrl('index')),
        ];
    }

    public function approveContent(): void
    {
        try {
            $result = $this->record->update([
                'status' => Content::STATUS_APPROVED,
                'admin_status' => 1, // Approved
                'admin_notes' => $this->adminNotes,
                'admin_id' => filament()->auth()->user()->id,
            ]);

            if ($result) {
                Notification::make()
                    ->title(__('ms_lang.content_approved_successfully'))
                    ->success()
                    ->send();

                $this->redirect(ContentResource::getUrl('index'));
            } else {
                Notification::make()
                    ->title('Update failed')
                    ->danger()
                    ->send();
            }
        } catch (\Exception $e) {
            Notification::make()
                ->title('Error: ' . $e->getMessage())
                ->danger()
                ->send();
        }
    }

    public function rejectContent(): void
    {
        try {
            $result = $this->record->update([
                'status' => Content::STATUS_REJECTED,
                'admin_status' => 2, // Rejected
                'admin_notes' => $this->adminNotes,
                'admin_id' => filament()->auth()->user()->id,
            ]);

            if ($result) {
                Notification::make()
                    ->title(__('ms_lang.content_rejected_successfully'))
                    ->danger()
                    ->send();

                $this->redirect(ContentResource::getUrl('index'));
            } else {
                Notification::make()
                    ->title('Update failed')
                    ->danger()
                    ->send();
            }
        } catch (\Exception $e) {
            Notification::make()
                ->title('Error: ' . $e->getMessage())
                ->danger()
                ->send();
        }
    }

    public function isItemFlagged(string $itemKey): bool
    {
        return in_array($itemKey, $this->flaggedItems);
    }

    public function getFlaggedItemDetails(string $itemKey): ?array
    {
        return $this->flaggedItemsDetails[$itemKey] ?? null;
    }

    public function getTitle(): string
    {
        return __("ms_lang.review_content");
    }
}
