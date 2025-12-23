<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-800 leading-tight flex items-center">
            <i class="bi bi-speedometer2 text-blue-600 me-2"></i>
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gradient-to-r from-blue-50 via-white to-blue-50">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

                
                <div class="bg-white shadow-lg rounded-xl p-6 hover:shadow-xl transition border-t-4 border-blue-500">
                    <div class="flex items-center">
                        <div class="p-3 bg-blue-100 rounded-full">
                            <i class="bi bi-person-workspace text-blue-600 text-2xl"></i>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-lg font-semibold text-gray-800">Welcome Back!</h3>
                            <p class="text-sm text-gray-500">You're logged in successfully 🎉</p>
                        </div>
                    </div>
                </div>

               
                <div class="bg-white shadow-lg rounded-xl p-6 hover:shadow-xl transition border-t-4 border-green-500">
                    <div class="flex items-center">
                        <div class="p-3 bg-green-100 rounded-full">
                            <i class="bi bi-briefcase-fill text-green-600 text-2xl"></i>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-lg font-semibold text-gray-800">Job Vacancies</h3>
                            <p class="text-sm text-gray-500">Browse and manage available job opportunities.</p>
                        </div>
                    </div>
                </div>

                
                <div class="bg-white shadow-lg rounded-xl p-6 hover:shadow-xl transition border-t-4 border-yellow-500">
                    <div class="flex items-center">
                        <div class="p-3 bg-yellow-100 rounded-full">
                            <i class="bi bi-envelope-open text-yellow-600 text-2xl"></i>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-lg font-semibold text-gray-800">Applications</h3>
                            <p class="text-sm text-gray-500">Track the status of your submitted applications.</p>
                        </div>
                    </div>
                </div>

                
                <div class="bg-white shadow-lg rounded-xl p-6 hover:shadow-xl transition border-t-4 border-indigo-500">
                    <div class="flex items-center">
                        <div class="p-3 bg-indigo-100 rounded-full">
                            <i class="bi bi-bar-chart-line text-indigo-600 text-2xl"></i>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-lg font-semibold text-gray-800">Statistics</h3>
                            <p class="text-sm text-gray-500">See insights about jobs and applications.</p>
                        </div>
                    </div>
                </div>

              
                <div class="bg-white shadow-lg rounded-xl p-6 hover:shadow-xl transition border-t-4 border-red-500">
                    <div class="flex items-center">
                        <div class="p-3 bg-red-100 rounded-full">
                            <i class="bi bi-bell-fill text-red-600 text-2xl"></i>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-lg font-semibold text-gray-800">Notifications</h3>
                            <p class="text-sm text-gray-500">Stay updated with the latest alerts.</p>
                        </div>
                    </div>
                </div>

                
                <div class="bg-white shadow-lg rounded-xl p-6 hover:shadow-xl transition border-t-4 border-purple-500">
                    <div class="flex items-center">
                        <div class="p-3 bg-purple-100 rounded-full">
                            <i class="bi bi-gear-fill text-purple-600 text-2xl"></i>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-lg font-semibold text-gray-800">Settings</h3>
                            <p class="text-sm text-gray-500">Manage your account preferences.</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>