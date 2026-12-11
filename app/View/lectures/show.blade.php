<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-800 leading-tight">
            {{ __('تفاصيل المحاضرة') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                <div class="p-8 border-b border-gray-100">
                    <h3 class="text-2xl font-bold text-gray-900 mb-2">{{ $lecture->course->name }}</h3>
                    <p class="text-gray-500">التاريخ: {{ $lecture->lecture_date }} | الوقت: {{ $lecture->start_time }} - {{ $lecture->end_time }}</p>
                </div>
                <div class="p-8 text-center">
                    <div class="bg-gray-900 rounded-xl p-12 mb-6 border-4 border-dashed border-gray-700">
                        <svg class="w-16 h-16 text-gray-600 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                        <p class="text-gray-400 text-lg">كاميرا الـ AI هتشتغل هنا</p>
                        <p class="text-gray-600 text-sm mt-2">(قيد التطوير في المرحلة القادمة)</p>
                    </div>
                    <a href="{{ route('lectures.index') }}" class="text-indigo-600 font-semibold hover:underline">&larr; رجوع للمحاضرات</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
