@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <div class="flex flex-col gap-1 mb-6">
        <h1 class="font-semibold text-lg text-gray-800">Dashboard</h1>
        <div class="flex items-center gap-1 text-gray-500 text-xs md:text-sm">
            <p>Admin</p>
            <span>/</span>
            <p>Dashboard</p>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div class="bg-white shadow rounded-md p-6">
        <h2 class="font-semibold text-lg text-gray-700">Total Books</h2>
        <hr class="border-gray-300 my-3">
        <p class="text-5xl font-bold text-gray-900">10</p>
    </div>

    <div class="bg-white shadow rounded-md p-6">
        <h2 class="font-semibold text-lg text-gray-700">Total Users</h2>
        <hr class="border-gray-300 my-3">
        <p class="text-5xl font-bold text-gray-900">10</p>
    </div>
</div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    const menuButton = document.getElementById('menuButton');
    const sidebar = document.getElementById('sidebar');

    menuButton.addEventListener('click', () => {
        sidebar.classList.toggle('-translate-x-full');
    });
</script>
@endpush