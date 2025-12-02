<x-app-layout>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <p>You're logged in! Wellcome </p>{{ auth()->user()->role }}

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-4">

                        <a href="/admin/users"
                            class="p-6 bg-blue-600 text-white font-semibold rounded-lg shadow hover:bg-blue-700">
                            Kelola User
                        </a>

                        <a href="/admin/reports"
                            class="p-6 bg-green-600 text-white font-semibold rounded-lg shadow hover:bg-green-700">
                            Lihat Laporan
                        </a>

                        <a href="/admin/settings"
                            class="p-6 bg-purple-600 text-white font-semibold rounded-lg shadow hover:bg-purple-700">
                            Pengaturan
                        </a>

                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
