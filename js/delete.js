function openDeleteModal(name, id) {
    document.getElementById('deleteName').textContent = name;
    document.getElementById('deleteProfileID').textContent = id;
    document.getElementById('delete-id').value = id;

    const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
    modal.show();
  }

 
  const deleteModal = document.getElementById('deleteModal');
  deleteModal.addEventListener('show.bs.modal', function (event) {
    const button = event.relatedTarget;
    const id = button.getAttribute('data-id');
    const name = button.getAttribute('data-name');

    const deleteIdInput = deleteModal.querySelector('#deleteId');
    const deleteNameSpan = deleteModal.querySelector('#deleteName');

    deleteIdInput.value = id;
    deleteNameSpan.textContent = name;
  });


 
function openDeleteQualificationModal(data) {
  document.getElementById('delete-qualification-id').value = data.id || '';
  document.getElementById('delete-staff-name').textContent = data.name || '';

  var modal = new bootstrap.Modal(document.getElementById('deleteQualificationModal'));
  modal.show();
}

