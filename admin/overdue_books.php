<div class="max-w-7xl mx-auto px-4 py-10">
    <h1 class="text-2xl font-bold mb-6">Overdue Books</h1>

    <div class="overflow-x-auto bg-white shadow rounded-lg">
        <table class="min-w-full divide-y divide-gray-200" id="overdueBooksTable">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">ID</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Book</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Borrower</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Borrow Date</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Due Date</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Days Overdue</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Fine</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200" id="overdueBooksBody">
                <tr>
                    <td colspan="8" class="px-6 py-4 text-center text-sm text-gray-500">Loading...</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<script>
    const finePerDay = 100; // Adjust as needed

    async function fetchOverdueBooks() {
        try {
            const res = await fetch('../api/admin/get_overdue_books.php');
            const data = await res.json();

            const tbody = document.getElementById('overdueBooksBody');
            tbody.innerHTML = '';

            if (!Array.isArray(data) || data.length === 0) {
                tbody.innerHTML = `<tr><td colspan="8" class="px-6 py-4 text-center text-sm text-gray-500">No overdue books found.</td></tr>`;
                return;
            }

            data.forEach(book => {
                const dueDate = new Date(book.due_date);
                const today = new Date();
                const daysOverdue = Math.max(Math.floor((today - dueDate) / (1000 * 60 * 60 * 24)), 0);
                const fine = daysOverdue * finePerDay;

                tbody.innerHTML += `
                    <tr>
                        <td class="px-6 py-4 text-sm">${book.id}</td>
                        <td class="px-6 py-4 text-sm">${book.book_title}</td>
                        <td class="px-6 py-4 text-sm">${book.borrower_name}</td>
                        <td class="px-6 py-4 text-sm">${book.borrow_date ?? '—'}</td>
                        <td class="px-6 py-4 text-sm text-red-600 font-medium">${book.due_date ?? '—'}</td>
                        <td class="px-6 py-4 text-sm text-red-500 font-medium">${daysOverdue}</td>
                        <td class="px-6 py-4 text-sm text-red-700 font-semibold">₦${fine.toLocaleString()}</td>
                        <td class="px-6 py-4 text-sm space-x-2">
                            <button onclick="markAsReturned(${book.id})" class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded">Mark Returned</button>
                            <button onclick="sendReminder(${book.id})" class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded">Send Reminder</button>
                        </td>
                    </tr>
                `;
            });
        } catch (err) {
            console.error(err);
            showToast("Failed to fetch overdue books", "error");
        }
    }

    async function markAsReturned(id) {
        try {
            const res = await fetch('../api/admin/mark_returned.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ id })
            });
            const data = await res.json();
            if (data.success) {
                showToast(data.message, "success");
                fetchOverdueBooks();
            } else {
                showToast(data.message, "error");
            }
        } catch {
            showToast("Something went wrong", "error");
        }
    }

    async function sendReminder(id) {
        try {
            const res = await fetch('../api/admin/send_reminder.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ id })
            });
            const data = await res.json();
            if (data.success) {
                showToast(data.message, "success");
            } else {
                showToast(data.message, "error");
            }
        } catch {
            showToast("Something went wrong", "error");
        }
    }

    fetchOverdueBooks();
</script>
