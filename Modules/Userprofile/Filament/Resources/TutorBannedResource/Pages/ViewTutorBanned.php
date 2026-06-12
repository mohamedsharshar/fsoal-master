<?php



namespace Modules\Userprofile\Filament\Resources\TutorBannedResource\Pages;

use Modules\Userprofile\Filament\Resources\TutorBannedResource;
use Filament\Resources\Pages\ViewRecord;
use Filament\Infolists\Infolist;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\TextareaEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Actions\Action;
use Filament\Tables\Columns\ImageColumn;

use App\Models\Curriculum;
use App\Models\Subject;
use App\Models\UserDocument;

use Filament\Infolists\Components\Group; // ✅ correct

use Filament\Infolists\Components\BooleanEntry;
use Filament\Infolists\Components\RepeatableEntry;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\HtmlString;
class ViewTutorBanned extends ViewRecord
{
    protected static string $resource = TutorBannedResource::class;

    /**
     * Actions shown in the top of the view page
     */
    public function getHeaderActions(): array
    {
        return [
            Action::make('back')
                ->label(__('ms_lang.back_to_list'))
                ->icon('heroicon-o-arrow-left')
                ->url(fn () => static::getResource()::getUrl('index'))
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
                            ->hidden(fn ($record) => empty($record->name)),

                        TextEntry::make('email')
                            ->label(__('ms_lang.email'))
                            ->icon('heroicon-o-envelope')
                            ->url(fn ($record) => 'mailto:' . $record->email)
                            ->color('primary')
                            ->default('N/A')
                            ->hidden(fn ($record) => empty($record->email)),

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
                      ->formatStateUsing(fn ($state) => match ($state) {
                          'male' => __('ms_lang.male'),
                          'female' => __('ms_lang.female'),
                          default => '—',
                      }),


                  TextEntry::make('status')
                      ->label(__('ms_lang.status'))
                      ->formatStateUsing(fn ($state) => match ($state) {
                          'pending' => __('ms_lang.pending'),
                          'active' => __('ms_lang.active'),
                          'suspended' => __('ms_lang.suspended'),
                          'banned' => __('ms_lang.banned'),
                          default => '—',
                      }),


                        TextEntry::make('is_trusted')
                            ->label(__('ms_lang.is_trusted'))
                            ->formatStateUsing(fn ($state) =>match ($state) {
                                'Y' => __('ms_lang.yes'),
                                'N' => __('ms_lang.no'),
                                default => '—',
                            }),


                        TextEntry::make('is_active')
                            ->label(__('ms_lang.is_active'))
                            ->formatStateUsing(fn ($state) => match ($state) {
                                'Y' => __('ms_lang.yes'),
                                'N' => __('ms_lang.no'),
                                default => '—',
                            }),


                        TextEntry::make('about')
                            ->label(__('ms_lang.about'))
                            ->color('gray')
                            ->default('N/A')
                            ->hidden(fn ($record) => empty($record->about)),





                        ImageEntry::make('img')
                            ->label(__('ms_lang.image'))
                            ->disk('public') // إن كنت تخزنها في public disk
                            ->height(100)
                            ->circular()
                            ->hidden(fn ($record) => empty($record->img)),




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
                            ->url(fn ($record) => 'tel:' . $record->phone)
                            ->color('primary')
                            ->default('N/A')
                            ->hidden(fn ($record) => empty($record->phone)),

                        TextEntry::make('phone_verified_at')
                            ->label(__('ms_lang.phone_verified_at'))
                            ->icon('heroicon-o-phone')
                            ->color('primary')
                            ->default('N/A')
                            ->hidden(fn ($record) => empty($record->email)),

                        TextEntry::make('email_verified_at')
                            ->label(__('ms_lang.email_verified_at'))
                            ->icon('heroicon-o-envelope')
                            ->color('primary')
                            ->default('N/A')
                            ->hidden(fn ($record) => empty($record->email)),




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
                Group::make()
                    ->relationship('details')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('iban')
                            ->label(__('ms_lang.iban')),

                        TextEntry::make('bank_name')
                            ->label(__('ms_lang.bank_name')),

                    ]),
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

                        if ($availabilities->isEmpty()) {
                            return new \Illuminate\Support\HtmlString('<div class="text-gray-500">No availability added yet.</div>');
                        }

                        // ✅ Full-width output, remove max-width limits
                        $output = "<div class='w-full px-0 space-y-6' style='width: 500px;'>";

                        foreach ($availabilities as $availability) {
                            $output .= "
                                <div class='border-b pb-4 mb-4'>
                                    <div class='text-gray-700 font-semibold text-sm mb-1'>
                                        🗓️ " .__('ms_lang.from'). "  : <span class='font-medium'>" . $availability->start_date . "</span>
                                          : " . __('ms_lang.to') . " →
                                        <span class='font-medium'>" . $availability->end_date . "</span>
                                    </div>";

                            foreach ($availability->weeklySchedules as $schedule) {
                                $output .= "<div class='mt-3 bg-gray-100 rounded p-3'>
                                    <div class='text-sm font-bold text-blue-700 uppercase mb-1'>📅 " .__('ms_lang.'. ucfirst($schedule->day_of_week)) . "</div>";

                                foreach ($schedule->dailySlots as $slot) {
                                    $booked = $slot->is_booked ? '❌ '. __('ms_lang.booked') : '✅ '. __('ms_lang.available');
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

                        return new \Illuminate\Support\HtmlString($output);
                    })
                    ->html()
                    ->columnSpanFull() // ✅ Ensure the TextEntry fills the form grid
            ]),
          ]),
