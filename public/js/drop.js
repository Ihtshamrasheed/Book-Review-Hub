// public/js/drop.js
// This file contains your original JavaScript for the genre modal and image dropzone.
// No changes are needed, but it should be placed in `public/js/`.

document.addEventListener('DOMContentLoaded', function () {
    const dropzone = document.getElementById('coverDropzone');
    const input = document.querySelector('input[name="cover_image"]'); // More specific selector
  
    if (!dropzone || !input) return;

    dropzone.addEventListener('click', () => input.click());
  
    dropzone.addEventListener('dragover', (e) => {
      e.preventDefault();
      dropzone.classList.add('dragover');
    });
  
    dropzone.addEventListener('dragleave', () => {
      dropzone.classList.remove('dragover');
    });
  
    dropzone.addEventListener('drop', (e) => {
      e.preventDefault();
      dropzone.classList.remove('dragover');
      const file = e.dataTransfer.files[0];
      if (file && file.type.startsWith('image/')) {
        input.files = e.dataTransfer.files;
        // You can add a preview function here if desired
      }
    });
});
  
document.addEventListener('DOMContentLoaded', function () {
    const openBtn = document.getElementById('openGenreModal');
    const closeBtn = document.getElementById('closeGenreModal');
    const modal = document.getElementById('genreModal');
    const checkboxes = document.querySelectorAll('.genre-checkbox');
    const genreInput = document.getElementById('genreInput');
    const selectedGenresDisplay = document.getElementById('selectedGenres');

    if (!openBtn) return;

    let existingGenres = genreInput.value.split(',').map(g => g.trim()).filter(g => g !== "");

    checkboxes.forEach(cb => {
        if (existingGenres.includes(cb.value)) {
            cb.checked = true;
        }
    });

    openBtn.addEventListener('click', () => modal.style.display = 'block');

    closeBtn.addEventListener('click', () => {
        modal.style.display = 'none';
        const selected = Array.from(checkboxes)
            .filter(cb => cb.checked)
            .map(cb => cb.value);

        genreInput.value = selected.join(', ');

        selectedGenresDisplay.innerHTML = '';
        selected.forEach(genre => {
            const span = document.createElement('span');
            span.className = 'badge badge-primary mr-1';
            span.innerText = genre;
            selectedGenresDisplay.appendChild(span);
        });
    });

    window.onclick = function (e) {
        if (e.target == modal) {
            modal.style.display = "none";
        }
    };
});