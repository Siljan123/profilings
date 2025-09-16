<nav class="flex-1 px-4 py-6 space-y-2">


    <a href="{{ route('dashboard') }}"
        class="flex items-center px-3 py-2 rounded-md text-sm font-medium transition-colors
                            {{ request()->routeIs('dashboard') ? 'bg-indigo-100 text-indigo-700 border-r-2 border-indigo-700' : 'text-gray-700 hover:bg-gray-100 hover:text-gray-900' }}">

        Dashboard
    </a>
    <a href="{{ route('households.index') }}"
        class="flex items-center px-3 py-2 rounded-md text-sm font-medium transition-colors
                            {{ request()->routeIs('product.*') ? 'bg-indigo-100 text-indigo-700 border-r-2 border-indigo-700' : 'text-gray-700 hover:bg-gray-100 hover:text-gray-900' }}">

        House Holds
    </a>

    <a href="{{ route('residents.index') }}"
        class="flex items-center px-3 py-2 rounded-md text-sm font-medium transition-colors
                            {{ request()->routeIs('residents.*') ? 'bg-indigo-100 text-indigo-700 border-r-2 border-indigo-700' : 'text-gray-700 hover:bg-gray-100 hover:text-gray-900' }}">

        Residents
    </a>
</nav>
