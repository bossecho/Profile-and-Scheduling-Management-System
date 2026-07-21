
  // Get references to the input, buttons, and table body
  const searchInput = document.getElementById('searchInput');
  const searchBtn = document.getElementById('searchBtn');
  const clearBtn = document.getElementById('clearBtn');
  const table = document.getElementById('searchtable');
  const tbody = document.getElementById('schedule-tbody');

  // Event listener for the "Search" button click
  searchBtn.addEventListener('click', function() {
    let searchTerm = searchInput.value.toLowerCase();
    filterTable(searchTerm);
  });

  // Event listener for the "Clear" button click
  clearBtn.addEventListener('click', function() {
    searchInput.value = '';
    filterTable('');
  });

  // Function to filter the table rows based on the search term
  function filterTable(searchTerm) {
    const rows = tbody.getElementsByTagName('tr');
    for (let i = 0; i < rows.length; i++) {
      const cells = rows[i].getElementsByTagName('td');
      let rowText = '';
      
      // Concatenate text from all cells in the row (except the action column)
      for (let j = 0; j < cells.length - 1; j++) {
        rowText += cells[j].textContent.toLowerCase();
      }

      // Check if the row contains the search term
      if (rowText.includes(searchTerm)) {
        rows[i].style.display = ''; // Show the row if it matches
      } else {
        rows[i].style.display = 'none'; // Hide the row if it doesn't match
      }
    }
  }

  // Event listener for real-time search (optional, if you want search as you type)
  searchInput.addEventListener('input', function() {
    let searchTerm = searchInput.value.toLowerCase();
    filterTable(searchTerm);
  });

