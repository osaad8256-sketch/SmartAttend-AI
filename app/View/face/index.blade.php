<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-2xl text-gray-800 leading-tight">
                {{ __('تسجيل الوجوه (Face Enrollment)') }}
            </h2>
            <button id="trainBtn" class="bg-purple-600 hover:bg-purple-700 text-white font-bold py-2 px-4 rounded-lg shadow-md transition-all flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
                تدريب النموذج الآن
            </button>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-3 gap-8">

            <!-- قسم الكاميرا -->
            <div class="md:col-span-2 bg-white rounded-xl shadow-lg overflow-hidden">
                <div class="p-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-4">كاميرا التسجيل</h3>

                    <!-- فيديو الكاميرا -->
                    <div class="relative bg-gray-900 rounded-lg overflow-hidden aspect-video mb-4">
                        <video id="video" autoplay playsinline class="w-full h-full object-cover"></video>
                        <canvas id="canvas" class="hidden"></canvas>

                        <!-- رسالة النجاح/الخطأ -->
                        <div id="statusMessage" class="absolute top-4 left-4 right-4 hidden text-center font-bold text-white p-2 rounded shadow-lg"></div>
                    </div>

                    <div class="flex gap-4 items-end">
                        <div class="flex-1">
                            <label class="block text-gray-700 font-bold mb-2">اختر الطالب</label>
                            <select id="studentSelect" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none">
                                <option value="">-- اختر طالب --</option>
                                @foreach($students as $student)
                                    <option value="{{ $student->id }}">
                                        {{ $student->user->name }} ({{ $student->university_id }}) -
                                        صور: {{ $student->faceProfile->samples_count ?? 0 }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <button id="captureBtn" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-6 rounded-lg shadow-md transition-all">
                            التقاط وتسجيل
                        </button>
                    </div>
                </div>
            </div>

            <!-- قسم الإحصائيات -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4">حالة التسجيل</h3>
                <div class="space-y-4">
                    @foreach($students as $student)
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg border border-gray-100">
                        <div>
                            <p class="font-semibold text-gray-800">{{ $student->user->name }}</p>
                            <p class="text-xs text-gray-500">{{ $student->university_id }}</p>
                        </div>
                        <div class="text-right">
                            @if($student->faceProfile && $student->faceProfile->samples_count > 0)
                                <span class="bg-green-100 text-green-800 text-xs font-bold px-2 py-1 rounded-full">
                                    {{ $student->faceProfile->samples_count }} صور
                                </span>
                            @else
                                <span class="bg-red-100 text-red-800 text-xs font-bold px-2 py-1 rounded-full">
                                    غير مسجل
                                </span>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

        </div>
    </div>

    <!-- سكريبت الكاميرا والاتصال -->
    @push('scripts')
    <script>
        const video = document.getElementById('video');
        const canvas = document.getElementById('canvas');
        const captureBtn = document.getElementById('captureBtn');
        const trainBtn = document.getElementById('trainBtn');
        const studentSelect = document.getElementById('studentSelect');
        const statusMessage = document.getElementById('statusMessage');

        // تشغيل الكاميرا
        if (navigator.mediaDevices && navigator.mediaDevices.getUserMedia) {
            navigator.mediaDevices.getUserMedia({ video: true })
                .then(function (stream) {
                    video.srcObject = stream;
                })
                .catch(function (error) {
                    showStatus('لا يمكن الوصول للكاميرا: ' + error.message, 'error');
                });
        }

        // دالة إظهار الرسائل
        function showStatus(msg, type) {
            statusMessage.textContent = msg;
            statusMessage.className = 'absolute top-4 left-4 right-4 text-center font-bold text-white p-3 rounded shadow-lg ' +
                (type === 'success' ? 'bg-green-600' : 'bg-red-600');
            statusMessage.classList.remove('hidden');
            setTimeout(() => statusMessage.classList.add('hidden'), 4000);
        }

        // التقاط الصورة وإرسالها
        captureBtn.addEventListener('click', async function() {
            const studentId = studentSelect.value;
            if (!studentId) {
                showStatus('الرجاء اختيار الطالب أولاً', 'error');
                return;
            }

            // رسم الصورة على الـ Canvas
            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;
            canvas.getContext('2d').drawImage(video, 0, 0);

            // تحويل الصورة لـ Blob
            canvas.toBlob(async function(blob) {
                let formData = new FormData();
                formData.append('image', blob, 'capture.jpg');
                formData.append('_token', '{{ csrf_token() }}');

                captureBtn.disabled = true;
                captureBtn.textContent = 'جاري التسجيل...';

                try {
                    const response = await fetch(`/face-enrollment/${studentId}`, {
                        method: 'POST',
                        body: formData,
                        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
                    });

                    const data = await response.json();

                    if (response.ok) {
                        showStatus(data.success, 'success');
                        setTimeout(() => window.location.reload(), 1500); // تحديث الصفحة
                    } else {
                        showStatus(data.error || 'حدث خطأ', 'error');
                    }
                } catch (error) {
                    showStatus('خطأ في الاتصال: ' + error.message, 'error');
                } finally {
                    captureBtn.disabled = false;
                    captureBtn.textContent = 'التقاط وتسجيل';
                }
            }, 'image/jpeg');
        });

        // زر تدريب النموذج
        trainBtn.addEventListener('click', async function() {
            if (!confirm('هل أنت متأكد من تدريب النموذج الآن؟ (هيتم استخدام كل الصور المسجلة)')) return;

            trainBtn.disabled = true;
            trainBtn.innerHTML = 'جاري التدريب...';

            try {
                const response = await fetch(`/face-train`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json'
                    }
                });

                const data = await response.json();

                if (response.ok) {
                    showStatus('تم تدريب النموذج بنجاح!', 'success');
                } else {
                    showStatus(data.detail || data.error || 'فشل التدريب', 'error');
                }
            } catch (error) {
                showStatus('خطأ في الاتصال: ' + error.message, 'error');
            } finally {
                trainBtn.disabled = false;
                trainBtn.innerHTML = 'تدريب النموذج الآن';
            }
        });
    </script>
    @endpush
</x-app-layout>
