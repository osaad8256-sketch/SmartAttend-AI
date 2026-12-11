<x-app-layout>
    <div class="space-y-6">

        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold text-[var(--text-main)]">Face Enrollment</h1>
                <p class="text-sm text-[var(--text-muted)]">Register student biometric data</p>
            </div>
            <button id="trainBtn" class="bg-[#8B6CE8] hover:bg-[#7957d5] text-white font-bold py-2 px-4 rounded-xl shadow-sm transition-all flex items-center gap-2">
                <i data-lucide="cpu" class="w-5 h-5"></i>
                Train AI Model
            </button>
        </div>

        @if(session('success'))
            <div class="bg-[#DDF8EC] border border-[#16A779]/20 text-[#16A779] p-4 rounded-xl text-sm font-medium">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="bg-[#FFE8EA] border border-[#E96B75]/20 text-[#E96B75] p-4 rounded-xl text-sm font-medium">{{ session('error') }}</div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            <div class="md:col-span-2 glass-card p-6">
                <h3 class="text-lg font-bold text-[var(--text-main)] mb-4 flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-[#E96B75] animate-pulse"></span> Live Camera Feed
                </h3>

                <div class="relative bg-gray-900 rounded-xl overflow-hidden aspect-video mb-4 border border-[var(--border-color)] shadow-inner">
                    <video id="video" autoplay playsinline class="w-full h-full object-cover transform scale-x-[-1]"></video>
                    <canvas id="canvas" class="hidden"></canvas>
                    <div id="statusMessage" class="absolute top-4 left-4 right-4 hidden text-center font-bold text-white p-3 rounded-xl shadow-lg z-20 backdrop-blur-md camera-overlay-text"></div>
                </div>

                <div class="flex gap-4 items-end">
                    <div class="flex-1">
                        <label class="block text-[var(--text-muted)] font-medium text-sm mb-2">Select Target Student</label>
                        <select id="studentSelect" class="w-full bg-gray-50 border border-[var(--border-color)] rounded-xl px-4 py-2.5 text-[var(--text-main)] focus:outline-none focus:border-[var(--primary)]">
                            <option value="">-- Select Student --</option>
                            @foreach($students as $student)
                                <option value="{{ $student->id }}">
                                    {{ $student->user->name }} ({{ $student->university_id }}) -
                                    Samples: {{ $student->faceProfile->samples_count ?? 0 }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <button id="captureBtn" class="bg-[#5267E8] hover:bg-[#4356d1] text-white font-bold py-2.5 px-6 rounded-xl shadow-sm transition-all">
                        Capture & Enroll
                    </button>
                </div>
            </div>

            <div class="glass-card p-6 flex flex-col justify-between">
                <div>
                    <h3 class="text-lg font-bold text-[var(--text-main)] mb-4">Upload Image</h3>
                    <p class="text-sm text-[var(--text-muted)] mb-4">Upload a clear photo for enrollment.</p>

                    <form action="" method="POST" enctype="multipart/form-data" id="uploadForm">
                        @csrf
                        <div class="mb-4">
                            <label class="block text-[var(--text-muted)] font-medium text-sm mb-2">Select Student</label>
                            <select id="uploadStudentSelect" name="student_id" class="w-full bg-gray-50 border border-[var(--border-color)] rounded-xl px-4 py-2.5 text-[var(--text-main)] focus:outline-none focus:border-[var(--primary)]" required>
                                <option value="">-- Select Student --</option>
                                @foreach($students as $student)
                                    <option value="{{ $student->id }}">{{ $student->user->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-4">
                            <label class="block text-[var(--text-muted)] font-medium text-sm mb-2">Image File</label>
                            <input type="file" name="image_file" accept="image/*" class="w-full bg-gray-50 border border-[var(--border-color)] rounded-xl px-4 py-2 text-[var(--text-main)] text-sm file:mr-4 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-[#E8F0FF] file:text-[#5267E8] hover:file:bg-[#d1e0ff]" required>
                        </div>
                        <button type="submit" class="w-full bg-[#16A779] hover:bg-[#129266] text-white font-bold py-2.5 px-6 rounded-xl shadow-sm transition-all">
                            Upload Image
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="glass-card p-6 mt-6">
            <h3 class="text-lg font-bold text-[var(--text-main)] mb-4 flex items-center gap-2">
                <i data-lucide="database" class="w-5 h-5 text-[#5267E8]"></i>
                Enrollment Status Matrix
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($students as $student)
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-xl border border-[var(--border-color)]">
                    <div>
                        <p class="font-semibold text-[var(--text-main)]">{{ $student->user->name }}</p>
                        <p class="text-xs text-[var(--text-muted)] font-mono">{{ $student->university_id }}</p>
                    </div>
                    <div>
                        @if($student->faceProfile && $student->faceProfile->samples_count > 0)
                            <span class="bg-[#DDF8EC] text-[#16A779] text-xs font-bold px-3 py-1 rounded-full">{{ $student->faceProfile->samples_count }} SAMPLES</span>
                        @else
                            <span class="bg-[#FFE8EA] text-[#E96B75] text-xs font-bold px-3 py-1 rounded-full">UNREGISTERED</span>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const video = document.getElementById('video');
            const canvas = document.getElementById('canvas');
            const captureBtn = document.getElementById('captureBtn');
            const trainBtn = document.getElementById('trainBtn');
            const studentSelect = document.getElementById('studentSelect');
            const statusMessage = document.getElementById('statusMessage');
            const uploadForm = document.getElementById('uploadForm');
            const uploadStudentSelect = document.getElementById('uploadStudentSelect');

            if (navigator.mediaDevices && navigator.mediaDevices.getUserMedia) {
                navigator.mediaDevices.getUserMedia({ video: true })
                    .then(stream => { video.srcObject = stream; })
                    .catch(error => { showStatus('Camera Error: ' + error.message, 'error'); });
            }

            function showStatus(msg, type) {
                statusMessage.textContent = msg;
                statusMessage.className = 'absolute top-4 left-4 right-4 text-center font-bold text-white p-3 rounded-xl shadow-lg z-20 backdrop-blur-md camera-overlay-text ' +
                    (type === 'success' ? 'bg-[#16A779]/90 border border-[#16A779]' : 'bg-[#E96B75]/90 border border-[#E96B75]');
                statusMessage.classList.remove('hidden');
                setTimeout(() => statusMessage.classList.add('hidden'), 4000);
            }

            captureBtn.addEventListener('click', async function() {
                const studentId = studentSelect.value;
                if (!studentId) return showStatus('Please select a student', 'error');
                if (video.videoWidth === 0) return showStatus('Camera not ready', 'error');

                canvas.width = video.videoWidth;
                canvas.height = video.videoHeight;
                canvas.getContext('2d').drawImage(video, 0, 0);

                canvas.toBlob(async function(blob) {
                    let formData = new FormData();
                    formData.append('image', blob, 'capture.jpg');
                    formData.append('_token', '{{ csrf_token() }}');

                    captureBtn.disabled = true;
                    captureBtn.textContent = 'Processing...';

                    try {
                        const response = await fetch(`/face-enrollment/${studentId}`, {
                            method: 'POST',
                            body: formData,
                            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
                        });
                        const data = await response.json();
                        if (response.ok) {
                            showStatus(data.success, 'success');
                            setTimeout(() => window.location.reload(), 1500);
                        } else {
                            showStatus(data.error || 'Error', 'error');
                        }
                    } catch (error) {
                        showStatus('Connection Error', 'error');
                    } finally {
                        captureBtn.disabled = false;
                        captureBtn.textContent = 'Capture & Enroll';
                    }
                }, 'image/jpeg');
            });

            trainBtn.addEventListener('click', async function() {
                if (!confirm('Start AI model training?')) return;
                trainBtn.disabled = true;
                trainBtn.innerHTML = 'Training...';
                try {
                    const response = await fetch(`/face-train`, {
                        method: 'POST',
                        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Content-Type': 'application/json' }
                    });
                    const data = await response.json();
                    if (response.ok) showStatus('AI Model Trained Successfully!', 'success');
                    else showStatus(data.detail || data.error || 'Training Failed', 'error');
                } catch (error) {
                    showStatus('Connection Error', 'error');
                } finally {
                    trainBtn.disabled = false;
                    trainBtn.innerHTML = '<i data-lucide="cpu" class="w-5 h-5"></i> Train AI Model';
                    lucide.createIcons();
                }
            });

            uploadStudentSelect.addEventListener('change', function() {
                if (this.value) uploadForm.action = `/face-upload/${this.value}`;
            });
        });
    </script>
    @endpush
</x-app-layout>
