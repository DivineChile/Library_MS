<main class="p-6">
    <h1 class="text-2xl font-bold mb-6">Borrow Management</h1>

    <!-- Borrow Requests Table -->
    <section class="mb-10">
        <h2 class="text-xl font-semibold mb-4">Borrow Requests</h2>
        <div class="overflow-x-auto bg-white rounded-lg shadow">
            <table class="min-w-full text-sm text-gray-700" id="borrowRequestsTable">
                <thead class="bg-gray-100 text-gray-700 uppercase text-xs">
                    <tr>
                        <th class="px-6 py-3">ID</th>
                        <th class="px-6 py-3">Book Title</th>
                        <th class="px-6 py-3">Borrower</th>
                        <th class="px-6 py-3">Request Date</th>
                        <th class="px-6 py-3">Status</th>
                        <th class="px-6 py-3">Actions</th>
                    </tr>
                </thead>
                <tbody id="borrowRequestsBody"></tbody>
            </table>
        </div>
    </section>

    <!-- Borrowed Books Table -->
    <section>
        <h2 class="text-xl font-semibold mb-4">Borrowed Books</h2>
        <div class="overflow-x-auto bg-white rounded-lg shadow">
            <table class="min-w-full text-sm text-gray-700" id="borrowedBooksTable">
                <thead class="bg-gray-100 text-gray-700 uppercase text-xs">
                    <tr>
                        <th class="px-6 py-3">ID</th>
                        <th class="px-6 py-3">Book Title</th>
                        <th class="px-6 py-3">Borrower</th>
                        <th class="px-6 py-3">Borrow Date</th>
                        <th class="px-6 py-3">Due Date</th>
                        <th class="px-6 py-3">Status</th>
                        <th class="px-6 py-3">Actions</th>
                    </tr>
                </thead>
                <tbody id="borrowedBooksBody"></tbody>
            </table>
        </div>
    </section>
</main>

<script>
    async function fetchBorrowRequests() {
        try {
            const res = await fetch('../api/admin/get_borrow_requests.php');
            const data = await res.json();

            const tbody = document.getElementById('borrowRequestsBody');
            tbody.innerHTML = '';

            if (!Array.isArray(data) || data.length === 0) {
                tbody.innerHTML = `<tr><td colspan="7" class="px-6 py-4 text-center text-sm text-gray-500">No borrow requests found.</td></tr>`;
                return;
            }

            data.forEach(req => {
                tbody.innerHTML += `
                    <tr>
                        <td class="px-6 py-4 text-sm">${req.id}</td>
                        <td class="px-6 py-4 text-sm">${req.book_title}</td>
                        <td class="px-6 py-4 text-sm">${req.borrower_name}</td>
                        <td class="px-6 py-4 text-sm">${req.borrow_date ?? '—'}</td>
                        <td class="px-6 py-4 text-sm">${req.due_date ?? '—'}</td>
                        <td class="px-6 py-4 text-sm font-medium ${
                            req.request_status === 'approved' ? 'text-green-600' :
                            req.request_status === 'cancelled' ? 'text-red-600' : 
                            'text-yellow-600'
                        }">${req.request_status}</td>
                        <td class="px-6 py-4 text-sm space-x-2">
                            ${req.request_status === 'pending' ? `
                                <button onclick="updateBorrowRequest(${req.id}, 'approved')" class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded">Approve</button>
                                <button onclick="updateBorrowRequest(${req.id}, 'cancelled')" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded">Decline</button>
                            ` : ''}
                        </td>
                    </tr>
                `;
            });
        } catch (err) {
            console.error(err);
            showToast("Failed to fetch requests", "error");
        }
    }

    async function updateBorrowRequest(id, request_status) {
        try {
            const res = await fetch('../api/admin/update_borrow_request.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ id, request_status })
            });

            const data = await res.json();
            if (data.success) {
                showToast(data.message, "success");
                fetchBorrowRequests();
            } else {
                showToast(data.message, "error");
            }
        } catch (err) {
            showToast("Something went wrong", "error");
        }
    }

    async function fetchBorrowedBooks() {
        const req = await fetch('../api/admin/get_borrowed_books.php')
        const res = await req.json();

        const tbody = document.getElementById('borrowedBooksBody');
        tbody.innerHTML = "";

        if (!Array.isArray(res) || res.length === 0) {
            tbody.innerHTML = `<tr><td colspan="7" class="px-6 py-4 text-center text-sm text-gray-500">No borrow requests found.</td></tr>`;
            return;
        }

        res.forEach(row => {
            tbody.innerHTML += `
                <tr class="border-b">
                    <td class="px-6 py-4">${row.id}</td>
                    <td class="px-6 py-4">${row.title}</td>
                    <td class="px-6 py-4">${row.full_name}</td>
                    <td class="px-6 py-4">${row.borrow_date}</td>
                    <td class="px-6 py-4">${row.due_date}</td>
                    <td class="px-6 py-4 capitalize">${row.status}</td>
                    <td class="px-6 py-4">
                        <button onclick="markReturned(${row.id})" class="text-blue-600 hover:underline">Mark as Returned</button>
                    </td>
                </tr>
            `;
        });
    }

    function markReturned(id) {
        fetch(`api/mark_returned.php?id=${id}`)
            .then(res => res.text())
            .then(() => fetchBorrowedBooks());
    }

    fetchBorrowRequests();
    fetchBorrowedBooks();
</script>



