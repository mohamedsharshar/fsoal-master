<?php

namespace Modules\Adminpanel\Exports;

use App\Models\TeacherGroup;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Carbon;

class ClassesExport implements FromCollection, WithHeadings, WithMapping
{
    protected $filters;
    protected $search;
    protected $records;

    public function __construct($filters = null, $search = null, $records = null)
    {
        $this->filters = $filters;
        $this->search = $search;
        $this->records = $records;
    }

    public function collection()
    {
        if ($this->records) {
            return $this->records;
        }

        $query = TeacherGroup::with(['subject', 'gradeLevel', 'teacher'])
            ->where('type', 'class')
            ->withCount('enrollments');

        if ($this->filters) {
            if (isset($this->filters['status']) && $this->filters['status']) {
                $query->where('status', $this->filters['status']);
            }

            if (isset($this->filters['teacher']) && $this->filters['teacher']) {
                $query->where('teacher_id', $this->filters['teacher']);
            }

            if (isset($this->filters['subject']) && $this->filters['subject']) {
                $query->where('subject_id', $this->filters['subject']);
            }

            if (isset($this->filters['grade_level']) && $this->filters['grade_level']) {
                $query->where('grade_level_id', $this->filters['grade_level']);
            }

            if (isset($this->filters['is_public']) && !is_null($this->filters['is_public'])) {
                $query->where('is_public', $this->filters['is_public']);
            }

            if (isset($this->filters['class_start_time']['start_date']) && $this->filters['class_start_time']['start_date']) {
                $query->whereDate('class_start_time', '>=', $this->filters['class_start_time']['start_date']);
            }

            if (isset($this->filters['class_start_time']['end_date']) && $this->filters['class_start_time']['end_date']) {
                $query->whereDate('class_start_time', '<=', $this->filters['class_start_time']['end_date']);
            }
        }

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('title', 'like', "%{$this->search}%")
                  ->orWhereHas('teacher', function ($q) {
                      $q->where('name', 'like', "%{$this->search}%");
                  });
            });
        }

        return $query->get();
    }

    public function headings(): array
    {
        return [
            __('ms_lang.class_id'),
            __('ms_lang.title'),
            __('ms_lang.teacher'),
            __('ms_lang.subject'),
            __('ms_lang.grade_level'),
            __('ms_lang.start_time'),
            __('ms_lang.duration_minutes'),
            __('ms_lang.price'),
            __('ms_lang.capacity'),
            __('ms_lang.enrolled'),
            __('ms_lang.status'),
            __('ms_lang.visibility'),
            __('ms_lang.language'),
            __('ms_lang.created_at'),
        ];
    }

    public function map($class): array
    {
        $startTime = $class->class_start_time;
        if (is_string($startTime)) {
            try {
                $startTime = Carbon::parse($startTime);
            } catch (\Exception $e) {
                $startTime = null;
            }
        }

        $createdAt = $class->created_at;
        if (is_string($createdAt)) {
            try {
                $createdAt = Carbon::parse($createdAt);
            } catch (\Exception $e) {
                $createdAt = null;
            }
        }

        return [
            $class->id,
            $class->title,
            $class->teacher->name ?? __('ms_lang.not_available'),
            $class->subject->name ?? __('ms_lang.not_available'),
            $class->gradeLevel->name ?? __('ms_lang.not_available'),
            $startTime ? $startTime->format('Y-m-d H:i:s') : __('ms_lang.not_available'),
            $class->duration_minutes,
            $class->price_per_student,
            $class->capacity,
            $class->enrollments_count,
            __("ms_lang.{$class->status}"),
            $class->is_public ? __('ms_lang.public') : __('ms_lang.private'),
            $class->language == 'en' ? __('ms_lang.english') : __('ms_lang.arabic'),
            $createdAt ? $createdAt->format('Y-m-d H:i:s') : __('ms_lang.not_available'),
        ];
    }
}
