<x-pulse::card :cols="$cols" :rows="$rows" class="overflow-hidden">
    <x-pulse::card-header
        name="Prism Model Health"
        title="Audit summary of your Eloquent models."
        details="static analysis"
    >
        <x-slot:icon>
            <x-pulse::icons.eye />
        </x-slot:icon>
    </x-pulse::card-header>

    <x-pulse::scroll :expanding="$expanding">
        <div class="grid grid-cols-3 gap-4 px-4 py-3">
            <div>
                <div class="text-2xl font-bold {{ $healthScore === 100 ? 'text-green-500' : 'text-amber-500' }}">{{ $healthScore }}%</div>
                <div class="text-xs text-gray-500 dark:text-gray-400">Health Score</div>
            </div>
            <div>
                <div class="text-2xl font-bold">{{ $totalModels }}</div>
                <div class="text-xs text-gray-500 dark:text-gray-400">Total Models</div>
            </div>
            <div>
                <div class="text-2xl font-bold {{ $criticalIssues > 0 ? 'text-red-500' : 'text-gray-900 dark:text-gray-100' }}">{{ $criticalIssues }}</div>
                <div class="text-xs text-gray-500 dark:text-gray-400">Crit. Errors</div>
            </div>
        </div>

        <div class="px-4 pb-3">
            <div class="flex items-center gap-2 mb-2">
                <div class="flex-1 text-xs text-gray-500 dark:text-gray-400">Model Stability</div>
            </div>
            <div class="flex h-1 overflow-hidden rounded-full bg-gray-100 dark:bg-gray-800">
                <div class="bg-green-500" style="width: {{ $healthScore }}%"></div>
                <div class="bg-red-500" style="width: {{ 100 - $healthScore }}%"></div>
            </div>
            <div class="flex justify-between mt-1 text-[10px] text-gray-400 uppercase font-bold tracking-wider">
                <span>{{ $totalModels }} Scanned</span>
                <span>{{ $criticalIssues }} Issues</span>
            </div>
        </div>
    </x-pulse::scroll>
</x-pulse::card>
