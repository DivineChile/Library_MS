<?php
require_once '../includes/db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}
?>

<?php include '../includes/book_modal.php'; ?>

<main class="p-6">
    <div class="flex flex-col md:flex-row md:items-center justify-between mb-6 gap-3">
        <h2 class="text-2xl font-bold text-gray-800">Manage Books</h2>
        <div class="flex gap-3">
            <input id="searchInput" type="text" placeholder="Search books..." 
                   class="border rounded px-3 py-2 w-full md:w-64">
            <button id="addBookBtn" onclick="openBookModal('add')" 
                class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                Add New Book
            </button>
        </div>
    </div>

    <div class="overflow-x-auto bg-white rounded shadow">
        <table id="booksTable" class="min-w-full text-sm text-left">
            <thead class="bg-gray-100 text-gray-600 uppercase text-xs">
                <tr>
                    <th class="px-4 py-3">Title</th>
                    <th class="px-4 py-3">Author</th>
                    <th class="px-4 py-3">ISBN</th>
                    <th class="px-4 py-3">Category</th>
                    <th class="px-4 py-3">Copies</th>
                    <th class="px-4 py-3 text-center">Actions</th>
                </tr>
            </thead>
            <tbody id="booksBody" class="divide-y divide-gray-200">
                <!-- Dynamic rows via fetchBooks() -->
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="flex justify-center mt-4 gap-2" id="pagination"></div>
</main>

<script>
// Escape HTML for safe rendering
function escapeHtml(str) {
    return str ? str.replace(/[&<>"']/g, match => ({
        "&": "&amp;",
        "<": "&lt;",
        ">": "&gt;",
        '"': "&quot;",
        "'": "&#39;"
    }[match])) : '';
}

// Fetch books from backend and render table
async function fetchBooks() {
    try {
        const res = await fetch('../api/admin/get_books.php');
        const books = await res.json();

        const tbody = document.getElementById('booksBody');
        tbody.innerHTML = '';

        books.forEach(book => {
            tbody.innerHTML += `
                <tr>
                    <td class="px-4 py-3">${escapeHtml(book.title)}</td>
                    <td class="px-4 py-3">${escapeHtml(book.author)}</td>
                    <td class="px-4 py-3">${escapeHtml(book.isbn)}</td>
                    <td class="px-4 py-3">${escapeHtml(book.category)}</td>
                    <td class="px-4 py-3">${escapeHtml(book.quantity)}</td>
                    <td class="px-4 py-3 flex gap-2 justify-center">
                        <button onclick='openBookModal("edit", ${JSON.stringify(book)})'
                            class="bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-600 text-xs">
                            Edit
                        </button>
                        <button onclick="deleteBook(${book.id})"
                            class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600 text-xs">
                            Delete
                        </button>
                    </td>
                </tr>
            `;
        });

        initTableFeatures();
    } catch (err) {
        console.error("Failed to fetch books:", err);
    }
}

// Delete book with confirmation
async function deleteBook(bookId) {
    if (!confirm("Are you sure you want to delete this book?")) return;

    try {
        const formData = new FormData();
        formData.append('action', 'delete');
        formData.append('book_id', bookId);

        const res = await fetch('../api/admin/book_actions.php', {
            method: 'POST',
            body: formData
        });

        const data = await res.json();
        alert(data.message);
        if (data.success) {
            fetchBooks(); // refresh table
        }
    } catch (err) {
        console.error("Delete failed:", err);
    }
}

// Search + pagination
function initTableFeatures() {
    const searchInput = document.getElementById('searchInput');
    const rows = [...document.querySelectorAll('#booksBody tr')];
    const pagination = document.getElementById('pagination');

    let currentPage = 1;
    const rowsPerPage = 5;

    function renderTable() {
        const searchTerm = searchInput.value.toLowerCase();
        const filteredRows = rows.filter(row => 
            row.innerText.toLowerCase().includes(searchTerm)
        );

        const start = (currentPage - 1) * rowsPerPage;
        const end = start + rowsPerPage;

        rows.forEach(row => row.style.display = 'none');
        filteredRows.slice(start, end).forEach(row => row.style.display = '');

        renderPagination(filteredRows.length);
    }

    function renderPagination(totalRows) {
        pagination.innerHTML = '';
        const totalPages = Math.ceil(totalRows / rowsPerPage);

        for (let i = 1; i <= totalPages; i++) {
            const btn = document.createElement('button');
            btn.textContent = i;
            btn.className = `px-3 py-1 rounded ${i === currentPage ? 'bg-blue-600 text-white' : 'bg-gray-200 hover:bg-gray-300'}`;
            btn.addEventListener('click', () => {
                currentPage = i;
                renderTable();
            });
            pagination.appendChild(btn);
        }
    }

    searchInput.addEventListener('input', () => {
        currentPage = 1;
        renderTable();
    });

    renderTable();
}

document.addEventListener('DOMContentLoaded', fetchBooks);
</script>
