<x-app-layout>
    <div class="space-y-6">

        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold text-[var(--text-main)]">Lectures Management</h1>
                <p class="text-sm text-[var(--text-muted)]">Schedule and manage course lectures</p>
            </div>
            <a href="{{ route('lectures.create') }}"
               style="display: inline-flex; align-items: center; gap: 8px; background-color: #5267E8; color: #FFFFFF; font-weight: bold; padding: 10px 20px; border-radius: 12px; text-decoration: none; box-shadow: 0 4px 6px rgba(82, 103, 232, 0.3);"
               onmouseover="this.style.backgroundColor='#4356d1'"
               onmouseout="this.style.backgroundColor='#5267E8'">
                <i data-lucide="plus" style="width: 20px; height: 20px;"></i>
                Add Lecture
            </a>
        </div>

        @if(session('success'))
            <div class="bg-[#DDF8EC] border border-[#16A779]/20 text-[#16A779] p-4 rounded-xl text-sm font-medium">{{ session('success') }}</div>
        @endif

        <div class="glass-card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-right border-collapse">
                    <thead>
                        <tr class="bg-gray-50 border-b border-[var(--border-color)] text-[var(--text-muted)] text-sm">
                            <th class="py-4 px-6 font-medium">Course</th>
                            <th class="py-4 px-6 font-medium">Date</th>
                            <th class="py-4 px-6 font-medium">Time</th>
                            <th class="py-4 px-6 font-medium">Status</th>
                            <th class="py-4 px-6 font-medium text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($lectures as $lecture)
                        <tr class="border-b border-[var(--border-color)] hover:bg-gray-50 transition-colors">
                            <td class="py-4 px-6 text-[var(--text-main)] font-semibold">{{ $lecture->course->name }}</td>
                            <td class="py-4 px-6 text-[var(--text-muted)] font-mono text-sm">{{ $lecture->lecture_date }}</td>
                            <td class="py-4 px-6 text-[var(--text-muted)] font-mono text-sm">{{ $lecture->start_time }} - {{ $lecture->end_time }}</td>
                            <td class="py-4 px-6">
                                @if($lecture->status === 'scheduled')
                                    <span class="bg-[#E8F0FF] text-[#5267E8] text-xs font-bold px-3 py-1 rounded-full">Scheduled</span>
                                @elseif($lecture->status === 'active')
                                    <span class="bg-[#DDF8EC] text-[#16A779] text-xs font-bold px-3 py-1 rounded-full">Active</span>
                                @else
                                    <span class="bg-gray-100 text-gray-500 text-xs font-bold px-3 py-1 rounded-full">Closed</span>
                                @endif
                            </td>
                            <td class="py-4 px-6 flex items-center justify-center gap-2">
                                <a href="{{ route('lectures.live', $lecture) }}" style="display: inline-flex; align-items: center; gap: 4px; background-color: #E8F0FF; color: #5267E8; padding: 6px 12px; border-radius: 8px; font-weight: bold; font-size: 12px; text-decoration: none;">
                                    <i data-lucide="video" style="width: 14px; height: 14px;"></i> Start AI
                                </a>
                                <form action="{{ route('lectures.destroy', $lecture) }}" method="POST" onsubmit="return confirm('حذف المحاضرة دي؟');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="background-color: #FFE8EA; color: #E96B75; padding: 6px 12px; border-radius: 8px; font-weight: bold; font-size: 12px; border: 1px solid #E96B75; cursor: pointer;">
                                        <i data-lucide="trash-2" style="width: 14px; height: 14px; display: inline;"></i> حذف
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-8 text-[var(--text-muted)] text-sm">No lectures found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="mt-6">{{ $lectures->links() }}</div>
    </div>
</x-app-layout>
