<x-app-layout>
    <div class="max-w-3xl mx-auto space-y-6">

        <div class="flex items-center gap-4 mb-6">
            <a href="{{ route('students.index') }}" class="text-gray-400 hover:text-[var(--primary)] transition-colors bg-white p-2 rounded-lg shadow-sm">
                <i data-lucide="arrow-right" class="w-5 h-5"></i>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-[var(--text-main)]">Add New Student</h1>
                <p class="text-sm text-[var(--text-muted)]">Register a new student in the biometric system</p>
            </div>
        </div>

        <div class="glass-card p-8">
            @if($errors->any())
                <div class="bg-[#FFE8EA] border border-[#E96B75]/20 text-[#E96B75] p-4 mb-6 rounded-xl text-sm">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($errors->all() as $error) <li>{{ $error }}</li> @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('students.store') }}" method="POST" class="space-y-6">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-[var(--text-main)] font-medium mb-2 text-sm">Full Name</label>
                        <input type="text" name="name" value="{{ old('name') }}" class="w-full bg-gray-50 border border-[var(--border-color)] rounded-xl px-4 py-2.5 text-[var(--text-main)] focus:outline-none focus:border-[var(--primary)] focus:ring-1 focus:ring-[var(--primary)] transition-all" placeholder="John Doe" required>
                    </div>
                    <div>
                        <label class="block text-[var(--text-main)] font-medium mb-2 text-sm">Email Address</label>
                        <input type="email" name="email" value="{{ old('email') }}" class="w-full bg-gray-50 border border-[var(--border-color)] rounded-xl px-4 py-2.5 text-[var(--text-main)] focus:outline-none focus:border-[var(--primary)] focus:ring-1 focus:ring-[var(--primary)] transition-all" placeholder="john@example.com" required>
                    </div>
                    <div>
                        <label class="block text-[var(--text-main)] font-medium mb-2 text-sm">University ID</label>
                        <input type="text" name="university_id" value="{{ old('university_id') }}" class="w-full bg-gray-50 border border-[var(--border-color)] rounded-xl px-4 py-2.5 text-[var(--text-main)] focus:outline-none focus:border-[var(--primary)] focus:ring-1 focus:ring-[var(--primary)] transition-all" placeholder="20240001" required>
                    </div>
                    <div>
                        <label class="block text-[var(--text-main)] font-medium mb-2 text-sm">Department</label>
                        <input type="text" name="department" value="{{ old('department') }}" class="w-full bg-gray-50 border border-[var(--border-color)] rounded-xl px-4 py-2.5 text-[var(--text-main)] focus:outline-none focus:border-[var(--primary)] focus:ring-1 focus:ring-[var(--primary)] transition-all" placeholder="Computer Science" required>
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-[var(--text-main)] font-medium mb-2 text-sm">Academic Level</label>
                        <select name="level" class="w-full bg-gray-50 border border-[var(--border-color)] rounded-xl px-4 py-2.5 text-[var(--text-main)] focus:outline-none focus:border-[var(--primary)] focus:ring-1 focus:ring-[var(--primary)] transition-all" required>
                            <option value="" disabled selected>Select Level</option>
                            <option value="1" {{ old('level') == '1' ? 'selected' : '' }}>Level 1</option>
                            <option value="2" {{ old('level') == '2' ? 'selected' : '' }}>Level 2</option>
                            <option value="3" {{ old('level') == '3' ? 'selected' : '' }}>Level 3</option>
                            <option value="4" {{ old('level') == '4' ? 'selected' : '' }}>Level 4</option>
                        </select>
                    </div>
                </div>

                <div class="flex justify-end gap-4 pt-4 border-t border-[var(--border-color)]">
                    <a href="{{ route('students.index') }}" class="px-6 py-2.5 rounded-xl text-[var(--text-muted)] hover:bg-gray-100 transition-colors font-medium">Cancel</a>
                    <button type="submit" class="bg-[#5267E8] hover:bg-[#4356d1] text-white font-bold py-2.5 px-6 rounded-xl shadow-sm transition-all">Save Student</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
