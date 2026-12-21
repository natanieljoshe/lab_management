<?php

namespace App\Http\Controllers\Schedule;

use App\Http\Controllers\Controller;
use App\Models\ClassSection;
use App\Models\LabSession;
use App\Models\Matkul as Course;
use App\Models\MatkulConfig as CourseConfig;
use App\Models\Period;
use App\Models\Schedule;
use App\Services\Scheduling\ClassImportService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CourseConfigController extends Controller
{
    public function __construct(
        protected ClassImportService $importService
    ) {}

    protected function getActivePeriod(): Period
    {
        $period = Period::where('active', true)->first();
        if (! $period) {
            $period = Period::first();
        }
        if (! $period) {
            $period = Period::create([
                'academic_year' => '2024/2025',
                'semester' => 'GASAL',
                'active' => true,
            ]);
        }

        return $period;
    }

    public function index(): View
    {
        $period = $this->getActivePeriod();

        $configs = CourseConfig::where('period_id', $period->id)
            ->with(['course.classSections' => fn ($q) => $q->where('period_id', $period->id)])
            ->get();

        $allCourses = Course::orderBy('nama')->get();

        // Sections in this period for inline enrollment editing
        $sections = ClassSection::where('period_id', $period->id)
            ->with('course')
            ->orderBy('matkul_id')
            ->orderBy('label')
            ->get();

        return view('config.index', [
            'period' => $period,
            'configs' => $configs,
            'allCourses' => $allCourses,
            'sections' => $sections,
        ]);
    }

    /**
     * Store or update a course configuration.
     */
    public function storeOrUpdate(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'course_id' => 'required|string|exists:matkuls,id',
            'schedule_semester' => 'required|integer|min:1|max:8',
            'practicum_hours' => 'required|numeric|min:0|max:5',
            'responsi_hours' => 'required|numeric|min:0|max:5',
            'is_manual' => 'nullable|boolean',
        ]);

        $period = $this->getActivePeriod();

        $config = CourseConfig::updateOrCreate(
            [
                'period_id' => $period->id,
                'matkul_id' => $validated['course_id'],
            ],
            [
                'scheduling_semester' => $validated['schedule_semester'],
                'practicum_hours' => $validated['practicum_hours'],
                'responsi_hours' => $validated['responsi_hours'],
                'is_manual' => ! empty($validated['is_manual']),
            ]
        );

        // Sync lab sessions for all sections of this course in this period
        $sections = ClassSection::where('period_id', $period->id)
            ->where('matkul_id', $validated['course_id'])
            ->get();

        foreach ($sections as $section) {
            $this->importService->syncLabSessionsForSection($section);
        }

        return redirect()->to(route('import.index') . '#section-practicum')
            ->with('success', 'Konfigurasi praktikum/responsi mata kuliah berhasil disimpan.');
    }

    /**
     * Batch update section enrollments.
     */
    public function updateEnrollments(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'enrollments' => 'required|array',
            'enrollments.*.id' => 'required|string|exists:class_sections,id',
            'enrollments.*.enrollment' => 'required|integer|min:1|max:100',
        ]);

        foreach ($validated['enrollments'] as $item) {
            ClassSection::where('id', $item['id'])->update(['enrollment' => $item['enrollment']]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Jumlah mahasiswa per seksi berhasil diperbarui.',
        ]);
    }

    /**
     * Split or merge practicum/responsi lab sessions into sub-groups (e.g. A1, A2, A3) with custom enrollments.
     */
    public function splitSectionSessions(Request $request, ClassSection $section): JsonResponse
    {
        $validated = $request->validate([
            'practicum_groups' => 'nullable|array|min:1|max:10',
            'practicum_groups.*.label' => 'required|string|max:20',
            'practicum_groups.*.enrollment' => 'required|integer|min:1|max:100',
            'responsi_groups' => 'nullable|array|min:1|max:10',
            'responsi_groups.*.label' => 'required|string|max:20',
            'responsi_groups.*.enrollment' => 'required|integer|min:1|max:100',
        ]);

        $config = CourseConfig::where('period_id', $section->period_id)
            ->where('matkul_id', $section->matkul_id)
            ->first();

        if (! $config) {
            return response()->json([
                'success' => false,
                'message' => 'Mata kuliah ini belum memiliki konfigurasi praktikum/responsi pada periode aktif.',
            ], 422);
        }

        $schedule = Schedule::firstOrCreate(
            ['period_id' => $section->period_id, 'is_active' => true],
            ['name' => 'Jadwal Utama']
        );

        $syncType = function (string $sessionType, ?array $groups, float $hours) use ($section, $schedule, $config) {
            if ($groups === null || $hours <= 0) {
                return;
            }

            $duration = (int) ($hours * 60);
            $existing = LabSession::where('schedule_id', $schedule->id)
                ->where('class_section_id', $section->id)
                ->where('session_type', $sessionType)
                ->orderBy('group_label')
                ->orderBy('id')
                ->get()
                ->values();

            $isSplit = count($groups) > 1;

            foreach ($groups as $idx => $g) {
                $groupLabel = $isSplit ? trim($g['label']) : null;
                $groupEnrollment = $isSplit ? (int) $g['enrollment'] : null;

                if (isset($existing[$idx])) {
                    $existing[$idx]->update([
                        'group_label' => $groupLabel,
                        'enrollment' => $groupEnrollment,
                        'duration_min' => $duration,
                    ]);
                } else {
                    LabSession::create([
                        'schedule_id' => $schedule->id,
                        'class_section_id' => $section->id,
                        'session_type' => $sessionType,
                        'group_label' => $groupLabel,
                        'enrollment' => $groupEnrollment,
                        'duration_min' => $duration,
                        'status' => 'UNSCHEDULED',
                        'unscheduled_reason' => $config->is_manual ? 'Dijadwalkan manual oleh admin' : null,
                        'is_locked' => false,
                        'is_manual_placed' => false,
                    ]);
                }
            }

            if ($existing->count() > count($groups)) {
                $idsToDelete = $existing->slice(count($groups))->pluck('id');
                LabSession::whereIn('id', $idsToDelete)->delete();
            }
        };

        $syncType('PRAKTIKUM', $validated['practicum_groups'] ?? null, (float) $config->practicum_hours);
        $syncType('RESPONSI', $validated['responsi_groups'] ?? null, (float) $config->responsi_hours);

        return response()->json([
            'success' => true,
            'message' => "Pembagian kelompok untuk {$section->course?->name} (Seksi {$section->label}) berhasil disimpan.",
        ]);
    }

    /**
     * Delete course configuration.
     */
    public function destroy(CourseConfig $config): RedirectResponse
    {
        $periodId = $config->period_id;
        $matkulId = $config->matkul_id;
        $courseName = $config->course?->name ?? 'Mata Kuliah';

        $sectionIds = ClassSection::where('period_id', $periodId)
            ->where('matkul_id', $matkulId)
            ->pluck('id');

        if ($sectionIds->isNotEmpty()) {
            LabSession::whereIn('class_section_id', $sectionIds)->delete();
        }

        $config->delete();

        return redirect()->to(route('import.index') . '#section-practicum')
            ->with('success', "Konfigurasi praktikum/responsi '{$courseName}' berhasil dihapus.");
    }
}
