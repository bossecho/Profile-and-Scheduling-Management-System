function openModal() {
  const modal = new bootstrap.Modal(document.getElementById('profileModal'));
  modal.show();
}



document.addEventListener('DOMContentLoaded', function () {
  const editButtons = document.querySelectorAll('.edit-btn');

  editButtons.forEach(button => {
    button.addEventListener('click', function () {
      // Populate input fields
      document.getElementById('edit-id').value = this.dataset.id;
      document.getElementById('edit-name').value = this.dataset.name;
      document.getElementById('edit-email').value = this.dataset.email;
      document.getElementById('edit-contact').value = this.dataset.contact;
      document.getElementById('edit-department').value = this.dataset.department;
      document.getElementById('edit-skills').value = this.dataset.skills;
      document.getElementById('edit-experience').value = this.dataset.experience;

      // Set role in select dropdown
      const roleSelect = document.getElementById('edit-role');
      const roleValue = this.dataset.role;
      for (let i = 0; i < roleSelect.options.length; i++) {
        roleSelect.options[i].selected = roleSelect.options[i].value === roleValue;
      }
    });
  });
});


function openEditScheduleModal(rowData) {
  document.getElementById('edit-id').value = rowData.id;
  document.getElementById('edit-name').value = rowData.staff_teacher_name;
  document.getElementById('edit-day').value = rowData.day;
  document.getElementById('edit-subject').value = rowData.subject;
  document.getElementById('edit-room').value = rowData.room;
  document.getElementById('edit-time-slot').value = rowData.time_slot;

  // Show Bootstrap modal
  let modal = new bootstrap.Modal(document.getElementById('editScheduleModal'));
  modal.show();
}

 // Handle Edit Qualification Modal
 
 function openEditQualificationModal(data) {
  // Populate the form fields with the data from the row
  document.getElementById('edit-qualification-id').value = data.qualification_id;
  document.getElementById('edit-degree').value = data.degree;
  document.getElementById('edit-certification').value = data.certification;
  document.getElementById('edit-license').value = data.license;
  document.getElementById('edit-staff-name').value = data.staff_teacher_name;

  // Show the modal using Bootstrap's modal API
  const modal = new bootstrap.Modal(document.getElementById('editQualificationModal'));
  modal.show();
}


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

