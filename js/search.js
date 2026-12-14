const searchInput = document.querySelector('#search');
const fileNames = document.querySelectorAll('.files');

searchInput.addEventListener('input', function() {
    const searchTerm = this.value.toLowerCase().trim();

    fileNames.forEach((name) => {
        const fileName = name.querySelector('p.file-name').textContent.toLowerCase();

        if (fileName.includes(searchTerm)) {
            name.style.display = '';
        } else {
            name.style.display = 'none';
        }
    });
});