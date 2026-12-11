<x-app-layout>
    <div class="space-y-6">

        <!-- Header -->
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold text-[var(--text-main)]">Security Center</h1>
                <p class="text-sm text-[var(--text-muted)]">Monitor AI status and security events</p>
            </div>
        </div>

        <!-- AI Status Card -->
        <div class="glass-card p-6 flex items-center justify-between">
            <div class="flex items-center gap-4">
                <div class="p-3 rounded-xl {{ $aiStatus === 'Online' ? 'bg-[#DDF8EC] text-[#16A779]' : 'bg-[#FFE8EA] text-[#E96B75]' }}">
                    <i data-lucide="server" class="w-8 h-8"></i>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-[var(--text-main)]">AI Engine Status</h3>
                    <p class="text-sm text-[var(--text-muted)]">FastAPI Recognition Server (Port 8001)</p>
                </div>
            </div>
            <div class="px-4 py-2 rounded-full font-bold text-sm {{ $aiStatus === 'Online' ? 'bg-[#DDF8EC] text-[#16A779]' : 'bg-[#FFE8EA] text-[#E96B75]' }}">
                {{ $aiStatus }}
            </div>
        </div>

        <!-- Unknown Faces Logs -->
        <div class="glass-card p-6">
            <h3 class="text-lg font-bold text-[var(--text-main)] mb-4 flex items-center gap-2">
                <i data-lucide="shield-alert" class="w-5 h-5 text-[#E96B75]"></i>
                Recent Unknown Faces
            </h3>
            <div class="overflow-x-auto">
                <table class="w-full text-right border-collapse">
                    <thead>
                        <tr class="bg-gray-50 border-b border-[var(--border-color)] text-[var(--text-muted)] text-sm">
                            <th class="py-3 px-4 font-medium">Time</th>
                            <th class="py-3 px-4 font-medium">Lecture ID</th>
                            <th class="py-3 px-4 font-medium">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($unknownLogs as $log)
                        <tr class="border-b border-[var(--border-color)] hover:bg-gray-50 transition-colors">
                            <td class="py-4 px-4 text-[var(--text-muted)] text-sm font-mono">{{ $log->created_at }}</td>
                            <td class="py-4 px-4 text-[var(--text-muted)] text-sm">#{{ $log->lecture_id }}</td>
                            <td class="py-4 px-4">
                                <span class="px-3 py-1 text-xs font-bold rounded-full bg-[#FFE8EA] text-[#E96B75]">
                                    UNKNOWN
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="text-center py-8 text-[var(--text-muted)] text-sm">
                                No unknown face events logged.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
