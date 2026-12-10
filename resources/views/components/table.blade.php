@props([
    'title',
    'description' => null,
    'addRoute' => null,
    'addLabel' => 'Add',
    'emptyMessage' => 'No data available.',
    'isEmpty' => false,
    'colspan' => 1,
])

<div class="card overflow-hidden">

    <div class="flex flex-col justify-between gap-4 border-b border-line p-5 sm:flex-row sm:items-center">
        <div class="min-w-0">
            <h2 class="card-title">
                {{ $title }}
            </h2>

            @if ($description)
                <p class="mt-1 text-sm text-muted">
                    {{ $description }}
                </p>
            @endif
        </div>

        @if (isset($actions))
            <div class="flex shrink-0 items-center gap-2">
                {{ $actions }}
            </div>
        @elseif ($addRoute)
            <a href="{{ route($addRoute) }}" class="btn btn-sm btn-soft shrink-0">
                + {{ $addLabel }}
            </a>
        @endif
    </div>

    @if (isset($filters))
        <div class="border-b border-line bg-surface-muted p-5">
            {{ $filters }}
        </div>
    @endif

    <div class="overflow-x-auto">
        <table class="w-full table-fixed text-left text-sm text-body">
            <thead class="table-head">
                <tr>
                    {{ $head }}
                </tr>
            </thead>

            <tbody class="table-body divide-y divide-line-soft">
                @if ($isEmpty)
                    <tr>
                        <td colspan="{{ $colspan }}" class="px-6 py-10 text-center text-subtle">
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
        <div class="border-t border-line px-5 py-4">
            {{ $pagination }}
        </div>
    @endif

</div>
