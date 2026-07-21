

  function openSetupModal(timeSlot) {
    const input = document.getElementById('timeSlot');
    input.value = timeSlot;
    const modal = new bootstrap.Modal(document.getElementById('setupModal'));
    modal.show();
  }
