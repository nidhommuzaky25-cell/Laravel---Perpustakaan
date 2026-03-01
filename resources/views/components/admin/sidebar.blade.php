<!-- resources/views/layouts/sidebar.blade.php -->

<nav class="bg-white border-r border-gray-200 text-black w-64 space-y-1 py-6 px-2 lg:relative md:px-4" id="sidebar">
    <!-- Dashboard -->
    <a href="{{ route('admin.dashboard') }}"
        class="text-sm flex items-center gap-3 px-4 py-3 rounded transition-all duration-300 hover:bg-gray-200">
        <i class="fas fa-home"></i>
        <span>Dashboard</span>
    </a>

    <!-- Author -->
    <a href="{{ route('admin.author') }}"
        class="text-sm flex items-center gap-3 px-4 py-3 rounded transition-all duration-300 hover:bg-gray-200">
        <i class="fas fa-user"></i>
        <span>Author</span>
    </a>

    <!-- Publisher -->
    <a href="{{ route('admin.publisher') }}"
        class="text-sm flex items-center gap-3 px-4 py-3 rounded transition-all duration-300 hover:bg-gray-200">
        <i class="fas fa-building"></i>
        <span>Publisher</span>
    </a>

    <!-- Shelf -->
    <a href="{{ route('admin.shelf') }}"
        class="text-sm flex items-center gap-3 px-4 py-3 rounded transition-all duration-300 hover:bg-gray-200">
        <i class="fas fa-box"></i>
        <span>Shelf</span>
    </a>

    <!-- Category -->
    <a href="{{ route('admin.category') }}"
        class="text-sm flex items-center gap-3 px-4 py-3 rounded transition-all duration-300 hover:bg-gray-200">
        <i class="fas fa-tags"></i>
        <span>Category</span>
    </a>

    <!-- Book -->
    <!-- Book -->
<a href="{{ route('admin.books.index') }}"
   class="text-sm flex items-center gap-3 px-4 py-3 rounded transition-all duration-300 hover:bg-gray-200">
    <i class="fas fa-book"></i>
    <span>Book</span>
</a>

 <!-- Borrowing -->
<a href="{{ route('admin.borrowings.index') }}"
   class="text-sm flex items-center gap-3 px-4 py-3 rounded transition-all duration-300 hover:bg-gray-200">
    <i class="fas fa-book-reader"></i>
    <span>Borrowing</span>
</a>


    <a href="{{route('admin.settings', Auth()->user()->id)}}"
        class="text-sm flex items-center gap-3 px-4 py-3 rounded transition-all duration-300 hover:bg-gray-200">
        <i class="fas fa-gear"></i>
        <span>Settings</span>
    </a>
</nav>
