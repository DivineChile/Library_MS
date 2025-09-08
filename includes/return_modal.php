<!-- Backdrop -->
<div id="modal-backdrop" class="fixed inset-0 bg-black/50 backdrop-blur-sm hidden z-50"></div>

<!-- Modal -->
<div id="returnModal" class="fixed inset-0 flex items-center justify-center hidden z-60 p-4">
  <div class="bg-white rounded-lg shadow-lg w-full max-w-lg transform transition-all duration-300 scale-95 opacity-0"
       id="return-modal-content">
    <!-- Header -->
    <div class="flex justify-between items-center border-b px-6 py-4">
      <h2 class="text-xl font-semibold text-slate-800">Return Book</h2>
      <button onclick="closeReturnModal()" class="text-slate-500 hover:text-slate-700 text-2xl">&times;</button>
    </div>

    <!-- Body -->
    <div class="px-6 py-4 space-y-4">
      <div>
        <p class="text-sm text-slate-500">Name:</p>
        <p id="return-user-name" class="font-medium text-slate-800">—</p>
      </div>

      <div>
        <p class="text-sm text-slate-500">Matric No:</p>
        <p id="return-matric-no" class="font-medium text-slate-800">—</p>
      </div>

      <div>
        <p class="text-sm text-slate-500">Borrowed Date:</p>
        <p id="return-borrow-date" class="font-medium text-slate-800">—</p>
      </div>

      <div>
        <p class="text-sm text-slate-500">Due Date:</p>
        <p id="return-due-date" class="font-medium text-slate-800">—</p>
      </div>

      <div>
        <p class="text-sm text-slate-500">Fine:</p>
        <p id="return-fine" class="font-medium text-red-600">₦0</p>
      </div>
    </div>

    <!-- Footer -->
    <div class="flex justify-end gap-3 border-t px-6 py-4">
      <button type="button"
              onclick="closeReturnModal()"
              class="px-4 py-2 bg-slate-200 hover:bg-slate-300 text-slate-700 rounded-lg">
        Cancel
      </button>
      <form id="return-form" method="POST" class="inline">
        <input type="hidden" name="borrow_id" id="return-borrow-id">
        <button type="submit"
                class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg">
          Confirm Return
        </button>
      </form>
    </div>
  </div>
</div>

<script>
  function openReturnModal(borrowId, userName, matricNo, borrowDate, dueDate, fine) {
    // Fill modal data
    document.getElementById('return-borrow-id').value = borrowId;
    document.getElementById('return-user-name').textContent = userName;
    document.getElementById('return-matric-no').textContent = matricNo;
    document.getElementById('return-borrow-date').textContent = borrowDate;
    document.getElementById('return-due-date').textContent = dueDate;
    document.getElementById('return-fine').textContent = fine;

    // Show backdrop and modal
    const backdrop = document.getElementById('modal-backdrop');
    const modal = document.getElementById('returnModal');
    const modalContent = document.getElementById('return-modal-content');

    backdrop.classList.remove('hidden');
    modal.classList.remove('hidden');

    // Initial state for animation
    modalContent.classList.add('scale-95', 'opacity-0');

    // Trigger animation after small delay to ensure transition
    setTimeout(() => {
        modalContent.classList.remove('scale-95', 'opacity-0');
        modalContent.classList.add('scale-100', 'opacity-100');
    }, 10);
}

function closeReturnModal() {
    const backdrop = document.getElementById('modal-backdrop');
    const modal = document.getElementById('returnModal');
    const modalContent = document.getElementById('return-modal-content');

    // Reverse animation
    modalContent.classList.add('scale-95', 'opacity-0');
    modalContent.classList.remove('scale-100', 'opacity-100');

    // Hide completely after animation ends
    setTimeout(() => {
        backdrop.classList.add('hidden');
        modal.classList.add('hidden');
    }, 150);
}

</script>
