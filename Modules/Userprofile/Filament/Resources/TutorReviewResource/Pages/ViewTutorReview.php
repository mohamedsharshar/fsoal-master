<?php



namespace Modules\Userprofile\Filament\Resources\TutorReviewResource\Pages;

use Modules\Userprofile\Filament\Resources\TutorReviewResource;
use Filament\Resources\Pages\ViewRecord;
use Filament\Infolists\Infolist;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\TextareaEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\ViewEntry;
use Filament\Actions\Action;
use Filament\Tables\Columns\ImageColumn;
use Filament\Forms\Components\View;
use Filament\Infolists\Components\Custom;
use Filament\Infolists\Components\Description;
use Filament\Infolists\Components\Actions;
use Filament\Forms\Components\Select;
use App\Models\Curriculum;
use App\Models\Subject;
use App\Models\UserCurriculumSubject;
use App\Models\UserDocument;
use Filament\Infolists\Components\Actions\Action as InfolistAction;
use Filament\Infolists\Components\Section as InfolistSection;
use Filament\Infolists\Components\Actions as InfolistActions;

use Filament\Infolists\Components\Group; // ✅ correct
use Filament\Infolists\Components\BooleanEntry;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Forms\Components\Textarea;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\HtmlString;


use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Str;
use App\Models\Verification;
use Modules\Auth\Emails\StatusChangedMail;

class ViewTutorReview extends ViewRecord
{
    protected static string $resource = TutorReviewResource::class;

    /**
     * Actions shown in the top of the view page
     */
    public function getHeaderActions(): array
    {
        return [

            Action::make('back')
                ->label(__('ms_lang.back_to_list'))
                ->icon('heroicon-o-arrow-left')
                ->url(fn() => static::getResource()::getUrl('index'))
                ->color('gray'),
        ];
    }

    /**
     * Define fields displayed on the view page using Infolist
     */



