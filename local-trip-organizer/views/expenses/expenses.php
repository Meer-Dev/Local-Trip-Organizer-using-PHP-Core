<?php
$page_title = 'Expenses - ' . $trip['title'];
require_once __DIR__ . '/../includes/header.php';
?>

<div class="container py-4">
    <!-- Trip Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1"><?php echo htmlspecialchars($trip['title']); ?></h3>
            <p class="text-muted mb-0">
                <a href="<?php echo APP_URL; ?>/index.php?page=view_trip&id=<?php echo $trip['id']; ?>" class="text-decoration-none">
                    <i class="fas fa-arrow-left me-1"></i> Back to Trip
                </a>
            </p>
        </div>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addExpenseModal">
            <i class="fas fa-plus-circle me-2"></i> Add Expense
        </button>
    </div>
    
    <!-- Summary Cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <h5 class="fw-bold text-primary mb-1"><?php echo formatCurrency($trip['budget']); ?></h5>
                    <p class="text-muted small mb-0">Total Budget</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <h5 class="fw-bold text-danger mb-1"><?php echo formatCurrency($total_expenses); ?></h5>
                    <p class="text-muted small mb-0">Total Spent</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <h5 class="fw-bold text-success mb-1"><?php echo formatCurrency($trip['budget'] - $total_expenses); ?></h5>
                    <p class="text-muted small mb-0">Remaining</p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row">
        <!-- Expense List -->
        <div class="col-lg-8 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="fw-bold mb-0">Expense History</h5>
                </div>
                <div class="card-body">
                    <?php if (empty($expenses)): ?>
                        <div class="text-center py-5">
                            <i class="fas fa-wallet fa-3x text-muted mb-3"></i>
                            <p class="text-muted">No expenses recorded yet</p>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Category</th>
                                        <th>Description</th>
                                        <th>Amount</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($expenses as $expense): ?>
                                        <tr>
                                            <td><?php echo formatDate($expense['expense_date'], 'd M'); ?></td>
                                            <td>
                                                <i class="fas <?php echo getCategoryIcon($expense['category']); ?> me-1" style="color: <?php echo getCategoryColor($expense['category']); ?>"></i>
                                                <?php echo ucfirst($expense['category']); ?>
                                            </td>
                                            <td><?php echo htmlspecialchars($expense['description'] ?? '-'); ?></td>
                                            <td class="fw-bold"><?php echo formatCurrency($expense['amount']); ?></td>
                                            <td>
                                                <button class="btn btn-sm btn-outline-danger" onclick="deleteExpense(<?php echo $expense['id']; ?>)">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- Category Breakdown -->
        <div class="col-lg-4 mb-4">
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="fw-bold mb-0">By Category</h5>
                </div>
                <div class="card-body">
                    <?php if (!empty($expense_summary)): ?>
                        <?php foreach ($expense_summary as $category): ?>
                            <div class="mb-3">
                                <div class="d-flex justify-content-between mb-1">
                                    <span>
                                        <i class="fas <?php echo getCategoryIcon($category['category']); ?> me-1" style="color: <?php echo getCategoryColor($category['category']); ?>"></i>
                                        <?php echo ucfirst($category['category']); ?>
                                    </span>
                                    <span class="fw-bold"><?php echo formatCurrency($category['total']); ?></span>
                                </div>
                                <div class="progress" style="height: 8px;">
                                    <div class="progress-bar" style="width: <?php echo ($category['total'] / $total_expenses * 100); ?>%; background-color: <?php echo getCategoryColor($category['category']); ?>"></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-muted text-center">No data</p>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Group Members -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="fw-bold mb-0">Group Members</h5>
                        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#addMemberModal">
                            <i class="fas fa-plus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <?php if (!empty($members)): ?>
                        <?php foreach ($members as $member): ?>
                            <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom">
                                <div>
                                    <div class="fw-semibold"><?php echo htmlspecialchars($member['name']); ?></div>
                                    <?php if ($member['is_owner']): ?>
                                        <small class="text-primary">Owner</small>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-muted small">No members added</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Expense Modal -->
<div class="modal fade" id="addExpenseModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Add Expense</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="addExpenseForm" onsubmit="event.preventDefault(); addExpenseSubmit();">
                <div class="modal-body">
                    <input type="hidden" name="trip_id" value="<?php echo $trip['id']; ?>">
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Category *</label>
                        <select class="form-select" name="category" required>
                            <option value="food">Food</option>
                            <option value="transport">Transport</option>
                            <option value="hotel">Hotel</option>
                            <option value="shopping">Shopping</option>
                            <option value="entertainment">Entertainment</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Amount (PKR) *</label>
                        <input type="number" class="form-control" name="amount" step="0.01" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Description</label>
                        <textarea class="form-control" name="description" rows="2"></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Date *</label>
                        <input type="date" class="form-control" name="expense_date" value="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add Expense</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Add Member Modal -->
<div class="modal fade" id="addMemberModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Add Group Member</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="addMemberForm" onsubmit="event.preventDefault(); addMemberSubmit();">
                <div class="modal-body">
                    <input type="hidden" name="trip_id" value="<?php echo $trip['id']; ?>">
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Name *</label>
                        <input type="text" class="form-control" name="name" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email</label>
                        <input type="email" class="form-control" name="email">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Phone</label>
                        <input type="tel" class="form-control" name="phone">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add Member</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function addExpenseSubmit() {
    const formData = new FormData(document.getElementById('addExpenseForm'));
    addExpense(formData);
}

function addMemberSubmit() {
    const formData = new FormData(document.getElementById('addMemberForm'));
    $.ajax({
        url: '<?php echo APP_URL; ?>/index.php?page=api&endpoint=add_member',
        method: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                showToast(response.message, 'success');
                location.reload();
            } else {
                showToast(response.message, 'error');
            }
        }
    });
}
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
