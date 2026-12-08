@props([
    'title',
    'description' => null,
    'addRoute' => null,
    'addLabel' => 'Add',
    'emptyMessage' => 'No data available.',
    'isEmpty' => false,
    'colspan' => 1,
])

<div class="overflow-hidden rounded-xl bg-white shadow-sm">

    <div class="flex flex-col justify-between gap-4 border-b border-gray-200 p-5 sm:flex-row sm:items-center">
        <div class="min-w-0">
            <h2 class="text-lg font-semibold text-blue-950">
                {{ $title }}
            </h2>

            @if ($description)
                <p class="mt-1 text-sm text-gray-500">
                    {{ $description }}
                </p>
            @endif
        </div>

        @if (isset($actions))
            <div class="flex shrink-0 items-center gap-2">
                {{ $actions }}
            </div>
        @elseif ($addRoute)
            <a href="{{ route($addRoute) }}"
                class="inline-flex shrink-0 items-center justify-center rounded-lg bg-blue-50 px-3 py-2 text-sm font-medium text-blue-700 transition hover:bg-blue-100">
                + {{ $addLabel }}
            </a>
        @endif
    </div>

    @if (isset($filters))
        <div class="border-b border-gray-200 bg-gray-50 p-5">
            {{ $filters }}
        </div>
    @endif

    <div class="overflow-x-auto">
        <table class="w-full table-fixed text-left text-sm text-gray-600">
            <thead class="bg-gray-50 text-xs uppercase text-gray-500">
                <tr>
                    {{ $head }}
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-100">
                @if ($isEmpty)
                    <tr>
                        <td colspan="{{ $colspan }}" class="px-6 py-10 text-center text-gray-400">
                            {{ $emptyMessage }}
                        </td>
                    </tr>
                @else
                    {{ $body }}
                @endif
            </tbody>
        </table>
    </div>

    @if (isset($pagination))
        <div class="border-t border-gray-200 px-5 py-4">
            {{ $pagination }}
        </div>
    @endif

</div>
