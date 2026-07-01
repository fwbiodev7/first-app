<x-layout title="Dashboard">
    <div class="space-y-8">
        <div class="flex items-center justify-between">
            <div>
                <x-title level="h1" class="text-3xl">Dashboard</x-title>
                <p class="text-gray-600 mt-1">Visão geral do sistema</p>
            </div>
            <x-button variant="primary" size="md">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Novo
            </x-button>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach ($stats as $stat)
                <x-card variant="elevated" class="hover:shadow-md transition-shadow">
                    <x-slot name="header">
                        <div class="flex items-center justify-between">
                            <x-title level="h3" class="text-lg text-gray-500">{{ $stat['label'] }}</x-title>
                            <span class="text-3xl">{{ $stat['icon'] }}</span>
                        </div>
                    </x-slot>

                    <x-title level="p" class="text-3xl font-bold text-gray-900">{{ $stat['value'] }}</x-title>
                </x-card>
            @endforeach
        </div>

        <x-card variant="default">
            <x-slot name="header">
                <div class="flex items-center justify-between">
                    <x-title level="h2" class="text-xl">Atividade Recente</x-title>
                    <x-button variant="ghost" size="sm">Ver tudo</x-button>
                </div>
            </x-slot>

            <div class="space-y-4">
                @foreach ($recentActivity as $activity)
                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors">
                        <div class="flex items-center space-x-4">
                            <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center">
                                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="font-medium text-gray-900">{{ $activity['user'] }}</p>
                                <p class="text-sm text-gray-500">{{ $activity['action'] }}</p>
                            </div>
                        </div>
                        <span class="text-xs text-gray-400 whitespace-nowrap">{{ $activity['time'] }}</span>
                    </div>
                @endforeach
            </div>

            <x-slot name="footer">
                <div class="flex justify-center">
                    <x-button variant="outline" size="md">Carregar mais</x-button>
                </div>
            </x-slot>
        </x-card>
    </div>
</x-layout>