    public function infolist(Infolist $infolist): Infolist
    {

        return $infolist
            ->schema([




                InfolistSection::make(__('ms_lang.status'))
                    ->schema([
                        // Display current status as badge
                        TextEntry::make('status')
                            ->label(__('ms_lang.status'))
                            ->badge()
                            ->formatStateUsing(fn($state) => __('ms_lang.' . $state))
                            ->color(fn($state) => match ($state) {
                                'pending' => 'gray',
                                'active' => 'success',
                                'suspended' => 'warning',
                                'banned' => 'danger',
                                'needs_review' => 'primary',
                                default => 'secondary',
                            }),

                        // The 3 action buttons
                        InfolistActions::make([
                            InfolistAction::make('activate')
                                ->label('مفعل')
                                ->color('success')
                                ->requiresConfirmation()
                                ->action(fn($record) => $record->update(['status' => 'active'])),

                            InfolistAction::make('suspend')
                                ->label('معلق')
                                ->color('warning')
                                ->requiresConfirmation()
                                ->action(fn($record) => $record->update(['status' => 'suspended'])),

                            InfolistAction::make('needs_review')
                                ->label('يحتاج للمراجعة')
                                ->color('primary')
                                ->requiresConfirmation()
                                ->modalHeading('سبب المراجعة')
                                ->form([
                                    Textarea::make('feedback')
                                        ->label('سبب المراجعة')
                                        ->default(fn($record) => $record->feedback)
                                        ->required()
                                        ->rows(5),
                                ])
                                ->action(function ($record, array $data) {

                                    $oldStatus = $record->status;
                                    $record->update([
                                        'status' => 'needs_review',
                                        'register_steps' => 3,
                                        'feedback' => $data['feedback'],
                                    ]);


                                    /*************************************** */

                                    $this->sendStatusEmail($record, 'needs_review', $oldStatus, $data['feedback']);


                                    /************************************ */
                                }),
                        ]),
                    ])
                    ->collapsible()
                    ->icon('heroicon-o-adjustments-horizontal'),







                // Account Information Section
                Section::make(__('ms_lang.account_info'))
                    ->icon('heroicon-o-user-circle') // Icon for visual appeal
                    ->collapsible() // Collapsible for better UX
                    ->columns(['sm' => 1, 'lg' => 2]) // Responsive columns
                    ->schema([
                        TextEntry::make('name')
                            ->label(__('ms_lang.name'))
                            ->icon('heroicon-o-user')
                            ->weight('bold')
                            ->size('lg')
                            ->default('N/A') // Fallback for null values
                            ->hidden(fn($record) => empty($record->name)),

                        TextEntry::make('email')
                            ->label(__('ms_lang.email'))
                            ->icon('heroicon-o-envelope')
                            ->url(fn($record) => 'mailto:' . $record->email)
                            ->color('primary')
                            ->default('N/A')
                            ->hidden(fn($record) => empty($record->email)),





                        // TextEntry::make('phone')
                        //     ->label(__('ms_lang.phone'))
                        //     ->icon('heroicon-o-phone')
                        //     ->url(fn ($record) => 'tel:' . $record->phone)
                        //     ->color('primary')
                        //     ->default('N/A')
                        //     ->hidden(fn ($record) => empty($record->phone)),





                        // TextEntry::make('about')
                        //     ->label(__('ms_lang.about'))
                        //     ->color('gray')
                        //     ->default('N/A')
                        //     ->hidden(fn ($record) => empty($record->about)),

                        // TextEntry::make('bio')
                        //     ->label(__('ms_lang.bio'))
                        //     ->markdown()
                        //     ->prose() // Enhanced typography for markdown
                        //     ->columnSpanFull()
                        //     ->default('N/A')
                        //     ->hidden(fn ($record) => empty($record->bio)),





                        TextEntry::make('gender')
                            ->label(__('ms_lang.gender'))
                            ->formatStateUsing(fn($state) => match ($state) {
                                'male' => __('ms_lang.male'),
                                'female' => __('ms_lang.female'),
                                default => '—',
                            }),


                        TextEntry::make('status')
                            ->label(__('ms_lang.status'))
                            ->formatStateUsing(fn($state) => match ($state) {
                                'pending' => __('ms_lang.pending'),
                                'active' => __('ms_lang.active'),
                                'suspended' => __('ms_lang.suspended'),
                                'banned' => __('ms_lang.banned'),
                                default => '—',
                            }),


                        TextEntry::make('is_trusted')
                            ->label(__('ms_lang.is_trusted'))
                            ->formatStateUsing(fn($state) => match ($state) {
                                'Y' => __('ms_lang.yes'),
                                'N' => __('ms_lang.no'),
                                default => '—',
                            }),


                        TextEntry::make('is_active')
                            ->label(__('ms_lang.is_active'))
                            ->formatStateUsing(fn($state) => match ($state) {
                                'Y' => __('ms_lang.yes'),
                                'N' => __('ms_lang.no'),
                                default => '—',
                            }),


                        TextEntry::make('about')
                            ->label(__('ms_lang.about'))
                            ->color('gray')
                            ->default('N/A')
                            ->hidden(fn($record) => empty($record->about)),



                        // TextEntry::make('headline')
                        //   ->label(__('ms_lang.headline'))
                        //   ->markdown()
                        //   ->prose() // Enhanced typography for markdown
                        //   ->columnSpanFull()
                        //   ->default('N/A')
                        //   ->hidden(fn ($record) => empty($record->headline)),






                        ImageEntry::make('img')
                            ->label(__('ms_lang.image'))
                            ->disk('public') // إن كنت تخزنها في public disk
                            ->height(100)
                            ->circular()
                            ->hidden(fn($record) => empty($record->img)),




                    ])
                    ->extraAttributes(['class' => 'bg-white shadow-sm rounded-lg p-6']),

                /********************************contact info************************************** */
                Section::make(__('ms_lang.contact_info'))
                    ->icon('heroicon-o-phone') // Icon for visual appeal
                    ->collapsible() // Collapsible for better UX
                    ->collapsed(true)
                    ->columns(['sm' => 1, 'lg' => 2]) // Responsive columns
                    ->schema([


                        TextEntry::make('phone')
                            ->label(__('ms_lang.phone'))
                            ->icon('heroicon-o-phone')
                            ->url(fn($record) => 'tel:' . $record->phone)
                            ->color('primary')
                            ->default('N/A')
                            ->hidden(fn($record) => empty($record->phone)),

                        TextEntry::make('phone_verified_at')
                            ->label(__('ms_lang.phone_verified_at'))
                            ->icon('heroicon-o-phone')
                            ->color('primary')
                            ->default('N/A')
                            ->hidden(fn($record) => empty($record->email)),

                        TextEntry::make('email_verified_at')
                            ->label(__('ms_lang.email_verified_at'))
                            ->icon('heroicon-o-envelope')
                            ->color('primary')
                            ->default('N/A')
                            ->hidden(fn($record) => empty($record->email)),




                    ])
                    ->extraAttributes(['class' => 'bg-white shadow-sm rounded-lg p-6']),
                /************************************************************************ */



                /************************************************************************ */

                Section::make(__('ms_lang.details'))
                    ->collapsible()
                    ->collapsed(true)
                    ->icon('heroicon-o-user-circle')
                    ->extraAttributes(['class' => 'bg-white shadow-sm rounded-lg p-6'])
                    ->schema([
                        Group::make() // ✅ use the correct Infolist Group
                            ->relationship('details')
                            ->columns(2)
                            ->schema([

                                TextEntry::make('headline')
                                    ->label(__('ms_lang.headline')),
                                // ->markdown()
                                // ->prose() // Enhanced typography for markdown
                                // ->columnSpanFull()
                                // ->default('N/A')
                                // ->hidden(fn ($record) => empty($record->headline)),
                                TextEntry::make('bio')
                                    ->label(__('ms_lang.bio')),

                                TextEntry::make('notes')
                                    ->label(__('ms_lang.notes')),

                                TextEntry::make('id_number')
                                    ->label(__('ms_lang.national_id_number')),


                            ]),
                    ]),



                /********************************************************* */
                // 🌍 Location Info Section
                Section::make(__('ms_lang.location_info'))
                    ->collapsible()
                    ->collapsed(true)
                    ->icon('heroicon-o-map-pin')
                    ->extraAttributes(['class' => 'bg-white shadow-sm rounded-lg p-6'])
                    ->schema([
                        Group::make()
                            ->relationship('details')
                            ->columns(2)
                            ->schema([
                                TextEntry::make('address')
                                    ->label(__('ms_lang.address'))
                                    ->columnSpanFull(),

                                TextEntry::make('latitude')
                                    ->label(__('ms_lang.latitude')),

                                TextEntry::make('longitude')
                                    ->label(__('ms_lang.longitude')),
                            ]),
                    ]),

                // 🏦 Bank Info Section
                Section::make(__('ms_lang.bank_info'))
                    ->collapsible()
                    ->collapsed(true)
                    ->icon('heroicon-o-banknotes')
                    ->extraAttributes(['class' => 'bg-white shadow-sm rounded-lg p-6'])
                    ->schema([
                        
                        RepeatableEntry::make('bank_accounts')
                            ->label('')
                            ->schema([
                                TextEntry::make('name')
                                    ->label(__('ms_lang.bank_name')),

                                TextEntry::make('iban')
                                    ->label(__('ms_lang.iban')),

                                TextEntry::make('account_number')
                                    ->label(__('ms_lang.account_number')),

                                TextEntry::make('swift')
                                    ->label(__('ms_lang.swift_code')),

                            ])
                            ->columns(2),
                    ]),


                /****************************************************************** */

                Section::make(__('ms_lang.documents'))
                    ->icon('heroicon-o-clipboard-document-list')
                    ->collapsible()
                    ->collapsed(true)
                    ->extraAttributes(['class' => 'bg-white shadow-sm rounded-lg p-6'])
                    ->schema([
                        Group::make()
                            ->label(null)
                            ->relationship('documents')
                            ->columnSpanFull() // Add this to make the group take full width
                            ->schema([
                                TextEntry::make('file')
                                    ->label(__('ms_lang.documents_file'))
                                    ->formatStateUsing(function ($state, $record) {
                                        if (!$state) return '—';

                                        $locale = app()->getLocale();
                                        $output = '';

                                        $user_documents = UserDocument::where('user_id', $record->id)->get();


                                        $images = [];
                                        $documents = [];
                                        $others = [];

                                        foreach ($user_documents as $row) {
                                            $file = $row->file ?? '';
                                            $extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                                            $url = asset('uploads/' . $file);

                                            $type = $row->type === 'public' ? __('ms_lang.public') : __('ms_lang.private');
                                            // $documentName = $row->name;
                                            // $descriptionData = $row->description;
                                            $documentName = is_array($row->name) ? ($row->name[app()->getLocale()] ?? '') : ($row->name ?? '');
                                            $descriptionData = is_array($row->description) ? ($row->description[app()->getLocale()] ?? '') : ($row->description ?? '');

                                            $curriculumName = optional(Curriculum::find($row->curriculum_id))->name;
                                            $subjectName = optional(Subject::find($row->subject_id))->name;

                                            $metaInfo = "
                                <div class='mt-2 text-xs text-gray-700 leading-snug space-y-1'>
                                    <div><strong>" . __('ms_lang.type_document') . ":</strong> {$type}</div>
                                    <div><strong>" . __('ms_lang.name') . ":</strong> {$documentName}</div>
                                    <div><strong>" . __('ms_lang.description') . ":</strong> {$descriptionData}</div>
                                    <div><strong>" . __('ms_lang.curriculum') . ":</strong> {$curriculumName}</div>
                                    <div><strong>" . __('ms_lang.subject') . ":</strong> {$subjectName}</div>
                                </div>";

                                            $fileInfo = [
                                                'url' => $url,
                                                'name' => basename($file),
                                                'meta' => $metaInfo,
                                                'ext' => $extension,
                                            ];

                                            if (in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                                                $images[] = $fileInfo;
                                            } elseif (in_array($extension, ['pdf', 'doc', 'docx'])) {
                                                $documents[] = $fileInfo;
                                            } else {
                                                $others[] = $fileInfo;
                                            }
                                        }

                                        // Wrap everything in a container that breaks out of parent constraints
                                        $output = "<div class='w-full max-w-none -mx-6 px-6'>";

                                        // Documents
                                        if ($documents) {
                                            $output .= "<div class='w-full mb-6 space-y-3'>";
                                            $output .= "<h3 class='text-lg font-medium text-gray-900 mb-3'>" . __('ms_lang.pdfs') . "</h3>";
                                            $output .= "<div class='w-full grid grid-cols-1 md:grid-cols-2 gap-4'>";
                                            foreach ($documents as $doc) {
                                                $icon = $doc['ext'] === 'pdf' ? '📄' : '📋';
                                                $output .= "
                                    <div class='w-full flex flex-col gap-2 p-4 bg-gray-100 rounded-lg shadow-sm'>
                                        <div class='flex items-center justify-between flex-wrap gap-2'>
                                            <div class='flex items-center gap-2 text-gray-700 min-w-0 flex-1'>
                                                <span class='text-xl flex-shrink-0'>{$icon}</span>
                                                <span class='truncate'>{$doc['name']}</span>
                                            </div>
                                            <div class='flex gap-2 flex-shrink-0'>
                                                <a href='{$doc['url']}' target='_blank' class='text-blue-600 hover:underline text-sm whitespace-nowrap'>👁️ View</a>
                                                <a href='{$doc['url']}' download class='text-green-600 hover:underline text-sm whitespace-nowrap'>⬇️ Download</a>
                                            </div>
                                        </div>
                                        {$doc['meta']}
                                    </div>";
                                            }
                                            $output .= "</div></div>";
                                        }

                                        // Images
                                        if ($images) {
                                            $imageCount = count($images);
                                            $gridCols = $imageCount === 1 ? 'grid-cols-1' : 'grid-cols-1 md:grid-cols-2';

                                            $output .= "<div class='w-full mb-6'>";
                                            $output .= "<h3 class='text-lg font-medium text-gray-900 mb-3'>" . __('ms_lang.images') . "</h3>";
                                            $output .= "<div class='w-full grid {$gridCols} gap-4'>";
                                            foreach ($images as $img) {
                                                $output .= "
                                    <div class='w-full rounded-lg overflow-hidden shadow bg-white' style='display: flex; flex-direction: column;'>
                                        <div class='w-full overflow-hidden' style='height: 250px; flex-shrink: 0;'>
                                            <img src='{$img['url']}' alt='{$img['name']}'
                                             class='w-full hover:scale-105 transition-transform duration-200' style='height: 250px; object-fit: cover;' />
                                        </div>
                                        <div class='flex justify-between items-center p-2 text-sm border-t' style='flex-shrink: 0;'>
                                            <a href='{$img['url']}' target='_blank' class='text-blue-600 hover:underline'>🔍 View</a>
                                            <a href='{$img['url']}' download class='text-green-600 hover:underline'>💾 Save</a>
                                        </div>
                                        <div class='px-2 pb-2 text-xs text-gray-600'>
                                            {$img['meta']}
                                        </div>
                                    </div>";
                                            }
                                            $output .= "</div></div>";
                                        }

                                        // Others
                                        if ($others) {
                                            $output .= "<div class='w-full mb-6'>";
                                            $output .= "<h3 class='text-lg font-medium text-gray-900 mb-3'>Other Files</h3>";
                                            $output .= "<div class='space-y-2'>";
                                            foreach ($others as $file) {
                                                $output .= "
                                    <div class='bg-gray-50 p-3 rounded-lg hover:bg-gray-100 transition-colors'>
                                        <div class='flex items-center justify-between flex-wrap gap-2'>
                                            <div class='flex items-center gap-2 min-w-0 flex-1'>
                                                <span class='text-lg flex-shrink-0'>📎</span>
                                                <span class='text-gray-700 truncate'>{$file['name']}</span>
                                            </div>
                                            <a href='{$file['url']}' download class='text-blue-600 hover:underline text-sm flex-shrink-0'>⬇️ Download</a>
                                        </div>
                                        {$file['meta']}
                                    </div>";
                                            }
                                            $output .= "</div></div>";
                                        }

                                        // Close the container
                                        $output .= "</div>";

                                        return new \Illuminate\Support\HtmlString($output);
                                    })
                                    ->html()
                                    ->columnSpanFull(), // This makes the TextEntry take full width
                            ])
                    ]),
                /********************************************************************************* */


                Section::make(__('ms_lang.teacher_availability'))
                    ->icon('heroicon-o-calendar')
                    ->collapsible()
                    ->collapsed(true)
                    ->extraAttributes(['class' => 'bg-white shadow-sm rounded-lg p-6'])
                    ->schema([
                        Group::make()
                            ->label(null)
                            ->columnSpanFull() // ✅ spans full width of grid
                            ->schema([
                                TextEntry::make('id')
                                    ->label(__('ms_lang.availability_schedule')) // ✅ Use the correct label
                                    ->formatStateUsing(function ($state, $record) {
                                        $availabilities = \App\Models\TeacherAvailability::with(['weeklySchedules.dailySlots'])
                                            ->where('teacher_id', $record->id)
                                            ->get();

                                        $userSubjects = UserCurriculumSubject::where('user_id', $record->id)
                                            ->with('curriculum', 'subject')->get()
                                            ->groupBy('curriculum.name');

                                        if ($availabilities->isEmpty()) {
                                            return new HtmlString('<div class="text-gray-500">No availability added yet.</div>');
                                        }

                                        // ✅ Full-width output, remove max-width limits
                                        $output = "<div class='w-full px-0 space-y-6 mb-5' style='width: 500px;'>";



                                        foreach ($userSubjects as $curriculumName => $subjects) {
                                            $output .= "<div class='border-b pb-2 mb-5'>";
                                            $output .= "<h5 class='font-semibold text-sm text-indigo-600'>" . __('ms_lang.curriculum') . "  : " .    e($curriculumName) . "  </h5>";
                                            $output .= "<ul class='list-disc list-inside text-sm text-gray-700'>";

                                            foreach ($subjects as $item) {
                                                $output .= "<li>" . __('ms_lang.subject') . " : " . e($item->subject->name) . "</li>";
                                            }

                                            $output .= "</ul></div>";
                                        }

                                        $output .= "</div>";







                                        foreach ($availabilities as $availability) {
                                            $output .= "
                                <div class='border-b pb-4 mb-4'>
                                    <div class='text-gray-700 font-semibold text-sm mb-1'>
                                        🗓️ " . __('ms_lang.from') . "  : <span class='font-medium'>" . $availability->start_date . "</span>
                                          : " . __('ms_lang.to') . " →
                                        <span class='font-medium'>" . $availability->end_date . "</span>
                                    </div>";

                                            foreach ($availability->weeklySchedules as $schedule) {
                                                $output .= "<div class='mt-3 bg-gray-100 rounded p-3'>
                                    <div class='text-sm font-bold text-blue-700 uppercase mb-1'>📅 " . __('ms_lang.' . ucfirst($schedule->day_of_week)) . "</div>";

                                                foreach ($schedule->dailySlots as $slot) {
                                                    $booked = $slot->is_booked ? '❌ ' . __('ms_lang.booked') : '✅ ' . __('ms_lang.available');
                                                    $color = $slot->is_booked ? 'text-red-600' : 'text-green-600';

                                                    $output .= "<div class='flex justify-between items-center text-sm text-gray-700 border-b py-1'>
                                        <div>🕒 {$slot->start_time} → {$slot->end_time}</div>
                                        <div class='{$color} font-medium'>{$booked}</div>
                                    </div>";
                                                }

                                                $output .= "</div>";
                                            }

                                            $output .= "</div>";
                                        }

                                        $output .= "</div>";

                                        return new HtmlString($output);
                                    })
                                    ->html()
                                    ->columnSpanFull() // ✅ Ensure the TextEntry fills the form grid
                            ]),
                    ]),



                /******************************************************************************* */


                Section::make(__('ms_lang.Balance'))
                    ->collapsible()
                    ->collapsed(true)
                    ->icon('heroicon-o-currency-dollar')
                    ->extraAttributes(['class' => 'bg-white shadow-sm rounded-lg p-6'])
                    ->schema([

                        TextEntry::make('plans.subscription.name')
                            ->label(__('ms_lang.subscriptions')),



                        Group::make()
                            ->relationship('balance')
                            ->columns(2)
                            ->schema([

                                TextEntry::make('type')
                                    ->label(__('ms_lang.type')),

                                TextEntry::make('balance_minutes')
                                    ->label(__('ms_lang.balance_minutes')),

                                TextEntry::make('notes')
                                    ->label(__('ms_lang.notes')),
                            ]),









                    ]),

                /////*********************************intro video**************************************** */

                Section::make(__('ms_lang.intro_video'))
                    ->schema([
                        ViewEntry::make('intro_video')
                            ->label(__('ms_lang.intro_video'))
                            ->view('filament.custom.intro_video') // 👈 reference to Blade view
                            ->visible(fn($record) => $record->intro_video), // Only show if video exists
                    ])
                    ->collapsible()
                    ->collapsed(true),
                /********************************************************************************* */


            ]);
    }





