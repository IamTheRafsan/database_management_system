// Modal functions
function openModal(modalId) {
  document.getElementById(modalId).style.display = "block";
}

function closeModal(modalId) {
  document.getElementById(modalId).style.display = "none";
}

// Close modal when clicking outside
window.onclick = function (event) {
  const modals = document.getElementsByClassName("modal");
  for (let i = 0; i < modals.length; i++) {
    if (event.target == modals[i]) {
      modals[i].style.display = "none";
    }
  }
};

// Book functions
function editBook(bookId) {
  // Implementation for editing a book
  alert("Edit book with ID: " + bookId);
  // You would fetch book details and populate a modal form
}

function deleteBook(bookId) {
  if (confirm("Are you sure you want to delete this book?")) {
    // Implementation for deleting a book
    alert("Delete book with ID: " + bookId);
  }
}
