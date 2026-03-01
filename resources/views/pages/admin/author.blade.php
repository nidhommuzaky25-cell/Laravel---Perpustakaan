@extends('layouts.admin')

@section('title', 'Author')

@section('content')
<div class="flex flex-col gap-1">
    <h1 class="font-semibold md:text-lg text-gray-800">Author</h1>
    <div class="flex items-center gap-1">
        <p class="text-xs text-gray-400 md:text-sm">Admin</p>
        <p class="text-xs text-gray-400 md:text-sm">/</p>
        <p class="text-xs text-gray-400 md:text-sm">Author</p>
    </div>

    {{-- Notifikasi --}}
    @if (session('success'))
        <div id="alertBox" role="alert" class="bg-green-600 mt-4 rounded-md px-4 py-3 flex items-center">
            <i class="fas fa-check-circle text-white mr-2"></i>
            <span class="text-white font-medium text-sm">{{ session('success') }}</span>
        </div>
    @elseif (session('error'))
        <div id="alertBox" role="alert" class="bg-red-600 mt-4 rounded-md px-4 py-3 flex items-center">
            <i class="fas fa-times-circle text-white mr-2"></i>
            <span class="text-white font-medium text-sm">{{ session('error') }}</span>
        </div>
    @endif

    {{-- Livewire Component --}}
    <div class="mt-4">
        <livewire:admin.author.table />
    </div>
</div>

{{-- Auto close alert --}}
@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const alertBox = document.getElementById('alertBox');
        if (alertBox) {
            setTimeout(() => {
                alertBox.style.display = 'none';
            }, 2000);
        }
    });

    <div class="mt-4">
    {{ $authors->links() }}
</div>

</script>
@endpush
@endsection
