<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}

require_once 'config/db.php';

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

// Fetch tasks
$stmt = $conn->prepare("SELECT id, title, description, is_done, created_at FROM tasks WHERE user_id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$tasks = $result->fetch_all(MYSQLI_ASSOC);

$completed_count = 0;
foreach ($tasks as $task) {
    if ($task['is_done']) {
        $completed_count++;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Todo List - Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="dashboard-page">
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
        <div class="container-lg">
            <a class="navbar-brand brand-title" href="#">✨ My Todo List</a>
            <div class="ms-auto d-flex align-items-center gap-2">
                <span class="text-muted">Welcome, <strong><?php echo htmlspecialchars($username); ?></strong></span>
                <a href="logout.php" class="btn btn-outline-danger btn-sm">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container-lg py-5">
        <!-- Stats Section -->
        <div class="row mb-5">
            <div class="col-md-6">
                <div class="stat-card">
                    <div class="stat-number"><?php echo count($tasks); ?></div>
                    <div class="stat-label">Total Tasks</div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="stat-card completed">
                    <div class="stat-number"><?php echo $completed_count; ?></div>
                    <div class="stat-label">Completed</div>
                </div>
            </div>
        </div>

        <!-- Add Task Section -->
        <div class="card task-card mb-4">
            <div class="card-body">
                <h5 class="card-title mb-3">Add New Task</h5>
                <form id="addTaskForm">
                    <div class="mb-3">
                        <input type="text" id="taskTitle" class="form-control" placeholder="Task title..." required>
                    </div>
                    <div class="mb-3">
                        <textarea id="taskDescription" class="form-control" placeholder="Task description (optional)" rows="2"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Add Task</button>
                </form>
            </div>
        </div>

        <!-- Tasks List -->
        <div id="tasksList">
            <?php if (empty($tasks)): ?>
                <div class="text-center py-5">
                    <p class="text-muted">No tasks yet. Add one to get started! 🎉</p>
                </div>
            <?php else: ?>
                <?php foreach ($tasks as $task): ?>
                    <div class="card task-card task-item mb-3" data-task-id="<?php echo $task['id']; ?>">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start">
                                <div class="flex-grow-1">
                                    <div class="form-check">
                                        <input class="form-check-input task-checkbox" type="checkbox" id="task_<?php echo $task['id']; ?>" <?php echo $task['is_done'] ? 'checked' : ''; ?> data-task-id="<?php echo $task['id']; ?>">
                                        <label class="form-check-label <?php echo $task['is_done'] ? 'completed' : ''; ?>" for="task_<?php echo $task['id']; ?>">
                                            <h6 class="mb-1"><?php echo htmlspecialchars($task['title']); ?></h6>
                                            <?php if (!empty($task['description'])): ?>
                                                <p class="text-muted small mb-0"><?php echo htmlspecialchars($task['description']); ?></p>
                                            <?php endif; ?>
                                        </label>
                                    </div>
                                    <small class="text-muted d-block mt-2">
                                        <?php echo date('M d, Y', strtotime($task['created_at'])); ?>
                                    </small>
                                </div>
                                <div class="btn-group ms-2" role="group">
                                    <button type="button" class="btn btn-sm btn-outline-warning edit-task" data-task-id="<?php echo $task['id']; ?>" data-title="<?php echo htmlspecialchars($task['title']); ?>" data-description="<?php echo htmlspecialchars($task['description'] ?? ''); ?>">Edit</button>
                                    <button type="button" class="btn btn-sm btn-outline-danger delete-task" data-task-id="<?php echo $task['id']; ?>">Delete</button>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Edit Modal -->
    <div class="modal fade" id="editModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Task</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="editTaskForm">
                        <input type="hidden" id="editTaskId">
                        <div class="mb-3">
                            <label for="editTaskTitle" class="form-label">Title</label>
                            <input type="text" class="form-control" id="editTaskTitle" required>
                        </div>
                        <div class="mb-3">
                            <label for="editTaskDescription" class="form-label">Description</label>
                            <textarea class="form-control" id="editTaskDescription" rows="2"></textarea>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="saveEditBtn">Save</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/script.js"></script>
</body>
</html>
