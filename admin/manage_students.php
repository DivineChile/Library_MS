<div class="max-w-7xl mx-auto px-4 py-10">
    <h1 class="text-2xl font-bold mb-6">Manage Students</h1>

    <!-- Search & Controls -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-4 gap-4">
        <input type="text" id="searchInput" placeholder="Search by name or email..." 
            class="w-full sm:w-1/3 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 px-3 py-2">
        <div class="text-sm text-gray-500" id="paginationInfo"></div>
    </div>

    <!-- Table -->
    <div class="overflow-x-auto bg-white shadow rounded-lg">
        <table class="min-w-full divide-y divide-gray-200" id="studentsTable">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">ID</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Full Name</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Email</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Registered On</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Books Borrowed</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200" id="studentsBody">
                <tr>
                    <td colspan="7" class="px-6 py-4 text-center text-sm text-gray-500">Loading...</td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Pagination controls -->
    <div class="flex justify-center items-center mt-4 space-x-2" id="paginationControls"></div>
</div>

<!-- View Student Modal -->
<div id="viewStudentModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm hidden items-center justify-center z-50">
    <div id="viewStudentContent" class="bg-white rounded-lg shadow-lg w-11/12 max-w-lg p-6 relative transform scale-95 opacity-0 transition-all duration-300 ease-out">
        <h2 class="text-xl font-semibold mb-4 text-gray-800">Student Details</h2>
        <div id="viewStudentBody" class="space-y-3"></div>
        <div class="flex justify-end gap-3 pt-4">
            <button type="button" onclick="closeViewStudentModal()" class="bg-gray-200 text-gray-800 px-4 py-2 rounded-lg font-semibold hover:bg-gray-300">Close</button>
        </div>
    </div>
</div>

<!-- Edit Student Modal -->
<div id="editStudentModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm hidden items-center justify-center z-50">
    <div id="editStudentContent" class="bg-white rounded-lg shadow-lg w-11/12 max-w-lg p-6 relative transform scale-95 opacity-0 transition-all duration-300 ease-out">
        <h2 class="text-xl font-semibold mb-4 text-gray-800">Edit Student</h2>
        <form id="editStudentForm" class="space-y-4">
            <input type="hidden" name="id" id="edit_student_id">
            <div>
                <label class="block text-sm font-medium text-gray-700">Full Name</label>
                <input type="text" name="full_name" id="edit_full_name" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm sm:text-sm" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Email</label>
                <input type="email" name="email" id="edit_email" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm sm:text-sm" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Matric Number</label>
                <input type="text" name="matric_no" id="edit_matric_no" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm sm:text-sm">
            </div>
            <div class="flex gap-3 pt-4">
                <button type="submit" class="flex-1 bg-blue-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-blue-700">Save Changes</button>
                <button type="button" onclick="closeEditStudentModal()" class="flex-1 bg-gray-200 text-gray-800 px-4 py-2 rounded-lg font-semibold hover:bg-gray-300">Cancel</button>
            </div>
        </form>
    </div>
</div>

