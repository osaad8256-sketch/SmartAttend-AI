<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-2xl text-gray-800 leading-tight">
                {{ __('إدارة المحاضرات') }}
            </h2>
            <a href="{{ route('lectures.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg shadow-md transition-all">
                + إضافة محاضرة جديدة
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded shadow-sm">
                    <p>{{ session('success') }}</p>
                </div>
            @endif
            @if(session('error'))
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded shadow-sm">
                    <p>{{ session('error') }}</p>
                </div>
            @endif

            <div class="bg-white rounded-xl shadow-md overflow-hidden">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 border-b">
                            <th class="py-3 px-6 text-gray-600 font-bold">المادة</th>
                            <th class="py-3 px-6 text-gray-600 font-bold">التاريخ</th>
                            <th class="py-3 px-6 text-gray-600 font-bold">الوقت</th>
                            <th class="py-3 px-6 text-gray-600 font-bold">الحالة</th>
                            <th class="py-3 px-6 text-gray-600 font-bold">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($lectures as $lecture)
                        <tr class="border-b hover:bg-gray-50 transition-colors">
                            <td class="py-4 px-6 font-semibold text-gray-800">{{ $lecture->course->name }}</td>
                            <td class="py-4 px-6 text-gray-600">{{ $lecture->lecture_date }}</td>
                            <td class="py-4 px-6 text-gray-600">{{ $lecture->start_time }} - {{ $lecture->end_time }}</td>
                            <td class="py-4 px-6">
                                @if($lecture->status === 'scheduled')
                                    <span class="px-3 py-1 text-xs font-bold rounded-full bg-blue-100 text-blue-800">مجدولة</span>
                                @elseif($lecture->status === 'active')
                                    <span class="px-3 py-1 text-xs font-bold rounded-full bg-green-100 text-green-800">نشطة</span>
                                @else
                                    <span class="px-3 py-1 text-xs font-bold rounded-full bg-gray-100 text-gray-800">مغلقة</span>
                                @endif
                            </td>
                            <td class="py-4 px-6">
                                <a href="{{ route('lectures.show', $lecture) }}" class="text-indigo-600 hover:text-indigo-900 font-bold">عرض</a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-8 text-gray-500">لا توجد محاضرات مضافة حالياً.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-6">
                {{ $lectures->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
