<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;

class CustomDashboard extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static string $view = 'filament.pages.dashboard';
    protected ?string $maxContentWidth = 'full';
    
    public ?string $lessonMaterialFilter = 'all';
    
    public ?string $lessonMaterialSearch = '';
    
    // public ?string $lessonMaterialFilter = 'all';
    
    // public ?string $lessonMaterialSearch = '';

    public function getTitle(): string | \Illuminate\Contracts\Support\Htmlable
    {
        return '';
    }

    protected static ?string $navigationLabel = 'Custom Navigation Label';

        protected function getViewData(): array
    {
        $recentStudentsData = $this->getRecentStudentsData();
        
        return [
            // 'salesData' => $this->getSalesData(),
            'recentStudents' => $recentStudentsData,
            'lessonMaterials' => $this->getLessonMaterials(),
            'workingHoursData' => $this->getWorkingHoursData(),
            'studentStats' => $this->getStudentStats(),
        ];
    }
    
    public function getStudentStats(): array
    {
        $recentStudents = $this->getRecentStudentsData();
        
        $averageProgress = 0;
        $totalStudents = count($recentStudents);
        
        if ($totalStudents > 0) {
            $totalProgress = array_sum(array_column($recentStudents, 'progress'));
            $averageProgress = round($totalProgress / $totalStudents);
        }
        
        $statusBreakdown = [
            'in_progress' => count(array_filter($recentStudents, fn($student) => $student['status'] === 'in_progress')),
            'completed' => count(array_filter($recentStudents, fn($student) => $student['status'] === 'completed')),
            'pending' => count(array_filter($recentStudents, fn($student) => $student['status'] === 'pending')),
        ];
        
        return [
            'average_progress' => $averageProgress,
            'total_students' => $totalStudents,
            'status_breakdown' => $statusBreakdown,
        ];
    }

    public function getRecentStudentsData(): array
    {
        $recentEnrollments = \App\Models\Enrollment::with(['student'])
            ->latest()
            ->take(4)
            ->get();

        $studentsData = [];
        foreach ($recentEnrollments as $enrollment) {
            $student = $enrollment->student;
            
            // Get the student's overall average progress across all enrolled courses
            $overallProgress = round($student->enrollments()->avg('progress') ?? 0);
            
            $studentsData[] = [
                'id' => $student->id,
                'name' => $student->first_name . ' ' . $student->last_name,
                'email' => $student->email,
                'progress' => $overallProgress,
                'status' => $enrollment->status,
                'enrollment_date' => $enrollment->enrollment_date,
            ];
        }

        return $studentsData;
    }

    public function getLessonMaterials(?string $filter = null): array
    {
        $actualFilter = $filter ?? $this->lessonMaterialFilter ?? 'all';
        $query = \App\Models\LessonMaterial::with(['course']);
        
        // Apply filter based on file type
        switch($actualFilter) {
            case 'documents':
                $query->whereIn('mime_type', ['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'text/plain']);
                break;
            case 'videos':
                $query->whereIn('mime_type', ['video/mp4', 'video/avi', 'video/mov', 'video/wmv']);
                break;
            case 'audio':
                $query->whereIn('mime_type', ['audio/mpeg', 'audio/wav', 'audio/mpeg3', 'audio/aac']);
                break;
            case 'images':
                $query->whereIn('mime_type', ['image/jpeg', 'image/png', 'image/gif', 'image/webp']);
                break;
            case 'others':
                $query->whereNotIn('mime_type', [
                    'application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 
                    'text/plain', 'video/mp4', 'video/avi', 'video/mov', 'video/wmv',
                    'audio/mpeg', 'audio/wav', 'audio/mpeg3', 'audio/aac',
                    'image/jpeg', 'image/png', 'image/gif', 'image/webp'
                ]);
                break;
            case 'all':
            default:
                // No filter applied, show all
                break;
        }

        // Add search functionality if search term exists
        if (!empty($this->lessonMaterialSearch)) {
            $searchTerm = $this->lessonMaterialSearch;
            $query->where(function($q) use ($searchTerm) {
                $q->where('name', 'like', '%' . $searchTerm . '%')
                  ->orWhere('file_name', 'like', '%' . $searchTerm . '%')
                  ->orWhereHas('course', function($courseQuery) use ($searchTerm) {
                      $courseQuery->where('name', 'like', '%' . $searchTerm . '%');
                  });
            });
        }

        $materials = $query->latest()->take(6)->get();

        $materialsData = [];
        foreach ($materials as $material) {
            // Convert file size to human readable format
            $sizeInMB = round($material->file_size / 1024 / 1024, 2);
            
            $materialsData[] = [
                'id' => $material->id,
                'course' => $material->course->name,
                'course_id' => $material->course->id,
                'file_name' => $material->file_name,
                'file_extension' => pathinfo($material->file_name, PATHINFO_EXTENSION),
                'permission' => $material->permission,
                'assignees_count' => $material->assignees_count,
                'file_size' => $sizeInMB . ' MB',
                'name' => $material->name,
                'description' => $material->description,
                'status' => $material->status,
                'mime_type' => $material->mime_type
            ];
        }

        return $materialsData;
    }

    // Method to get working hours chart data  
    public function getWorkingHoursData(): array
    {
        // Get recent working hours for chart display
        $recentHours = \App\Models\WorkingHour::where('user_id', auth()->id())
            ->orderBy('date', 'desc')
            ->limit(7) // Last 7 days
            ->get()
            ->reverse(); // Reverse to order chronologically

        $hoursData = [];
        $daysOfWeek = ['SUN', 'MON', 'TUE', 'WED', 'THU', 'FRI', 'SAT'];

        foreach ($recentHours as $hour) {
            $dayIndex = date('w', strtotime($hour->date));
            $dayName = $daysOfWeek[$dayIndex];
            
            $hoursData[] = [
                'day' => $dayName,
                'total_hours' => round($hour->total_hours, 1),
                'activity_level' => $hour->activity_level
            ];
        }

        // Fill in missing days with zero hours if needed
        $expectedDays = 7;
        while (count($hoursData) < $expectedDays) {
            $hoursData[] = [
                'day' => 'DAY',
                'total_hours' => 0,
                'activity_level' => 0
            ];
        }

        return $hoursData;
    }
    
    public function updatedLessonMaterialFilter()
    {
        $this->cacheLessonMaterials();
    }
    
    public function cacheLessonMaterials()
    {
        $filter = $this->lessonMaterialFilter ?? 'all';
        $this->lessonMaterials = $this->getLessonMaterials($filter);
    }
    
    #[Computed]
    public function lessonMaterials(): array
    {
        return $this->getLessonMaterials($this->lessonMaterialFilter ?? 'all');
    }
    
    public function mount(): void
    {
        $this->lessonMaterialFilter = 'all';
        $this->lessonMaterialSearch = '';
    }
    
    // public function updatedLessonMaterialFilter()
    // {
    //     $this->cacheLessonMaterials();
    // }
    
    // public function cacheLessonMaterials()
    // {
    //     $filter = $this->lessonMaterialFilter ?? 'all';
    //     $this->lessonMaterials = $this->getLessonMaterials($filter);
    // }
    
    #[Computed]
    // public function lessonMaterials(): array
    // {
    //     return $this->getLessonMaterials($this->lessonMaterialFilter ?? 'all');
    // }
    
    public function updatedLessonMaterialSearch()
    {
        $this->cacheLessonMaterials();
    }
    
    
    // public function updatedLessonMaterialSearch()
    // {
    //     // For this implementation, we'll just cache the materials again
    //     $this->cacheLessonMaterials();
    // }

    // public function getWorkingHoursData(): array
    // {
    //     // Get recent working hours for chart display
    //     $recentHours = \App\Models\WorkingHour::where('user_id', auth()->id())
    //         ->orderBy('date', 'desc')
    //         ->limit(7) // Last 7 days
    //         ->get()
    //         ->reverse(); // Reverse to order chronologically

    //     $hoursData = [];
    //     $daysOfWeek = ['SUN', 'MON', 'TUE', 'WED', 'THU', 'FRI', 'SAT'];

    //     foreach ($recentHours as $hour) {
    //         $dayIndex = date('w', strtotime($hour->date));
    //         $dayName = $daysOfWeek[$dayIndex];
            
    //         $hoursData[] = [
    //             'day' => $dayName,
    //             'total_hours' => round($hour->total_hours, 1),
    //             'activity_level' => $hour->activity_level
    //         ];
    //     }

    //     // Fill in missing days with zero hours if needed
    //     $expectedDays = 7;
    //     while (count($hoursData) < $expectedDays) {
    //         $hoursData[] = [
    //             'day' => 'DAY',
    //             'total_hours' => 0,
    //             'activity_level' => 0
    //         ];
    //     }

    //     return $hoursData;
    // }

    // public function getSalesData(): array
    // {
    //     // Replace this with your actual data fetching logic
    //     return [
    //         'analyticsSalesThisMonth' => [
    //             'series' => [
    //                 [
    //                     'name' => 'Sales',
    //                     'data' => [
    //                         rand(100, 800),
    //                         rand(100, 800),
    //                         rand(100, 800),
    //                         rand(100, 800),
    //                         rand(100, 800),
    //                         rand(100, 800),
    //                     ],
    //                 ],
    //             ],
    //         ],
    //          'analyticsSalesOverview' => [
    //             'series' => [
    //                 [
    //                     'name' => 'Sales',
    //                     'data' => [
    //                         rand(100, 800),
    //                         rand(100, 800),
    //                         rand(100, 800),
    //                         rand(100, 800),
    //                         rand(100, 800),
    //                          rand(100, 800),
    //                         rand(100, 800),
    //                         rand(100, 800),
    //                         rand(100, 800),
    //                         rand(100, 800),
    //                          rand(100, 800),
    //                         rand(100, 800),
    //                     ],
    //                 ],
    //                  [
    //                     'name' => 'Profit',
    //                     'data' => [
    //                         rand(100, 800),
    //                         rand(100, 800),
    //                         rand(100, 800),
    //                         rand(100, 800),
    //                         rand(100, 800),
    //                          rand(100, 800),
    //                         rand(100, 800),
    //                         rand(100, 800),
    //                         rand(100, 800),
    //                         rand(100, 800),
    //                          rand(100, 800),
    //                         rand(100, 800),
    //                     ],
    //                 ],
    //             ],
    //         ],
    //     ];
    // }
}