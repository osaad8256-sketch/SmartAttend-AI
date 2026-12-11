<x-app-layout>
    <div class="space-y-6">

        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold text-[var(--text-main)]">Courses Management</h1>
                <p class="text-sm text-[var(--text-muted)]">Manage academic courses and their assigned instructors</p>
            </div>
            <a href="{{ route('courses.create') }}"
               style="display: inline-flex; align-items: center; gap: 8px; background-color: #5267E8; color: #FFFFFF; font-weight: bold; padding: 10px 20px; border-radius: 12px; text-decoration: none; box-shadow: 0 4px 6px rgba(82, 103, 232, 0.3);"
               onmouseover="this.style.backgroundColor='#4356d1'"
               onmouseout="this.style.backgroundColor='#5267E8'">
                <i data-lucide="plus" style="width: 20px; height: 20px;"></i>
                Add Course
            </a>
        </div>

        @if(session('success'))
            <div class="bg-[#DDF8EC] border border-[#16A779]/20 text-[#16A779] p-4 rounded-xl text-sm font-medium">{{ session('success') }}</div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($courses as $course)
                <div class="glass-card p-6 relative overflow-hidden group hover:shadow-lg transition-all border-t-4 border-t-[#5267E8] flex flex-col justify-between">
                    <div>
                        <div class="flex justify-between items-start mb-4">
                            <span class="bg-[#E8F0FF] text-[#5267E8] text-xs font-bold px-3 py-1 rounded-full">{{ $course->course_code }}</span>
                            <i data-lucide="book" class="w-6 h-6 text-gray-300 group-hover:text-[#5267E8] transition-colors"></i>
                        </div>
                        <h3 class="text-xl font-bold text-[var(--text-main)] mb-2">{{ $course->name }}</h3>
                        <p class="text-[var(--text-muted)] text-sm mb-6 flex items-center gap-2">
                            <i data-lucide="user" class="w-4 h-4"></i> Dr. {{ $course->doctor->name ?? 'Unassigned' }}
                        </p>
                    </div>

                    <div class="border-t border-[var(--border-color)] pt-4 flex justify-between items-center mt-auto">
                        <span class="text-xs text-[var(--text-muted)] font-medium">{{ $course->lectures_count ?? 0 }} Lectures</span>
                        <div class="flex gap-2">
                            <form action="{{ route('courses.destroy', $course) }}" method="POST" onsubmit="return confirm('حذف المادة دي؟');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="background-color: #FFE8EA; color: #E96B75; padding: 6px 12px; border-radius: 8px; font-weight: bold; font-size: 12px; border: 1px solid #E96B75; cursor: pointer;">
                                    <i data-lucide="trash-2" style="width: 14px; height: 14px; display: inline;"></i> حذف
                                </button>
                            </form>
                            <a href="#" class="text-[#5267E8] hover:text-[#8B6CE8] text-sm font-bold flex items-center gap-1 transition-colors">Details <i data-lucide="arrow-left" class="w-4 h-4"></i></a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-3 glass-card p-12 text-center">
                    <i data-lucide="inbox" class="w-12 h-12 text-gray-300 mx-auto mb-4"></i>
                    <p class="text-[var(--text-muted)] text-lg">No courses found.</p>
                </div>
            @endforelse
        </div>
        <div class="mt-6">{{ $courses->links() }}</div>
    </div>
</x-app-layout>
