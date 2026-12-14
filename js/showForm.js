const addBtn = document.querySelector('#add-btn');
const form = document.querySelector('.add-file');
const closeBtn = document.querySelector('#close-btn');

addBtn.addEventListener('click', () => {
    form.classList.add('active');
});

closeBtn.addEventListener('click', () => {
    form.classList.remove('active');
});