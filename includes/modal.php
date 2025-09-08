<?php if (isset($_SESSION['user'])): ?>
<div id="borrowModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm hidden items-center justify-center z-50 transition-opacity duration-300 ease-out">
  <div id="borrowModalContent"
       class="bg-white rounded-lg shadow-lg w-11/12 max-w-lg p-6 relative transform scale-95 opacity-0 transition-all duration-300 ease-out">
    <h2 class="text-xl font-semibold mb-4 text-gray-800">Borrow Book</h2>
    
    <form id="borrowForm" class="space-y-4">
      <input type="hidden" name="book_id" id="borrow_book_id">
      <input type="hidden" name="due_date" id="borrow_due_date">

      <div>
        <label class="block text-sm font-medium text-gray-700">Name</label>
        <input type="text" value="<?= htmlspecialchars($_SESSION['user']['full_name']) ?>" readonly
          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm bg-gray-100 sm:text-sm">
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700">Matric Number</label>
        <input type="text" value="<?= htmlspecialchars($_SESSION['user']['matric_no']) ?>" readonly
          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm bg-gray-100 sm:text-sm">
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700">Borrow Date</label>
        <input type="date" name="borrow_date" id="borrow_date"
          value="<?= date('Y-m-d') ?>" readonly
          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm bg-gray-100 sm:text-sm">
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700">Borrow Duration</label>
        <select id="borrow_duration" name="borrow_duration"
          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-blue-500 sm:text-sm" required>
          <option value="">-- Select Duration --</option>
          <option value="1">1 day</option>
          <option value="7">7 days</option>
          <option value="14">14 days</option>
          <option value="30">30 days</option>
        </select>
      </div>

      <div class="text-sm text-red-600 bg-red-50 p-2 rounded">
        <strong>Note:</strong> ₦100 fine per day if overdue.
      </div>

      <div class="flex gap-3 pt-4">
        <button type="submit"
          class="flex-1 bg-blue-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-blue-700">
          Confirm Borrow
        </button>
        <button type="button" onclick="closeBorrowModal()"
          class="flex-1 bg-gray-200 text-gray-800 px-4 py-2 rounded-lg font-semibold hover:bg-gray-300">
          Cancel
        </button>
      </div>
    </form>
  </div>
</div>

<script>
function openBorrowModal(bookId) {
  document.getElementById('borrow_book_id').value = bookId;
  const modal = document.getElementById('borrowModal');
  const content = document.getElementById('borrowModalContent');
  
  modal.classList.remove('hidden');
  modal.classList.add('flex');
  setTimeout(() => {
    content.classList.remove('opacity-0', 'scale-95');
    content.classList.add('opacity-100', 'scale-100');
  }, 10);
}

function closeBorrowModal() {
  const modal = document.getElementById('borrowModal');
  const content = document.getElementById('borrowModalContent');
  
  content.classList.remove('opacity-100', 'scale-100');
  content.classList.add('opacity-0', 'scale-95');

  setTimeout(() => {
    modal.classList.add('hidden');
    modal.classList.remove('flex');
  }, 300);
}

// Auto-set due date
document.getElementById('borrow_duration').addEventListener('change', function () {
  const days = parseInt(this.value);
  const borrowDate = new Date(document.getElementById('borrow_date').value);
  borrowDate.setDate(borrowDate.getDate() + days);
  const yyyy = borrowDate.getFullYear();
  const mm = String(borrowDate.getMonth() + 1).padStart(2, '0');
  const dd = String(borrowDate.getDate()).padStart(2, '0');
  document.getElementById('borrow_due_date').value = `${yyyy}-${mm}-${dd}`;
});

// Submit via AJAX
document.getElementById('borrowForm').addEventListener('submit', async function (e) {
  e.preventDefault();
  const formData = new FormData(this);

  function refreshBorrowRequests() {
    fetch('../includes/get_borrow_requests.php')
        .then(res => res.text())
        .then(html => {
            document.querySelector('#borrowRequestsContainer').innerHTML = html;
        })
        .catch(err => console.error(err));
  }

  try {
    const res = await fetch('../api/user/borrow_book.php', {
      method: 'POST',
      body: formData
    });
    const data = await res.json();
    console.log(data)
    if (data.success) {
      closeBorrowModal();
      showToast(data.message, "success");
      
      const qtyElem = document.querySelector(`#book-qty-${data.book_id}`);
      // if (qtyElem) {
      //   qtyElem.textContent = data.new_quantity;

      //   // Add animation classes
      //   qtyElem.classList.add("bg-yellow-300", "transition-colors", "duration-500", "px-1", "rounded");

      //   // Remove the highlight after a short delay
      //   setTimeout(() => {
      //     qtyElem.classList.remove("bg-yellow-300");
      //   }, 800);
      // }

      refreshBorrowRequests();
      
    } else {
      showToast(data.message, "error");
    }
  } catch (err) {
    showToast("Something went wrong. Please try again.", "error");
  }
});
</script>
<?php endif; ?>