<script>
    let allStudents = [];
    let currentPage = 1;
    const rowsPerPage = 5;

    async function fetchStudents() {
        try {
            const res = await fetch('../api/admin/get_students.php');
            const result = await res.json();
            allStudents = result.data || [];
            currentPage = 1;
            renderTable();
        } catch (err) {
            console.error(err);
            showToast("Failed to fetch students", "error");
        }
    }

    function renderTable() {
        const searchTerm = document.getElementById('searchInput').value.toLowerCase();
        let filtered = allStudents.filter(s => 
            s.full_name.toLowerCase().includes(searchTerm) ||
            s.email.toLowerCase().includes(searchTerm)
        );

        const totalRows = filtered.length;
        const totalPages = Math.ceil(totalRows / rowsPerPage);
        if (currentPage > totalPages) currentPage = totalPages || 1;

        const start = (currentPage - 1) * rowsPerPage;
        const paginated = filtered.slice(start, start + rowsPerPage);

        const tbody = document.getElementById('studentsBody');
        tbody.innerHTML = paginated.length ? paginated.map(student => {
            const isActive = student.status === 'active';
            return `
                <tr>
                    <td class="px-6 py-4 text-sm">${student.id}</td>
                    <td class="px-6 py-4 text-sm">${student.full_name}</td>
                    <td class="px-6 py-4 text-sm">${student.email}</td>
                    <td class="px-6 py-4 text-sm">${student.created_at}</td>
                    <td class="px-6 py-4 text-sm">${student.borrowed_count}</td>
                    <td class="px-6 py-4 text-sm">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full ${isActive ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'}">
                            ${isActive ? 'Active' : 'Inactive'}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-sm space-x-2">
                        ${isActive ? `
                            <button onclick="openViewStudentModal(${student.id})" class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded">View</button>
                            <button onclick="openEditStudentModal(${student.id})" class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded">Edit</button>
                            <button onclick="deleteStudent(${student.id})" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded">Deactivate</button>
                        ` : ''}
                    </td>
                </tr>
            `;
        }).join('') : `<tr><td colspan="7" class="px-6 py-4 text-center text-sm text-gray-500">No students found.</td></tr>`;

        // Pagination info
        document.getElementById('paginationInfo').innerText = `Showing ${start + 1}–${Math.min(start + rowsPerPage, totalRows)} of ${totalRows}`;

        // Render pagination controls
        const pagination = document.getElementById('paginationControls');
        pagination.innerHTML = '';
        for (let i = 1; i <= totalPages; i++) {
            pagination.innerHTML += `<button onclick="gotoPage(${i})" class="px-3 py-1 rounded ${i === currentPage ? 'bg-blue-500 text-white' : 'bg-gray-200'}">${i}</button>`;
        }
    }

    function gotoPage(page) {
        currentPage = page;
        renderTable();
    }

    document.getElementById('searchInput').addEventListener('input', () => {
        currentPage = 1;
        renderTable();
    });

    function animateModal(modalId, contentId, show = true) {
        const modal = document.getElementById(modalId);
        const content = document.getElementById(contentId);
        if (show) {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            setTimeout(() => {
                content.classList.remove('opacity-0', 'scale-95');
                content.classList.add('opacity-100', 'scale-100');
            }, 10);
        } else {
            content.classList.remove('opacity-100', 'scale-100');
            content.classList.add('opacity-0', 'scale-95');
            setTimeout(() => {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }, 300);
        }
    }

    async function openViewStudentModal(id) {
        try {
            const res = await fetch(`../api/admin/get_student.php?id=${id}`);
            const student = await res.json();
            document.getElementById('viewStudentBody').innerHTML = `
                <p><strong>Name:</strong> ${student.data.full_name}</p>
                <p><strong>Email:</strong> ${student.data.email}</p>
                <p><strong>Matric Number:</strong> ${student.data.matric_no ?? 'N/A'}</p>
                <p><strong>Registered On:</strong> ${student.data.created_at}</p>
                <p><strong>Books Borrowed:</strong> ${student.data.borrowed_count}</p>
            `;
            animateModal('viewStudentModal', 'viewStudentContent', true);
        } catch {
            showToast("Failed to load student details", "error");
        }
    }

    function closeViewStudentModal() {
        animateModal('viewStudentModal', 'viewStudentContent', false);
    }

    async function openEditStudentModal(id) {
        try {
            const res = await fetch(`../api/admin/get_student.php?id=${id}`);
            const student = await res.json();
            document.getElementById('edit_student_id').value = student.data.id;
            document.getElementById('edit_full_name').value = student.data.full_name;
            document.getElementById('edit_email').value = student.data.email;
            document.getElementById('edit_matric_no').value = student.data.matric_no ?? '';
            animateModal('editStudentModal', 'editStudentContent', true);
        } catch {
            showToast("Failed to load student for editing", "error");
        }
    }

    function closeEditStudentModal() {
        animateModal('editStudentModal', 'editStudentContent', false);
    }

    document.getElementById('editStudentForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        try {
            const res = await fetch('../api/admin/update_student.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    ...Object.fromEntries(formData),
                    action: "update"
                })
            });
            const data = await res.json();
            if (data.success) {
                closeEditStudentModal();
                showToast(data.message, "success");
                fetchStudents();
            } else {
                showToast(data.message || "Failed to update student", "error");
            }
        } catch {
            showToast("Failed to update student", "error");
        }
    });

    async function deleteStudent(studentId) {
        if (!confirm("Are you sure you want to deactivate this student?")) return;
        try {
            const res = await fetch(`../api/admin/update_student.php`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ id: studentId, action: "deactivate" })
            });
            const result = await res.json();
            if (result.success) {
                showToast("Student deactivated successfully", "success");
                fetchStudents();
            } else {
               showToast(result.message || "Failed to deactivate student", "error");
            }
        } catch (err) {
            console.error(err);
            showToast("Something went wrong", "error");
        }
    }

    fetchStudents();
</script>