<x-filament-widgets::widget>
    <x-filament::section heading="Quick actions" description="Jump straight into your work.">
        <div class="grid gap-3 sm:grid-cols-3">
            @foreach ([
                ['label' => 'Add customer', 'icon' => 'heroicon-o-user-plus', 'url' => \App\Filament\Resources\Customers\CustomerResource::getUrl('create')],
                ['label' => 'Create project', 'icon' => 'heroicon-o-briefcase', 'url' => \App\Filament\Resources\Projects\ProjectResource::getUrl('create')],
                ['label' => 'New invoice', 'icon' => 'heroicon-o-document-plus', 'url' => \App\Filament\Resources\Invoices\InvoiceResource::getUrl('create')],
            ] as $action)
                <a
                    href="{{ $action['url'] }}"
                    class="flex items-center gap-3 rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm font-medium text-gray-950 transition hover:border-primary-500 hover:bg-primary-50 dark:border-gray-700 dark:bg-gray-900 dark:text-white dark:hover:bg-gray-800"
                >
                    <x-filament::icon :icon="$action['icon']" class="h-5 w-5 text-primary-600 dark:text-primary-400" />
                    {{ $action['label'] }}
                </a>
            @endforeach
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
