<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            ⚙️ Admin Dashboard
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Stats -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="bg-white dark:bg-gray-800 rounded-lg p-6 shadow">
                    <p class="text-gray-500 text-sm">Total Users</p>
                    <h3 class="text-3xl font-bold text-indigo-600">{{ \App\Models\User::count() }}</h3>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-lg p-6 shadow">
                    <p class="text-gray-500 text-sm">Hospitals</p>
                    <h3 class="text-3xl font-bold text-blue-600">{{ \App\Models\User::where('role','hospital')->count() }}</h3>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-lg p-6 shadow">
                    <p class="text-gray-500 text-sm">Retailers</p>
                    <h3 class="text-3xl font-bold text-green-600">{{ \App\Models\User::where('role','retailer')->count() }}</h3>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-lg p-6 shadow">
                    <p class="text-gray-500 text-sm">Personal Users</p>
                    <h3 class="text-3xl font-bold text-yellow-600">{{ \App\Models\User::where('role','personal')->count() }}</h3>
                </div>
            </div>

            <!-- Users Table -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold mb-4 text-gray-800 dark:text-gray-200">All Users</h3>
                <table class="w-full text-sm text-left">
                    <thead class="text-gray-500 border-b dark:border-gray-700">
                        <tr>
                            <th class="pb-3">Name</th>
                            <th class="pb-3">Email</th>
                            <th class="pb-3">Phone</th>
                            <th class="pb-3">Role</th>
                            <th class="pb-3">Organization</th>
                            <th class="pb-3">Joined</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach(\App\Models\User::latest()->get() as $u)
                        <tr class="border-b dark:border-gray-700">
                            <td class="py-3 text-gray-800 dark:text-gray-200">{{ $u->name }}</td>
                            <td class="py-3 text-gray-600 dark:text-gray-400">{{ $u->email }}</td>
                            <td class="py-3 text-gray-600 dark:text-gray-400">{{ $u->phone }}</td>
                            <td class="py-3">
                                <span class="px-2 py-1 rounded-full text-xs font-semibold
                                    {{ $u->role == 'admin' ? 'bg-red-100 text-red-700' : '' }}
                                    {{ $u->role == 'hospital' ? 'bg-blue-100 text-blue-700' : '' }}
                                    {{ $u->role == 'retailer' ? 'bg-green-100 text-green-700' : '' }}
                                    {{ $u->role == 'personal' ? 'bg-yellow-100 text-yellow-700' : '' }}">
                                    {{ ucfirst($u->role) }}
                                </span>
                            </td>
                            <td class="py-3 text-gray-600 dark:text-gray-400">{{ $u->organization ?? '—' }}</td>
                            <td class="py-3 text-gray-600 dark:text-gray-400">{{ $u->created_at->format('M d, Y') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</x-app-layout>