    /***************************needs review **************************** */
    protected static function sendStatusEmail($user, $newStatus, $oldStatus, $feedback = '')
    {




        /************************************************************** */
        $statusMessages = [
            'pending' => __('ms_lang.email_status_pending'),
            'needs_review' => __('ms_lang.email_status_needs_review') . ($feedback ? "\n\nملاحظات: " . $feedback : ''),
            'active' => __('ms_lang.email_status_active'),
            'suspended' => __('ms_lang.email_status_suspended'),
            'banned' => __('ms_lang.email_status_banned'),
        ];
        /*************************************************************** */
        $data = [
            'user' => $user,
            'oldStatus' => $oldStatus,
            'newStatus' => $newStatus,
            'statusMessage' => $statusMessages[$newStatus] ?? '',
        ];

        if ($newStatus === 'needs_review') {

            $user->register_steps = 3;
            $user->save();

            $verification = Verification::create([
                'type' => 'teacher',
                'user_id' => $user->id,
                'code' => rand(100000, 999999),
                'token' => Str::random(60),
                'email' => $user->email,
                'phone' => $user->phone,
                'expire' => time() + (60 * 60 * 24 * 30), // 30 days expiration
            ]);


            Cookie::queue('user_id', $user->id, 60);
            Cookie::queue('verification_id', $verification->id, 60);


            $data['verification'] = $verification;

            Mail::to($user->email)->send(new StatusChangedMail($data));


            /********************************************************************** */
        }


        ////////////////////////////

        Mail::to($user->email)->send(new StatusChangedMail($data));
    }






    /***************************************** */
}
