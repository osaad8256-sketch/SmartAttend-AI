<x-app-layout>
    <div class="space-y-6">

        <!-- Header -->
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold text-[var(--text-main)] flex items-center gap-2">
                    <i data-lucide="video" class="w-6 h-6 text-[#5267E8]"></i>
                    Live AI Attendance
                </h1>
                <p class="text-sm text-[var(--text-muted)]">Course: {{ $lecture->course->name }}</p>
            </div>
            <div class="flex items-center gap-2 text-sm font-medium text-[#16A779] bg-[#DDF8EC] px-4 py-2 rounded-full">
                <span class="relative flex h-2 w-2">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-[#16A779] opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-[#16A779]"></span>
                </span>
                Recognition Active
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <!-- Camera Area -->
            <div class="lg:col-span-2 glass-card p-4">
                <div class="relative bg-gray-900 rounded-xl overflow-hidden aspect-video shadow-inner">
                    <video id="video" autoplay playsinline class="w-full h-full object-cover transform scale-x-[-1]"></video>
                    <canvas id="canvas" class="hidden"></canvas>

                    <!-- Status Overlay -->
                    <div id="statusOverlay" class="absolute bottom-6 left-6 right-6 text-center text-white font-bold p-4 rounded-xl shadow-2xl hidden backdrop-blur-md z-20 camera-overlay-text"></div>
                </div>
            </div>

            <!-- Live Attendance List -->
            <div class="glass-card p-6 flex flex-col h-[70vh]">
                <h3 class="text-lg font-bold text-[var(--text-main)] mb-4 border-b border-[var(--border-color)] pb-3 flex items-center gap-2">
                    <i data-lucide="users" class="w-5 h-5 text-[#5267E8]"></i>
                    Recognized Students
                </h3>
                <div id="attendanceList" class="space-y-3 overflow-y-auto flex-1 pr-2 custom-scrollbar">
                    <p class="text-[var(--text-muted)] text-center mt-10 text-sm" id="emptyState">Waiting for AI recognition...</p>
                </div>
            </div>

        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const video = document.getElementById('video');
            const canvas = document.getElementById('canvas');
            const statusOverlay = document.getElementById('statusOverlay');
            const attendanceList = document.getElementById('attendanceList');
            const emptyState = document.getElementById('emptyState');
            const lectureId = {{ $lecture->id }};
            const csrfToken = '{{ csrf_token() }}';

            let isProcessing = false;

            if (navigator.mediaDevices && navigator.mediaDevices.getUserMedia) {
                navigator.mediaDevices.getUserMedia({ video: { width: 640, height: 480 } })
                    .then(stream => { video.srcObject = stream; })
                    .catch(error => { showOverlay('Camera Access Denied', 'error'); });
            }

            function showOverlay(msg, type) {
                statusOverlay.textContent = msg;
                statusOverlay.className = 'absolute bottom-6 left-6 right-6 text-center font-bold p-4 rounded-xl shadow-2xl backdrop-blur-md z-20 camera-overlay-text ' +
                    (type === 'success' ? 'bg-[#16A779]/90 border border-[#16A779]' :
                    (type === 'warning' ? 'bg-[#F2A93B]/90 border border-[#F2A93B]' :
                    'bg-[#E96B75]/90 border border-[#E96B75]'));
                statusOverlay.classList.remove('hidden');
                setTimeout(() => statusOverlay.classList.add('hidden'), 3000);
            }

            function addAttendanceCard(name, uniId) {
                if (emptyState) emptyState.remove();

                const card = document.createElement('div');
                card.className = 'bg-white p-4 rounded-xl flex items-center justify-between border border-[var(--border-color)] shadow-sm animate-fade-in';
                card.innerHTML = `
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-[#E8F0FF] text-[#5267E8] flex items-center justify-center font-bold">
                            ${name.charAt(0)}
                        </div>
                        <div>
                            <p class="text-[var(--text-main)] font-bold text-sm">${name}</p>
                            <p class="text-[var(--text-muted)] text-xs font-mono">${uniId}</p>
                        </div>
                    </div>
                    <i data-lucide="check-circle" class="w-6 h-6 text-[#16A779]"></i>
                `;
                attendanceList.prepend(card);
                lucide.createIcons();
            }

            async function captureAndRecognize() {
                if (isProcessing || video.videoWidth === 0) return;

                isProcessing = true;
                canvas.width = video.videoWidth;
                canvas.height = video.videoHeight;
                canvas.getContext('2d').drawImage(video, 0, 0);

                canvas.toBlob(async (blob) => {
                    let formData = new FormData();
                    formData.append('image', blob, 'frame.jpg');
                    formData.append('_token', csrfToken);

                    try {
                        const response = await fetch(`/lectures/${lectureId}/recognize`, {
                            method: 'POST',
                            body: formData,
                            headers: { 'X-CSRF-TOKEN': csrfToken }
                        });

                        const data = await response.json();

                        if (data.status === 'attended') {
                            showOverlay(`Access Granted: ${data.student_name}`, 'success');
                            addAttendanceCard(data.student_name, data.university_id);
                        } else if (data.status === 'already_attended') {
                            showOverlay(`${data.student_name} already logged`, 'warning');
                        } else if (data.status === 'unknown') {
                            showOverlay('Unknown Identity', 'error');
                        } else if (data.error) {
                            showOverlay('AI Connection Error', 'error');
                        }
                    } catch (error) {
                        console.error('Connection Error:', error);
                    } finally {
                        setTimeout(() => { isProcessing = false; }, 2500);
                    }
                }, 'image/jpeg');
            }

            setInterval(captureAndRecognize, 3000);
        });
    </script>
    @endpush

    <style>
        .custom-scrollbar::-webkit-scrollbar { width: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: #F7F8FC; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #D1D5DB; border-radius: 4px; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(-10px); } to { opacity: 1; transform: translateY(0); } }
        .animate-fade-in { animation: fadeIn 0.3s ease-out; }
    </style>
</x-app-layout>
