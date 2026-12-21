<x-app-layout>
    <x-slot name="title">Edit Kunjungan</x-slot>
    <x-app-shell :menu-groups="$menuGroups" :active-module="$activeModule">
        @include('modules.visits._form')
    </x-app-shell>
</x-app-layout>
