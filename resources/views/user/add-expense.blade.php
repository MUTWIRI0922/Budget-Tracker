<style>
    .modal {
        z-index: 10002;
    }
    #expenseCategory option {
        font-size: 0.9rem;
    }
    #expenseCategory option:hover {
        background-color: #1ff111;
    }    
    #expenseCategory option:checked {
        background-color: #1ff111;
    }
</style>
<div class="modal fade" id="addExpenseModal" tabindex="-1" aria-labelledby="addExpenseModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addExpenseModalLabel">Add Expense</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form method="POST" action="">
                    @csrf
                    <div class="mb-3">
                        <label for="expenseName" class="form-label">Expense Name</label>
                        <input type="text" class="form-control" id="expenseName" name="name" required>
                    </div>

                    <div class="mb-3">
                        <label for="expenseCategory" class="form-label">Category</label>
                        <select class="form-select" id="expenseCategory" name="category_id" required>
                            <option value="">Select a category</option>
                            <option value="food">Food</option>
                            <option value="rent">Rent</option>
                            <option value="transport">Transport</option>
                            <option value="clothing">Clothing</option>
                            <option value="healthcare">Healthcare</option>
                            <option value="entertainment">Entertainment</option>
                            <option value="utilities">Utilities</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="expenseAmount" class="form-label">Amount</label>
                        <input type="number" step="0.01" class="form-control" id="expenseAmount" name="amount" required>
                    </div>                    
                    <button type="submit" class="btn btn-success">Save Expense</button>
                </form>
            </div>
        </div>
    </div>

</div>