//   Section::make(__('ms_lang.documents'))
//     ->icon('heroicon-o-clipboard-document-list')
//     ->collapsible()
//     ->extraAttributes(['class' => 'bg-white shadow-sm rounded-lg p-6'])

//     ->schema([
//         Group::make()
//             ->label(null)
//             ->relationship('documents') // This points to the relationship
//             ->columns(2)

//             ->schema([
//                 TextEntry::make('name')
//                     ->label(__('ms_lang.name_en'))
//                     ->formatStateUsing(fn ($state) => ($state))
//                     ->hidden(fn ($state) => empty($state) || app()->getLocale() !== 'en'),

//                 TextEntry::make('name')
//                     ->label(__('ms_lang.name_ar'))
//                     ->hidden(fn ($state) => empty($state) || app()->getLocale() !== 'ar'),

//                 TextEntry::make('description')
//                     ->label(__('ms_lang.description_en'))
//                     ->formatStateUsing(fn ($state) => $state)
//                     ->hidden(fn ($state) => empty($state) || app()->getLocale() !== 'en'),

//                 TextEntry::make('description')
//                     ->label(__('ms_lang.description_ar'))
//                     ->formatStateUsing(fn ($state) => $state)
//                     ->hidden(fn ($state) => empty($state) || app()->getLocale() !== 'ar'),

//                 // ImageEntry::make('file')
//                 //     ->label(__('ms_lang.documents_file'))
//                 //     ->disk('public')
//                 //     ->columnSpanFull(),
// TextEntry::make('file')
//     ->label(__('ms_lang.documents_file'))
//     ->formatStateUsing(function ($state) {
//         if (!$state) return '—';

//         $filesArray = array_map('trim', explode(',', $state));
//         $images = [];
//         $documents = [];
//         $others = [];

//         foreach ($filesArray as $file) {
//             $extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));
//             $url = asset('uploads/' . $file);

//             if (in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
//                 $images[] = ['url' => $url, 'name' => basename($file)];
//             } elseif (in_array($extension, ['pdf', 'doc', 'docx'])) {
//                 $documents[] = ['url' => $url, 'name' => basename($file), 'ext' => $extension];
//             } else {
//                 $others[] = ['url' => $url, 'name' => basename($file)];
//             }
//         }

//         $output = '';

//         // Documents section
//         if ($documents) {
//             $output .= "<div class='mb-6 space-y-3'>";
//             foreach ($documents as $doc) {
//                 $icon = $doc['ext'] === 'pdf' ? '📄' : '📋';
//                 $output .= "
//                     <div class='flex items-center justify-between p-4 bg-gray-100 rounded-lg shadow-sm'>
//                         <div class='flex items-center gap-2 text-gray-700'>
//                             <span class='text-xl'>{$icon}</span>
//                             <span>{$doc['name']}</span>
//                         </div>
//                         <div class='flex gap-2'>
//                             <a href='{$doc['url']}' target='_blank' class='text-blue-600 hover:underline text-sm'>👁️ View</a>
//                             <a href='{$doc['url']}' download class='text-green-600 hover:underline text-sm'>⬇️ Download</a>
//                         </div>
//                     </div>";
//             }
//             $output .= "</div>";
//         }

//         // Images in 2 columns
//         if ($images) {
//             $output .= "<div class='grid grid-cols-1 md:grid-cols-2 gap-4'>";
//             foreach ($images as $img) {
//                 $output .= "
//                     <div class='rounded-lg overflow-hidden shadow'>
//                         <img src='{$img['url']}' alt='{$img['name']}' class='w-full h-48 object-cover' />
//                         <div class='p-2 flex justify-between items-center text-sm bg-white'>
//                             <a href='{$img['url']}' target='_blank' class='text-blue-600 hover:underline'>🔍 View</a>
//                             <a href='{$img['url']}' download class='text-green-600 hover:underline'>💾 Save</a>
//                         </div>
//                     </div>";
//             }
//             $output .= "</div>";
//         }

//         // Other file types
//         if ($others) {
//             $output .= "<div class='mt-6 space-y-2'>";
//             foreach ($others as $file) {
//                 $output .= "
//                     <div class='bg-gray-50 p-2 rounded hover:bg-gray-100'>
//                         <a href='{$file['url']}' download class='text-gray-700 hover:text-black text-sm'>📎 {$file['name']}</a>
//                     </div>";
//             }
//             $output .= "</div>";
//         }

//         return new HtmlString($output);
//     })
//     ->html()
//     ->columnSpanFull(),



//             ])
//     ])



/////*********************************intro video**************************************** */

           Section::make(__('ms_lang.intro_video'))
                ->schema([
                    TextEntry::make('intro_video')
                        ->label(__('ms_lang.intro_video'))
                        ->formatStateUsing(fn ($state) => new HtmlString(
                            '<video width="100%" height="400" controls>
                                <source src="' . asset('uploads/' . $state) . '" type="video/mp4">
                                Your browser does not support the video tag.
                            </video>'
                        ))
                        ->html()
                        ->visible(fn ($record) => $record->intro_video), // Only show if video exists
                ])
                ->collapsible()
                ->collapsed(true),
/********************************************************************************* */
/********************************************************************************* */


            ]);
    }



}
