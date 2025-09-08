<!-- toast.php -->
<div id="toast-container" class="fixed top-5 right-5 space-y-2 z-50"></div>

<script>
function showToast(message, type = "success") {
  const container = document.getElementById("toast-container");
  const toast = document.createElement("div");

  // Colors based on type
  let bgColor, textColor, icon;
  switch(type) {
    case "success":
      bgColor = "bg-green-600"; textColor = "text-white"; icon = "✅";
      break;
    case "error":
      bgColor = "bg-red-600"; textColor = "text-white"; icon = "❌";
      break;
    case "warning":
      bgColor = "bg-yellow-500"; textColor = "text-black"; icon = "⚠️";
      break;
    case "info":
      bgColor = "bg-blue-600"; textColor = "text-white"; icon = "ℹ️";
      break;
    default:
      bgColor = "bg-gray-600"; textColor = "text-white"; icon = "🔔";
  }

  toast.className = `${bgColor} ${textColor} px-4 py-2 rounded-lg shadow-lg flex items-center justify-between space-x-3 animate-fade-in-up min-w-[250px] max-w-[350px]`;

  toast.innerHTML = `
    <div class="flex items-center space-x-2">
      <span>${icon}</span>
      <span class="text-sm font-medium">${message}</span>
    </div>
    <button class="text-lg font-bold hover:opacity-75 focus:outline-none">&times;</button>
  `;

  // Close button click event
  toast.querySelector("button").addEventListener("click", () => {
    toast.remove();
  });

  container.appendChild(toast);

  // Auto remove after 3 seconds
  setTimeout(() => {
    if (toast.parentNode) {
      toast.classList.add("opacity-0", "translate-y-2");
      setTimeout(() => toast.remove(), 300);
    }
  }, 3000);
}
</script>

<style>
@keyframes fade-in-up {
  from { opacity: 0; transform: translateY(10px); }
  to { opacity: 1; transform: translateY(0); }
}
.animate-fade-in-up {
  animation: fade-in-up 0.3s ease-out;
}
</style>
