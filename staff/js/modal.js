// Listen for the modal to be shown
  document.addEventListener('DOMContentLoaded', function () {
    const editModal = document.getElementById('editModal');
    editModal.addEventListener('show.bs.modal', function (event) {
      // Get the data from the button that triggered the modal
      const button = event.relatedTarget;
      const userId = button.getAttribute('data-id');
      const email = button.getAttribute('data-email');
      const password = button.getAttribute('data-password');

      // Set the form fields with the data
      document.getElementById('edit-id').value = userId;
      document.getElementById('edit-email').value = email;
      document.getElementById('edit-password').value = password;
    });
  });

