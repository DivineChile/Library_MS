<!-- reports.php -->
<div class="max-w-7xl mx-auto px-4 py-10">
    <h1 class="text-2xl font-bold mb-6">Library Reports</h1>

    <!-- KPI Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white p-5 rounded-lg shadow text-center">
            <h2 class="text-gray-500 text-sm">Books Borrowed This Month</h2>
            <p id="kpiBorrowed" class="text-2xl font-bold mt-2">0</p>
        </div>
        <div class="bg-white p-5 rounded-lg shadow text-center">
            <h2 class="text-gray-500 text-sm">Active Students</h2>
            <p id="kpiStudents" class="text-2xl font-bold mt-2">0</p>
        </div>
        <div class="bg-white p-5 rounded-lg shadow text-center">
            <h2 class="text-gray-500 text-sm">Overdue Books</h2>
            <p id="kpiOverdue" class="text-2xl font-bold mt-2 text-red-500">0</p>
        </div>
        <div class="bg-white p-5 rounded-lg shadow text-center">
            <h2 class="text-gray-500 text-sm">New Registrations</h2>
            <p id="kpiNewUsers" class="text-2xl font-bold mt-2">0</p>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white p-5 rounded-lg shadow mb-6 flex flex-col md:flex-row md:items-end md:space-x-4">
        <div>
            <label class="block text-sm font-medium text-gray-700">Start Date</label>
            <input type="date" id="startDate" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm sm:text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700">End Date</label>
            <input type="date" id="endDate" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm sm:text-sm">
        </div>
        <div class="mt-4 md:mt-0">
            <button onclick="fetchReports()" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                Apply Filters
            </button>
        </div>
        <div class="mt-4 md:mt-0 flex space-x-2">
            <button onclick="exportReport('csv')" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">Export CSV</button>
            <button onclick="exportReport('pdf')" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700">Export PDF</button>
        </div>
    </div>

    <!-- Borrowing Activity Table -->
    <div class="overflow-x-auto bg-white rounded-lg shadow">
        <table class="min-w-full divide-y divide-gray-200" id="reportTable">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase">Date</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase">Student</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase">Book Title</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase">Status</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200" id="reportBody">
                <tr>
                    <td colspan="4" class="px-6 py-4 text-center text-sm text-gray-500">Loading...</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<script>
    async function fetchReports() {
        const start = document.getElementById('startDate').value;
        const end = document.getElementById('endDate').value;

        try {
            const res = await fetch(`../api/admin/get_reports.php?start=${start}&end=${end}`);
            const data = await res.json();

            // Update KPIs
            document.getElementById('kpiBorrowed').textContent = data.kpis.borrowed || 0;
            document.getElementById('kpiStudents').textContent = data.kpis.active_students || 0;
            document.getElementById('kpiOverdue').textContent = data.kpis.overdue || 0;
            document.getElementById('kpiNewUsers').textContent = data.kpis.new_users || 0;

            // Populate Table
            const tbody = document.getElementById('reportBody');
            tbody.innerHTML = '';
            if (data.records.length > 0) {
                data.records.forEach(row => {
                    tbody.innerHTML += `
                        <tr>
                            <td class="px-6 py-4 text-sm">${row.date}</td>
                            <td class="px-6 py-4 text-sm">${row.student}</td>
                            <td class="px-6 py-4 text-sm">${row.book}</td>
                            <td class="px-6 py-4 text-sm">${row.status}</td>
                        </tr>
                    `;
                });
            } else {
                tbody.innerHTML = `<tr><td colspan="4" class="px-6 py-4 text-center text-sm text-gray-500">No records found</td></tr>`;
            }
        } catch (err) {
            console.error(err);
        }
    }

    function exportReport(type) {
        window.open(`../api/admin/export_reports.php?type=${type}&start=${document.getElementById('startDate').value}&end=${document.getElementById('endDate').value}`, '_blank');
    }

    fetchReports();
</script>
