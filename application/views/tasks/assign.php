<div class="container-fluid py-4">
    <div class="row">
        <div class="col-md-8 mx-auto">
            <div class="card mb-4">
                <div class="card-header pb-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <h6>Assign Task</h6>
                        <a href="<?php echo site_url('tasks'); ?>" class="btn btn-sm btn-secondary">
                            <i class="fas fa-arrow-left me-1"></i> Back to Tasks
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <?php if (validation_errors()): ?>
                        <div class="alert alert-danger">
                            <?php echo validation_errors(); ?>
                        </div>
                    <?php endif; ?>

                    <?php if (isset($error_message) && !empty($error_message)): ?>
                        <div class="alert alert-danger">
                            <?php echo $error_message; ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (isset($task)): ?>
                    <div class="task-details mb-4">
                        <h5>Task Details</h5>
                        <div class="card bg-light">
                            <div class="card-body">
                                <h6 class="card-title"><?php echo $task->title; ?></h6>
                                <p class="card-text"><?php echo $task->description; ?></p>
                                <span class="badge bg-<?php 
                                    echo $task->status === 'pending' ? 'warning' : 
                                         ($task->status === 'in_progress' ? 'info' : 'success'); 
                                ?>">
                                    <?php 
                                        echo $task->status === 'pending' ? 'Pending' : 
                                             ($task->status === 'in_progress' ? 'In Progress' : 'Completed'); 
                                    ?>
                                </span>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <form id="assignTaskForm"  method="post" action="<?php echo site_url('tasks/assign/' . (isset($task) ? $task->id : '')); ?>">
                        <?php echo form_hidden($this->security->get_csrf_token_name(), $this->security->get_csrf_hash()); ?>
                        
                        <?php if (!isset($task)): ?>
                        <div class="mb-3">
                            <label for="task_id" class="form-label">Select Task</label>
                            <select class="form-select" id="task_id" name="task_id" required>
                                <option value="">-- Select Task --</option>
                                <?php foreach ($tasks as $task_item): ?>
                                    <option value="<?php echo $task_item->id; ?>">
                                        <?php echo $task_item->title; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <?php else: ?>
                        <input type="hidden" name="task_id" value="<?php echo $task->id; ?>">
                        <?php endif; ?>
                        
                        <div class="mb-3">
                            <label for="session_id" class="form-label">Select Employee Session</label>
                            <select class="form-select" id="session_id" name="session_id" required>
                                <option value="">-- Select Employee Session --</option>
                                <?php if (isset($active_sessions) && !empty($active_sessions)): ?>
                                    <?php foreach ($active_sessions as $session): ?>
                                        <option value="<?php echo $session->id; ?>">
                                            <?php echo $session->employee_name; ?> - Started: <?php echo date('M d, Y H:i', strtotime($session->start_time)); ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                        
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <button type="submit" class="btn btn-primary">Assign Task</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Task Assignment Success Modal -->
<div class="modal fade" id="taskAssignmentModal" tabindex="-1" aria-labelledby="taskAssignmentModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="taskAssignmentModalLabel">Task Assigned Successfully</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-success">
                    <p><strong>The task has been successfully assigned!</strong></p>
                    <hr>
                    <p><strong>Task:</strong> <?php echo $this->session->flashdata('task_title'); ?></p>
                    <p><strong>Assigned to:</strong> <?php echo $this->session->flashdata('employee_name'); ?></p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    <?php if($this->session->flashdata('task_assigned')): ?>
    var taskAssignmentModal = new bootstrap.Modal(document.getElementById('taskAssignmentModal'));
    taskAssignmentModal.show();
    <?php endif; ?>
});
</script> 