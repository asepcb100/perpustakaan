<x-app-layout>
    <x-slot name="title">Form Kunjungan</x-slot>
    <x-app-shell :menu-groups="$menuGroups" :active-module="$activeModule">
        @include('modules.visits._form')
    </x-app-shell>
</x-app-layout>
