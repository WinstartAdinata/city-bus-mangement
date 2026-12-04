@extends('layouts.template')

@section('content')
    <x-table :title="__('messages.account.title')" :description="__('messages.account.description')" add-route="accounts.create" :add-label="__('messages.account.add')" :empty-message="__('messages.account.empty')"
        :is-empty="$users->isEmpty()" :colspan="6">
        <x-slot:head>
            <th class="w-[6%] px-6 py-4 font-semibold">
                {{ __('messages.account.number') }}
            </th>
            <th class="w-[20%] px-6 py-4 font-semibold">
                {{ __('messages.account.name') }}
            </th>
            <th class="w-[18%] px-6 py-4 font-semibold">
                {{ __('messages.account.username') }}
            </th>
            <th class="w-[22%] px-6 py-4 font-semibold">
                {{ __('messages.account.email') }}
            </th>
            <th class="w-[14%] px-6 py-4 font-semibold">
                {{ __('messages.account.role') }}
            </th>
            <th class="w-[20%] px-6 py-4 text-center font-semibold">
                {{ __('messages.account.action') }}
            </th>
        </x-slot:head>

        <x-slot:body>
            @foreach ($users as $user)
                <tr class="transition hover:bg-gray-50">
                    <td class="truncate px-6 py-4">
                        {{ $users->firstItem() + $loop->index }}
                    </td>

                    <td class="truncate px-6 py-4 font-medium text-gray-800"
                        title="{{ $user->firstname }} {{ $user->lastname }}">
                        {{ $user->firstname }} {{ $user->lastname }}
                    </td>

                    <td class="truncate px-6 py-4" title="{{ $user->username }}">
                        {{ $user->username }}
                    </td>

                    <td class="truncate px-6 py-4" title="{{ $user->email }}">
                        {{ $user->email }}
                    </td>

                    <td class="truncate px-6 py-4">
                        <span
                            class="inline-block max-w-full truncate rounded-full px-3 py-1 text-xs font-medium {{ $user->role->name === 'admin' ? 'bg-purple-100 text-purple-700' : 'bg-blue-100 text-blue-700' }}">
                            {{ ucfirst($user->role->name) }}
                        </span>
                    </td>

                    <td class="px-6 py-4">
                        <div class="flex items-center justify-center gap-2">
                            <a href="{{ route('accounts.edit', $user) }}"
                                class="shrink-0 rounded-lg bg-yellow-50 px-3 py-2 text-sm font-medium text-yellow-700 hover:bg-yellow-100">
                                {{ __('messages.account.edit') }}
                            </a>

                            <button type="button"
                                @click="$dispatch('open-confirmation', {
                                    title: @js(__('messages.account.delete_title')),
                                    message: @js(__('messages.account.delete_confirmation')),
                                    formId: 'delete-account-{{ $user->id }}'
                                })"
                                class="shrink-0 rounded-lg bg-red-50 px-3 py-2 text-sm font-medium text-red-700 hover:bg-red-100">
                                {{ __('messages.account.delete') }}
                            </button>

                            <form id="delete-account-{{ $user->id }}" action="{{ route('accounts.destroy', $user) }}"
                                method="POST" class="hidden">
                                @csrf
                                @method('DELETE')
                            </form>
                        </div>
                    </td>
                </tr>
            @endforeach
        </x-slot:body>

        <x-slot:pagination>
            {{ $users->links() }}
        </x-slot:pagination>
    </x-table>
@endsection
