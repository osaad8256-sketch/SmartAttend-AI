<x-app-layout>
    <div class="max-w-4xl mx-auto space-y-6">
        <div class="flex items-center gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-[var(--text-main)]">System Settings</h1>
                <p class="text-sm text-[var(--text-muted)]">Manage application preferences</p>
            </div>
        </div>

        <div class="glass-card p-8">
            <h3 class="text-lg font-bold text-[var(--text-main)] mb-4 border-b border-[var(--border-color)] pb-2">AI Engine Configuration</h3>
            <div class="space-y-4">
                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-xl border border-[var(--border-color)]">
                    <div>
                        <p class="font-semibold text-[var(--text-main)]">FastAPI Server URL</p>
                        <p class="text-sm text-[var(--text-muted)]">http://127.0.0.1:8001</p>
                    </div>
                    <span class="bg-[#DDF8EC] text-[#16A779] text-xs font-bold px-3 py-1 rounded-full">Connected</span>
                </div>
                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-xl border border-[var(--border-color)]">
                    <div>
                        <p class="font-semibold text-[var(--text-main)]">Recognition Threshold</p>
                        <p class="text-sm text-[var(--text-muted)]">80.0 (Distance)</p>
                    </div>
                    <span class="bg-[#E8F0FF] text-[#5267E8] text-xs font-bold px-3 py-1 rounded-full">Default</span>
                </div>
            </div>
        </div>

        <div class="glass-card p-8">
            <h3 class="text-lg font-bold text-[var(--text-main)] mb-4 border-b border-[var(--border-color)] pb-2">Attendance Settings</h3>
            <div class="space-y-4">
                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-xl border border-[var(--border-color)]">
                    <div>
                        <p class="font-semibold text-[var(--text-main)]">Late After (Minutes)</p>
                        <p class="text-sm text-[var(--text-muted)]">15 minutes</p>
                    </div>
                    <span class="bg-[#E8F0FF] text-[#5267E8] text-xs font-bold px-3 py-1 rounded-full">Default</span>
                </div>
                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-xl border border-[var(--border-color)]">
                    <div>
                        <p class="font-semibold text-[var(--text-main)]">Duplicate Prevention</p>
                        <p class="text-sm text-[var(--text-muted)]">Enabled</p>
                    </div>
                    <span class="bg-[#DDF8EC] text-[#16A779] text-xs font-bold px-3 py-1 rounded-full">Active</span>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
