<x-app-layout>
    <div class="space-y-6">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold text-[var(--text-main)]">Reports & Export</h1>
                <p class="text-sm text-[var(--text-muted)]">Export attendance records per lecture</p>
            </div>
        </div>

        <div class="glass-card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-right border-collapse">
                    <thead>
                        <tr class="bg-gray-50 border-b border-[var(--border-color)] text-[var(--text-muted)] text-sm">
                            <th class="py-4 px-6 font-medium">Course</th>
                            <th class="py-4 px-6 font-medium">Date</th>
                            <th class="py-4 px-6 font-medium">Attendance</th>
                            <th class="py-4 px-6 font-medium text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($lectures as $lecture)
                        <tr class="border-b border-[var(--border-color)] hover:bg-gray-50 transition-colors">
                            <td class="py-4 px-6 text-[var(--text-main)] font-semibold">{{ $lecture->course->name }}</td>
                            <td class="py-4 px-6 text-[var(--text-muted)] font-mono text-sm">{{ $lecture->lecture_date }}</td>
                            <td class="py-4 px-6 text-[var(--text-muted)]">{{ $lecture->attendance_count }} Records</td>
                            <td class="py-4 px-6 text-center">
                                <a href="{{ route('reports.export', $lecture) }}"
                                   style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; background-color: #16A779; color: #FFFFFF; font-weight: bold; font-size: 14px; padding: 8px 16px; border-radius: 8px; text-decoration: none; box-shadow: 0 2px 4px rgba(0,0,0,0.1);"
                                   onmouseover="this.style.backgroundColor='#129266'"
                                   onmouseout="this.style.backgroundColor='#16A779'">
                                    <i data-lucide="download" style="width: 16px; height: 16px;"></i>
                                    <span>Export Excel</span>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center py-8 text-[var(--text-muted)] text-sm">No lectures found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="mt-6">{{ $lectures->links() }}</div>
    </div>
</x-app-layout>
