// General App Logic

// Modal Logic for Adding Transactions
function openAddTransactionModal() {
    const modal = document.getElementById('txModal');
    if (modal) {
        modal.classList.add('active');
        updateCategories(); // Ensure categories match selected type
    }
}

function closeAddTransactionModal() {
    const modal = document.getElementById('txModal');
    if (modal) {
        modal.classList.remove('active');
    }
}

// Update Categories Dropdown based on type radio button
function updateCategories() {
    const typeRadios = document.getElementsByName('type');
    let selectedType = 'expense';
    for (let i = 0; i < typeRadios.length; i++) {
        if (typeRadios[i].checked) {
            selectedType = typeRadios[i].value;
            break;
        }
    }

    const categorySelect = document.getElementById('category');
    if (!categorySelect) return;

    categorySelect.innerHTML = '';

    // Ensure 'categories' array exists globally (injected via PHP in the page)
    if (typeof categories !== 'undefined') {
        const filtered = categories.filter(c => c.type === selectedType);
        filtered.forEach(c => {
            const option = document.createElement('option');
            option.value = c.id;
            option.textContent = c.name;
            categorySelect.appendChild(option);
        });
    }
}

// Close modal when clicking outside of it (the backdrop)
window.onclick = function (event) {
    const modal = document.getElementById('txModal');
    if (event.target === modal) {
        closeAddTransactionModal();
    }
}

// Reliable, cross-browser JS programmatic deletion
function confirmDelete(id) {
    if (window.confirm('Are you sure you want to delete this transaction?')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = 'php/transactions.php';

        const actionInput = document.createElement('input');
        actionInput.type = 'hidden';
        actionInput.name = 'action';
        actionInput.value = 'delete_transaction';

        const idInput = document.createElement('input');
        idInput.type = 'hidden';
        idInput.name = 'id';
        idInput.value = id;

        const redirectInput = document.createElement('input');
        redirectInput.type = 'hidden';
        redirectInput.name = 'redirect';
        redirectInput.value = '../transactions.php';

        form.appendChild(actionInput);
        form.appendChild(idInput);
        form.appendChild(redirectInput);
        document.body.appendChild(form);
        form.submit();
    }
}
