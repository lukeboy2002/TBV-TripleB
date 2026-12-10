<div class="contents">
    @role('admin')
    <x-link.admin href="{{ route('roles.index') }}"
                  :active="request()->routeIs('roles.*')"
                  icon="shield">
        {{ __('Roles') }}
    </x-link.admin>

    <x-link.admin href="{{ route('users.index') }}"
                  :active="request()->routeIs('users.*')"
                  icon="user-cog">
        {{ __('Users') }}
    </x-link.admin>

    @endrole

    {{--        TODO: POSTINDEX per User--}}
    {{--        <x-link.navigation href=""--}}
    {{--                           icon="users">--}}
    {{--            {{ __('Post') }}--}}
    {{--        </x-link.navigation>--}}

</div>
