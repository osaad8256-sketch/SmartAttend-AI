<x-app-layout>
    <div class="max-w-2xl mx-auto space-y-6">
        <div class="flex items-center gap-4 mb-6">
            <a href="{{ route('lectures.index') }}" class="text-gray-400 hover:text-[var(--primary)] transition-colors bg-white p-2 rounded-lg shadow-sm">
                <i data-lucide="arrow-right" class="w-5 h-5"></i>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-[var(--text-main)]">Add New Lecture</h1>
                <p class="text-sm text-[var(--text-muted)]">Schedule a new lecture session</p>
            </div>
        </div>

        <div class="glass-card p-8">
            @if($errors->any())
                <div class="bg-[#FFE8EA] border border-[#E96B75]/20 text-[#E96B75] p-4 mb-6 rounded-xl text-sm">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error) <li>{{ $error }}</li> @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('lectures.store') }}" method="POST" class="space-y-6">
                @csrf
                <div>
                    <label class="block text-[var(--text-main)] font-medium mb-2 text-sm">Select Course</label>
                    <select name="course_id" class="w-full bg-gray-50 border border-[var(--border-color)] rounded-xl px-4 py-2.5 text-[var(--text-main)] focus:outline-none focus:border-[var(--primary)] focus:ring-1 focus:ring-[var(--primary)] transition-all" required>
                        <option value="">-- Select Course --</option>
                        @foreach($courses as $course)
                            <option value="{{ $course->id }}">{{ $course->name }} ({{ $course->course_code }})</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-[var(--text-main)] font-medium mb-2 text-sm">Lecture Date</label>
                    <input type="date" name="lecture_date" value="{{ old('lecture_date') }}" class="w-full bg-gray-50 border border-[var(--border-color)] rounded-xl px-4 py-2.5 text-[var(--text-main)] focus:outline-none focus:border-[var(--primary)] focus:ring-1 focus:ring-[var(--primary)] transition-all" required>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[var(--text-main)] font-medium mb-2 text-sm">Start Time</label>
                        <input type="time" name="start_time" value="{{ old('start_time') }}" class="w-full bg-gray-50 border border-[var(--border-color)] rounded-xl px-4 py-2.5 text-[var(--text-main)] focus:outline-none focus:border-[var(--primary)] focus:ring-1 focus:ring-[var(--primary)] transition-all" required>
                    </div>
                    <div>
                        <label class="block text-[var(--text-main)] font-medium mb-2 text-sm">End Time</label>
                        <input type="time" name="end_time" value="{{ old('end_time') }}" class="w-full bg-gray-50 border border-[var(--border-color)] rounded-xl px-4 py-2.5 text-[var(--text-main)] focus:outline-none focus:border-[var(--primary)] focus:ring-1 focus:ring-[var(--primary)] transition-all" required>
                    </div>
                </div>

                <div class="flex justify-end gap-4 pt-4 border-t border-[var(--border-color)]">
                    <a href="{{ route('lectures.index') }}" class="px-6 py-2.5 rounded-xl text-[var(--text-muted)] hover:bg-gray-100 transition-colors font-medium">Cancel</a>
                    <button type="submit" class="bg-[#5267E8] hover:bg-[#4356d1] text-white font-bold py-2.5 px-6 rounded-xl shadow-sm transition-all">Save Lecture</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
