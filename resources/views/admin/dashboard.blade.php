
<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Admin Dashboard
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <h1 class="text-2xl font-bold text-gray-800 mb-6">
                School Organization Event Management System
            </h1>

            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

                <div class="bg-white p-6 rounded-lg shadow">
                    <h3 class="text-gray-500 text-sm">Total Events</h3>
                    <p class="text-3xl font-bold text-blue-600">
                        {{ $stats['totalEvents'] }}
                    </p>
                </div>

                <div class="bg-white p-6 rounded-lg shadow">
                    <h3 class="text-gray-500 text-sm">Total Registrations</h3>
                    <p class="text-3xl font-bold text-green-600">
                        {{ $stats['totalRegistrations'] }}
                    </p>
                </div>

                <div class="bg-white p-6 rounded-lg shadow">
                    <h3 class="text-gray-500 text-sm">Present Attendees</h3>
                    <p class="text-3xl font-bold text-purple-600">
                        {{ $stats['presentAttendees'] }}
                    </p>
                </div>

                <div class="bg-white p-6 rounded-lg shadow">
                    <h3 class="text-gray-500 text-sm">Upcoming Events</h3>
                    <p class="text-3xl font-bold text-orange-600">
                        {{ $stats['upcomingEvents'] }}
                    </p>
                </div>

            </div>

            <!-- Event Statistics Chart -->
            <div class="bg-white p-6 rounded-lg shadow mt-8">

                <h2 class="text-lg font-bold text-gray-800 mb-4">
                    Event Statistics
                </h2>

                <div style="height: 320px;">
                    <canvas id="eventChart"></canvas>
                </div>

            </div>

            @push('scripts')
                <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

                <script>
                    const chartCanvas = document.getElementById('eventChart');

                    new Chart(chartCanvas, {
                        type: 'bar',
                        data: {
                            labels: ['August', 'September', 'October', 'November', 'December'],
                            datasets: [{
                                label: 'Registrations',
                                data: [30, 45, 25, 60, 90],
                                backgroundColor: '#3B82F6',
                                borderRadius: 6
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            scales: {
                                y: {
                                    beginAtZero: true
                                }
                            }
                        }
                    });
                </script>
            @endpush

        </div>
    </div>

</x-app-layout>
