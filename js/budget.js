function openBudgetModal() {
    document.getElementById('budgetModal').classList.add('active');
}

function closeBudgetModal() {
    document.getElementById('budgetModal').classList.remove('active');
    document.getElementById('limit_amount').value = '';
}

function editBudget(categoryId, currentLimit) {
    document.getElementById('budget_category').value = categoryId;
    document.getElementById('limit_amount').value = currentLimit > 0 ? currentLimit : '';
    openBudgetModal();
}

document.addEventListener('click', function(event) {
    const modal = document.getElementById('budgetModal');
    if (event.target === modal) {
        closeBudgetModal();
    }
});
