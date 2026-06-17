<x-app-layout>

    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-bold text-2xl text-transparent bg-clip-text bg-gradient-to-r from-indigo-600 to-violet-600 leading-tight outfit-font tracking-tight">
                Activity Logs
            </h2>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="glass-panel rounded-3xl overflow-hidden mt-6">
                <table class="min-w-full divide-y divide-gray-100">
                    <thead class="bg-white/50 backdrop-blur-md">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-wider outfit-font">Waktu</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-wider outfit-font">User / Admin</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-wider outfit-font">Aksi</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-wider outfit-font">Tipe Data</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50/50 relative">
                        @foreach($logs as $log)
                            <tr class="table-row-hover">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $log->created_at->format('d M Y H:i:s') }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900">{{ $log->user ? $log->user->name : 'System/Unknown' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    @if($log->action === 'created')
                                        <span class="px-3 py-1 bg-emerald-100 text-emerald-700 rounded-lg text-xs font-bold shadow-sm">Created</span>
                                    @elseif($log->action === 'updated')
                                        <span class="px-3 py-1 bg-amber-100 text-amber-700 rounded-lg text-xs font-bold shadow-sm">Updated</span>
                                    @elseif($log->action === 'deleted')
                                        <span class="px-3 py-1 bg-rose-100 text-rose-700 rounded-lg text-xs font-bold shadow-sm">Deleted</span>
                                    @else
                                        <span class="px-3 py-1 bg-gray-100 text-gray-700 rounded-lg text-xs font-bold shadow-sm">{{ ucfirst($log->action) }}</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-500">
                                    <span class="font-bold text-indigo-600">{{ class_basename($log->subject_type) }}</span> 
                                    <span class="text-xs text-gray-400">ID: {{ $log->subject_id }}</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="p-4 border-t border-gray-100">
                    {{ $logs->links() }}
                </div>
            </div>
            @if($logs->isEmpty())
                <div class="text-center py-12">
                    <svg class="mx-auto h-12 w-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-gray-900">Belum ada Log Aktivitas</h3>
                    <p class="mt-1 text-sm text-gray-500">Sistem akan secara otomatis mencatat saat ada data yang ditambah, diubah, atau dihapus.</p>
                </div>
            @endif
        </div>
    </div>

</x-app-layout>
