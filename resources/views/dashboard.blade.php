<x-app-layout>
    <div class="space-y-6">

        <!-- Header -->
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold text-[var(--text-main)]">Welcome back, {{ Auth::user()->name }}!</h1>
                <p class="text-sm text-[var(--text-muted)]">Here's what's happening with your platform today.</p>
            </div>
        </div>

        <!-- KPI Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Students -->
            <div class="glass-card p-6 relative overflow-hidden group hover:shadow-md transition-all">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-sm text-[var(--text-muted)] mb-1">Total Students</p>
                        <h3 class="text-3xl font-bold text-[var(--text-main)]">{{ $totalStudents }}</h3>
                    </div>
                    <div class="bg-[#E8F0FF] p-3 rounded-xl text-[#5267E8]">
                        <i data-lucide="users" class="w-6 h-6"></i>
                    </div>
                </div>
                <div class="mt-4 flex items-center text-xs text-[#16A779] font-medium bg-[#DDF8EC] w-max px-2 py-1 rounded-full">
                    <i data-lucide="trending-up" class="w-3 h-3 mr-1"></i>
                    <span>Active enrollment</span>
                </div>
            </div>
            <!-- Courses -->
            <div class="glass-card p-6 relative overflow-hidden group hover:shadow-md transition-all">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-sm text-[var(--text-muted)] mb-1">Total Courses</p>
                        <h3 class="text-3xl font-bold text-[var(--text-main)]">{{ $totalCourses }}</h3>
                    </div>
                    <div class="bg-[#EEEAFE] p-3 rounded-xl text-[#8B6CE8]">
                        <i data-lucide="book-open" class="w-6 h-6"></i>
                    </div>
                </div>
                <div class="mt-4 flex items-center text-xs text-[var(--text-muted)]">
                    <i data-lucide="activity" class="w-3 h-3 mr-1"></i>
                    <span>Active this semester</span>
                </div>
            </div>
            <!-- Lectures -->
            <div class="glass-card p-6 relative overflow-hidden group hover:shadow-md transition-all">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-sm text-[var(--text-muted)] mb-1">Total Lectures</p>
                        <h3 class="text-3xl font-bold text-[var(--text-main)]">{{ $totalLectures }}</h3>
                    </div>
                    <div class="bg-[#E8F0FF] p-3 rounded-xl text-[#5267E8]">
                        <i data-lucide="presentation" class="w-6 h-6"></i>
                    </div>
                </div>
                <div class="mt-4 flex items-center text-xs text-[var(--text-muted)]">
                    <i data-lucide="calendar" class="w-3 h-3 mr-1"></i>
                    <span>Recorded lectures</span>
                </div>
            </div>
            <!-- Attendance -->
            <div class="glass-card p-6 relative overflow-hidden group hover:shadow-md transition-all">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-sm text-[var(--text-muted)] mb-1">Present Today</p>
                        <h3 class="text-3xl font-bold text-[var(--text-main)]">{{ $totalAttendance }}</h3>
                    </div>
                    <div class="bg-[#DDF8EC] p-3 rounded-xl text-[#16A779]">
                        <i data-lucide="check-circle" class="w-6 h-6"></i>
                    </div>
                </div>
                <div class="mt-4 flex items-center text-xs text-[#16A779] font-medium bg-[#DDF8EC] w-max px-2 py-1 rounded-full">
                    <i data-lucide="zap" class="w-3 h-3 mr-1"></i>
                    <span>AI Recognized</span>
                </div>
            </div>
        </div>

        <!-- Charts Section -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Attendance Chart -->
            <div class="glass-card p-6">
                <h3 class="text-lg font-bold text-[var(--text-main)] mb-4">Attendance Overview</h3>
                <div class="relative h-64 w-full flex items-center justify-center">
                    <canvas id="attendanceChart"></canvas>
                </div>
            </div>
            <!-- Placeholder for future chart -->
            <div class="glass-card p-6 flex items-center justify-center text-[var(--text-muted)]">
                More analytics coming soon...
            </div>
        </div>

        <!-- Live Activity Feed -->
        <div class="glass-card p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold text-[var(--text-main)] flex items-center gap-2">
                    <i data-lucide="activity" class="w-5 h-5 text-[#5267E8]"></i>
                    Recent Activity
                </h3>
                <button class="text-sm text-[#5267E8] hover:text-[#8B6CE8] font-medium transition-colors">View All</button>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-right border-collapse">
                    <thead>
                        <tr class="text-[var(--text-muted)] text-sm border-b border-[var(--border-color)]">
                            <th class="py-3 px-4 font-medium">Student</th>
                            <th class="py-3 px-4 font-medium">Course</th>
                            <th class="py-3 px-4 font-medium">Time</th>
                            <th class="py-3 px-4 font-medium">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentAttendance as $attendance)
                        <tr class="border-b border-[var(--border-color)] hover:bg-gray-50 transition-colors">
                            <td class="py-4 px-4 text-[var(--text-main)] font-semibold">{{ $attendance->student->user->name ?? 'N/A' }}</td>
                            <td class="py-4 px-4 text-[var(--text-muted)]">{{ $attendance->lecture->course->name ?? 'N/A' }}</td>
                            <td class="py-4 px-4 text-[var(--text-muted)] text-sm">{{ $attendance->check_in }}</td>
                            <td class="py-4 px-4">
                                <span class="px-3 py-1 text-xs font-bold rounded-full bg-[#DDF8EC] text-[#16A779]">
                                    {{ strtoupper($attendance->status) }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center py-8 text-[var(--text-muted)] text-sm">
                                No records found. Waiting for AI recognition...
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('attendanceChart').getContext('2d');

            // بيانات من الكنترولر
            const chartData = @json($chartData);

            new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: ['Present', 'Late', 'Absent'],
                    datasets: [{
                        data: [chartData.present, chartData.late, chartData.absent],
                        backgroundColor: [
                            '#16A779', // Success Green
                            '#F2A93B', // Warning Amber
                            '#E96B75'  // Danger Coral
                        ],
                        borderWidth: 0,
                        hoverOffset: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '70%',
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                font: { family: 'Cairo', size: 12 },
                                color: '#8490A5',
                                usePointStyle: true,
                                padding: 20
                            }
                        }
                    }
                }
            });
        });
    </script>
    @endpush
</x-app-layout>
