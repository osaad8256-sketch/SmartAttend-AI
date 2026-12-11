<x-app-layout>
    <div class="space-y-6">

        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold text-[var(--text-main)]">Students Management</h1>
                <p class="text-sm text-[var(--text-muted)]">Manage student records and biometric enrollment</p>
            </div>
            <a href="{{ route('students.create') }}"
               style="display: inline-flex; align-items: center; gap: 8px; background-color: #5267E8; color: #FFFFFF; font-weight: bold; padding: 10px 20px; border-radius: 12px; text-decoration: none; box-shadow: 0 4px 6px rgba(82, 103, 232, 0.3);"
               onmouseover="this.style.backgroundColor='#4356d1'"
               onmouseout="this.style.backgroundColor='#5267E8'">
                <i data-lucide="plus" style="width: 20px; height: 20px;"></i>
                Add Student
            </a>
        </div>

        @if(session('success'))
            <div class="bg-[#DDF8EC] border border-[#16A779]/20 text-[#16A779] p-4 rounded-xl text-sm font-medium">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="bg-[#FFE8EA] border border-[#E96B75]/20 text-[#E96B75] p-4 rounded-xl text-sm font-medium">
                {{ session('error') }}
            </div>
        @endif

        <div class="glass-card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-right border-collapse">
                    <thead>
                        <tr class="bg-gray-50 border-b border-[var(--border-color)] text-[var(--text-muted)] text-sm">
                            <th class="py-4 px-6 font-medium">Student Name</th>
                            <th class="py-4 px-6 font-medium">University ID</th>
                            <th class="py-4 px-6 font-medium">Department</th>
                            <th class="py-4 px-6 font-medium">Level</th>
                            <th class="py-4 px-6 font-medium">Face Status</th>
                            <th class="py-4 px-6 font-medium text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($students as $student)
                        <tr class="border-b border-[var(--border-color)] hover:bg-gray-50 transition-colors">
                            <td class="py-4 px-6 text-[var(--text-main)] font-semibold flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-[#E8F0FF] text-[#5267E8] flex items-center justify-center font-bold text-sm">
                                    {{ substr($student->user->name ?? 'N', 0, 1) }}
                                </div>
                                {{ $student->user->name ?? 'N/A' }}
                            </td>
                            <td class="py-4 px-6 text-[var(--text-muted)] font-mono text-sm">{{ $student->university_id }}</td>
                            <td class="py-4 px-6 text-[var(--text-muted)]">{{ $student->department }}</td>
                            <td class="py-4 px-6 text-[var(--text-muted)]">Level {{ $student->level }}</td>
                            <td class="py-4 px-6">
                                @if($student->faceProfile && $student->faceProfile->samples_count > 0)
                                    <span class="bg-[#DDF8EC] text-[#16A779] text-xs font-bold px-3 py-1 rounded-full">
                                        Enrolled ({{ $student->faceProfile->samples_count }})
                                    </span>
                                @else
                                    <span class="bg-[#FFE8EA] text-[#E96B75] text-xs font-bold px-3 py-1 rounded-full">
                                        Unregistered
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-6 flex items-center justify-center gap-2">
                                <a href="{{ route('students.show', $student) }}" style="display: inline-flex; align-items: center; gap: 4px; background-color: #E8F0FF; color: #5267E8; padding: 6px 12px; border-radius: 8px; font-weight: bold; font-size: 12px; text-decoration: none;">
                                    <i data-lucide="eye" style="width: 14px; height: 14px;"></i> View
                                </a>
                                <form action="{{ route('students.destroy', $student) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من حذف الطالب وكل صوره؟');" style="display: inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="display: inline-flex; align-items: center; gap: 4px; background-color: #FFE8EA; color: #E96B75; padding: 6px 12px; border-radius: 8px; font-weight: bold; font-size: 12px; border: 1px solid #E96B75; cursor: pointer;">
                                        <i data-lucide="trash-2" style="width: 14px; height: 14px;"></i> Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-8 text-[var(--text-muted)] text-sm">
                                No students found.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($students->hasPages())
                <div class="p-4 border-t border-[var(--border-color)]">
                    {{ $students->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
