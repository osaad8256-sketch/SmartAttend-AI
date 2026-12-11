<x-app-layout>
    <div class="max-w-7xl mx-auto space-y-6">

        <!-- Header -->
        <div class="flex items-center gap-4 mb-6">
            <a href="{{ route('students.index') }}" class="text-gray-400 hover:text-[var(--primary)] transition-colors bg-white p-2 rounded-lg shadow-sm border border-[var(--border-color)]">
                <i data-lucide="arrow-right" class="w-5 h-5"></i>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-[var(--text-main)]">Student Profile</h1>
                <p class="text-sm text-[var(--text-muted)]">Biometric data and attendance history</p>
            </div>
        </div>

        @if(session('success'))
            <div class="bg-[#DDF8EC] border border-[#16A779]/20 text-[#16A779] p-4 rounded-xl text-sm font-medium">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="bg-[#FFE8EA] border border-[#E96B75]/20 text-[#E96B75] p-4 rounded-xl text-sm font-medium">{{ session('error') }}</div>
        @endif

        <!-- Student Info Card -->
        <div class="glass-card p-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <div>
                    <p class="text-[var(--text-muted)] text-sm mb-1">Name</p>
                    <p class="text-xl font-bold text-[var(--text-main)]">{{ $student->user->name }}</p>
                </div>
                <div>
                    <p class="text-[var(--text-muted)] text-sm mb-1">University ID</p>
                    <p class="text-xl font-bold text-[var(--text-main)] font-mono">{{ $student->university_id }}</p>
                </div>
                <div>
                    <p class="text-[var(--text-muted)] text-sm mb-1">Department</p>
                    <p class="text-xl font-bold text-[var(--text-main)]">{{ $student->department }}</p>
                </div>
                <div>
                    <p class="text-[var(--text-muted)] text-sm mb-1">Face Status</p>
                    @if($student->faceProfile && $student->faceProfile->samples_count > 0)
                        <p class="text-xl font-bold text-[#16A779]">Enrolled ({{ count($images) }} images)</p>
                    @else
                        <p class="text-xl font-bold text-[#E96B75]">Unregistered</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Face Images -->
        <div class="glass-card p-6">
            <h3 class="text-lg font-bold text-[var(--text-main)] mb-4 flex items-center gap-2">
                <i data-lucide="image" class="w-5 h-5 text-[#5267E8]"></i>
                Enrolled Face Images
            </h3>

            @if(count($images) > 0)
                <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
                    @foreach($images as $image)
                        <div class="relative group rounded-xl overflow-hidden border border-[var(--border-color)] hover:border-[#5267E8] hover:shadow-md transition-all bg-gray-50 p-1">
                            <img src="http://127.0.0.1:8001/dataset/{{ $student->id }}/{{ $image }}" class="w-full h-32 object-cover rounded-lg" alt="Face Image">

                            <!-- زرار الحذف -->
                            <div class="absolute inset-0 bg-black/50 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                                <form action="{{ route('face.image.delete', ['student' => $student->id, 'image' => $image]) }}" method="POST" onsubmit="return confirm('حذف الصورة دي؟');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="background-color: #E96B75; color: white; padding: 8px 12px; border-radius: 8px; font-weight: bold; border: none; cursor: pointer;">
                                        <i data-lucide="trash-2" style="width: 16px; height: 16px; display: inline;"></i> حذف
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-12 bg-gray-50 rounded-xl border border-dashed border-[var(--border-color)]">
                    <i data-lucide="camera-off" class="w-12 h-12 text-gray-300 mx-auto mb-4"></i>
                    <p class="text-[var(--text-muted)]">No face images registered.</p>
                    <a href="{{ route('face.index') }}" class="mt-4 inline-block text-[#5267E8] font-bold hover:text-[#8B6CE8] transition-colors">Go to Enrollment</a>
                </div>
            @endif
        </div>

        <!-- Attendance History -->
        <div class="glass-card p-6">
            <h3 class="text-lg font-bold text-[var(--text-main)] mb-4 flex items-center gap-2">
                <i data-lucide="calendar-check" class="w-5 h-5 text-[#16A779]"></i>
                Attendance History
            </h3>

            <div class="overflow-x-auto">
                <table class="w-full text-right border-collapse">
                    <thead>
                        <tr class="bg-gray-50 border-b border-[var(--border-color)] text-[var(--text-muted)] text-sm">
                            <th class="py-3 px-4 font-medium">Course</th>
                            <th class="py-3 px-4 font-medium">Date</th>
                            <th class="py-3 px-4 font-medium">Check In</th>
                            <th class="py-3 px-4 font-medium">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($attendances as $attendance)
                        <tr class="border-b border-[var(--border-color)] hover:bg-gray-50 transition-colors">
                            <td class="py-3 px-4 text-[var(--text-main)] font-semibold">{{ $attendance->lecture->course->name ?? 'N/A' }}</td>
                            <td class="py-3 px-4 text-[var(--text-muted)] font-mono text-sm">{{ $attendance->lecture->lecture_date ?? 'N/A' }}</td>
                            <td class="py-3 px-4 text-[var(--text-muted)] font-mono text-sm">{{ $attendance->check_in }}</td>
                            <td class="py-3 px-4">
                                <span class="px-3 py-1 text-xs font-bold rounded-full {{ $attendance->status === 'present' ? 'bg-[#DDF8EC] text-[#16A779]' : 'bg-[#FFE8EA] text-[#E96B75]' }}">
                                    {{ strtoupper($attendance->status) }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center py-8 text-[var(--text-muted)] text-sm">No attendance records found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($attendances->hasPages())
                <div class="mt-4">
                    {{ $attendances->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
