@extends('layouts.template')

@section('content')
    <x-table :title="__('messages.account.title')" :description="__('messages.account.description')" add-route="accounts.create" :add-label="__('messages.account.add')" :empty-message="__('messages.account.empty')"
        :is-empty="$users->isEmpty()" :colspan="6">
        <x-slot:head>
            <th class="w-[6%]">{{ __('messages.account.number') }}</th>
            <th class="w-[20%]">{{ __('messages.account.name') }}</th>
            <th class="w-[18%]">{{ __('messages.account.username') }}</th>
            <th class="w-[22%]">{{ __('messages.account.email') }}</th>
            <th class="w-[14%]">{{ __('messages.account.role') }}</th>
            <th class="w-[20%] text-center">{{ __('messages.account.action') }}</th>
        </x-slot:head>

        <x-slot:body>
            @foreach ($users as $user)
                <tr class="row-hover">
                    <td class="truncate">
                        {{ $users->firstItem() + $loop->index }}
                    </td>

                    <td class="truncate font-medium text-ink" title="{{ $user->firstname }} {{ $user->lastname }}">
                        {{ $user->firstname }} {{ $user->lastname }}
                    </td>

                    <td class="truncate" title="{{ $user->username }}">
                        {{ $user->username }}
                    </td>

                    <td class="truncate" title="{{ $user->email }}">
                        {{ $user->email }}
                    </td>

                    <td class="truncate">
                        <span class="badge {{ $user->role->name === 'admin' ? 'badge-accent' : 'badge-info' }}">
                            {{ ucfirst($user->role->name) }}
                        </span>
                    </td>

                    <td>
                        <div class="flex items-center justify-center gap-2">
                            <a href="{{ route('accounts.edit', $user) }}" class="btn btn-sm btn-warning shrink-0">
                                {{ __('messages.account.edit') }}
                            </a>

                            <button type="button"
                                @click="$dispatch('open-confirmation', {
                                    title: @js(__('messages.account.delete_title')),
                                    message: @js(__('messages.account.delete_confirmation')),
                                    confirmColor: 'btn-danger-solid',
                                    formId: 'delete-account-{{ $user->id }}'
                                })"
                                class="btn btn-sm btn-danger shrink-0">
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
