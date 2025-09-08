<?php if (isset($_SESSION['admin'])): ?>
<div id="bookModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm hidden items-center justify-center z-50 transition-opacity duration-300 ease-out">
  <div id="bookModalContent"
       class="bg-white rounded-lg shadow-lg w-11/12 max-w-lg p-6 relative transform scale-95 opacity-0 transition-all duration-300 ease-out">
    <h2 id="bookModalTitle" class="text-xl font-semibold mb-4 text-gray-800">Add New Book</h2>
    
    <form id="bookForm" class="space-y-4">
      <input type="hidden" name="book_id" id="book_id">
      <input type="hidden" name="action" id="form_action">

      <div>
        <label class="block text-sm font-medium text-gray-700">Title</label>
        <input type="text" name="title" id="title"
          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-blue-500 sm:text-sm" required>
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700">Author</label>
        <input type="text" name="author" id="author"
          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-blue-500 sm:text-sm" required>
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700">ISBN</label>
        <input type="text" name="isbn" id="isbn"
          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-blue-500 sm:text-sm">
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700">Quantity</label>
        <input type="number" name="quantity" id="quantity"
          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-blue-500 sm:text-sm" min="1" required>
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700">Category</label>
        <input type="text" name="category" id="category"
          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-blue-500 sm:text-sm">
      </div>

      <div class="flex gap-3 pt-4">
        <button type="submit"
          class="flex-1 bg-blue-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-blue-700">
          Save Book
        </button>
        <button type="button" onclick="closeBookModal()"
          class="flex-1 bg-gray-200 text-gray-800 px-4 py-2 rounded-lg font-semibold hover:bg-gray-300">
          Cancel
        </button>
      </div>
    </form>
  </div>
</div>

<script>
function openBookModal(mode = 'add', book = null) {
  const modal = document.getElementById('bookModal');
  const content = document.getElementById('bookModalContent');
  const title = document.getElementById('bookModalTitle');
  
  // Reset form
  document.getElementById('bookForm').reset();
  document.getElementById('book_id').value = '';
  document.getElementById('form_action').value = mode; // <--- sets action

  if (mode === 'edit' && book) {
    title.textContent = "Edit Book";
    document.getElementById('book_id').value = book.id;
    document.getElementById('title').value = book.title;
    document.getElementById('author').value = book.author;
    document.getElementById('isbn').value = book.isbn;
    document.getElementById('quantity').value = book.quantity;
    document.getElementById('category').value = book.category;
  } else {
    title.textContent = "Add New Book";
  }

  modal.classList.remove('hidden');
  modal.classList.add('flex');
  setTimeout(() => {
    content.classList.remove('opacity-0', 'scale-95');
    content.classList.add('opacity-100', 'scale-100');
  }, 10);
}


function closeBookModal() {
  const modal = document.getElementById('bookModal');
  const content = document.getElementById('bookModalContent');
  
  content.classList.remove('opacity-100', 'scale-100');
  content.classList.add('opacity-0', 'scale-95');

  setTimeout(() => {
    modal.classList.add('hidden');
    modal.classList.remove('flex');
  }, 300);
}

// Handle form submission via AJAX
document.getElementById('bookForm').addEventListener('submit', async function (e) {
  e.preventDefault();
  const formData = new FormData(this);

  try {
    const res = await fetch('../api/admin/book_actions.php', {
      method: 'POST',
      body: formData
    });
    const data = await res.json();

    if (data.success) {
      closeBookModal();
      showToast(data.message, "success");
      // Refresh book list
      fetchBooks();
    } else {
      showToast(data.message, "error");
    }
  } catch (err) {
    showToast("Something went wrong. Please try again.", "error");
  }
});
</script>
<?php endif; ?>
