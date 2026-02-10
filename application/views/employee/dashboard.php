<!-- Include jQuery directly at the start of the page to ensure availability -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    // Check if jQuery is loaded
    if (typeof jQuery !== 'undefined') {
        console.log('jQuery is loaded!');
    } else {
        console.log('jQuery is not loaded!');
    }
</script>

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <?php if ($this->session->flashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?php echo $this->session->flashdata('success'); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            
            <?php if ($this->session->flashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?php echo $this->session->flashdata('error'); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Active Session Card -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header pb-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <h6>Current Work Session</h6>
                        <?php if (empty($active_session)): ?>
                            <a href="<?php echo site_url('employeedashboard/start_session'); ?>" class="btn btn-sm btn-success">
                                <i class="fas fa-play me-1"></i> Start Session
                            </a>
                        <?php else: ?>
                            <button type="button" class="btn btn-sm btn-danger" id="endSessionBtn">
                                <i class="fas fa-stop me-1"></i> End Session
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="card-body">
                    <?php if (empty($active_session)): ?>
                        <div class="alert alert-info">
                            <p class="mb-0">No active work session. Click the "Start Session" button to begin tracking your work time.</p>
                        </div>
                    <?php else: ?>
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>Started at:</strong> <?php echo date('M d, Y H:i', strtotime($active_session->start_time)); ?></p>
                                <p><strong>Duration:</strong> <span id="session-duration">Calculating...</span></p>
                                <p><strong>Status:</strong> <span class="badge bg-success">Active</span></p>
                            </div>
                            <div class="col-md-6">
                                <div id="session-timer" class="text-center py-2 mb-3"
                                     data-start-time="<?php echo strtotime($active_session->start_time) * 1000; ?>">
                                    <h4 class="timer">00:00:00</h4>
                                </div>
                                <div class="row task-stats">
                                    <div class="col-6">
                                        <div class="stat-box border rounded p-2 text-center">
                                            <span class="d-block mb-1">Tasks Completed</span>
                                            <span class="badge bg-success fs-6" id="completed-tasks-count">
                                                <?php 
                                                    $completed = 0;
                                                    if (!empty($assigned_tasks)) {
                                                        foreach($assigned_tasks as $task) {
                                                            if ($task->status === 'completed') {
                                                                $completed++;
                                                            }
                                                        }
                                                    }
                                                    echo $completed;
                                                ?>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="stat-box border rounded p-2 text-center">
                                            <span class="d-block mb-1">Active Tasks</span>
                                            <span class="badge bg-info fs-6" id="active-tasks-count">
                                                <?php 
                                                    $active = 0;
                                                    if (!empty($assigned_tasks)) {
                                                        foreach($assigned_tasks as $task) {
                                                            if ($task->status === 'pending' || $task->status === 'in_progress') {
                                                                $active++;
                                                            }
                                                        }
                                                    }
                                                    echo $active;
                                                ?>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Task Status Summary Card -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header pb-0">
                    <h6>Task Status Summary</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 col-6 mb-3">
                            <div class="card bg-light h-100">
                                <div class="card-body text-center">
                                    <h3 class="text-primary" id="total-tasks-count">
                                        <?php echo !empty($assigned_tasks) ? count($assigned_tasks) : 0; ?>
                                    </h3>
                                    <p class="mb-0 text-muted">Total Tasks</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 col-6 mb-3">
                            <div class="card bg-light h-100">
                                <div class="card-body text-center">
                                    <h3 class="text-success" id="completed-tasks-display">
                                        <?php echo $completed; ?>
                                    </h3>
                                    <p class="mb-0 text-muted">Completed</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 col-6 mb-3">
                            <div class="card bg-light h-100">
                                <div class="card-body text-center">
                                    <h3 class="text-info" id="in-progress-tasks-count">
                                        <?php 
                                            $in_progress = 0;
                                            if (!empty($assigned_tasks)) {
                                                foreach($assigned_tasks as $task) {
                                                    if ($task->status === 'in_progress') {
                                                        $in_progress++;
                                                    }
                                                }
                                            }
                                            echo $in_progress;
                                        ?>
                                    </h3>
                                    <p class="mb-0 text-muted">In Progress</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 col-6 mb-3">
                            <div class="card bg-light h-100">
                                <div class="card-body text-center">
                                    <h3 class="text-warning" id="pending-tasks-count">
                                        <?php 
                                            $pending = 0;
                                            if (!empty($assigned_tasks)) {
                                                foreach($assigned_tasks as $task) {
                                                    if ($task->status === 'pending') {
                                                        $pending++;
                                                    }
                                                }
                                            }
                                            echo $pending;
                                        ?>
                                    </h3>
                                    <p class="mb-0 text-muted">Pending</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Assigned Tasks Card -->
    <?php if (!empty($assigned_tasks)): ?>
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header pb-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <h6>Your Tasks</h6>
                        <?php if (!empty($active_session)): ?>
                        <span class="badge bg-success">Active Session</span>
                        <?php else: ?>
                        <span class="badge bg-warning">No Active Session</span>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table align-items-center mb-0">
                            <thead>
                                <tr>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Task</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Status</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Notes</th>
                                    <th class="text-secondary opacity-7">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($assigned_tasks as $task): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex px-2 py-1">
                                            <div class="d-flex flex-column justify-content-center">
                                                <h6 class="mb-0 text-sm"><?php echo $task->title; ?></h6>
                                                <p class="text-xs text-secondary mb-0">
                                                    <?php echo substr($task->description, 0, 100) . (strlen($task->description) > 100 ? '...' : ''); ?>
                                                </p>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-<?php 
                                            echo $task->status === 'pending' ? 'warning' : 
                                                 ($task->status === 'in_progress' ? 'info' : 'success'); 
                                        ?>">
                                            <?php 
                                                echo $task->status === 'pending' ? 'Pending' : 
                                                     ($task->status === 'in_progress' ? 'In Progress' : 'Completed'); 
                                            ?>
                                        </span>
                                    </td>
                                    <td>
                                        <p class="text-xs mb-0">
                                            <?php echo !empty($task->notes) ? $task->notes : '-'; ?>
                                        </p>
                                    </td>
                                    <td class="align-middle">
                                        <button type="button" class="btn btn-sm btn-primary task-update-btn"
                                                data-task-id="<?php echo $task->id; ?>"
                                                data-task-title="<?php echo $task->title; ?>"
                                                data-task-status="<?php echo $task->status; ?>"
                                                data-task-notes="<?php echo isset($task->notes) ? $task->notes : ''; ?>">
                                            Update
                                        </button>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Tasks Pagination -->
                    <?php if(isset($tasks_pagination) && !empty($tasks_pagination)): ?>
                    <div class="d-flex justify-content-center mt-3">
                        <?php echo $tasks_pagination; ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Recent Work Sessions Card -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header pb-0">
                    <h6>Recent Work Sessions</h6>
                </div>
                <div class="card-body">
                    <?php if (empty($recent_sessions)): ?>
                        <div class="alert alert-info">
                            <p class="mb-0">No work sessions recorded yet.</p>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table align-items-center mb-0">
                                <thead>
                                    <tr>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Date</th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Start Time</th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">End Time</th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Duration</th>
                                        <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Status</th>
                                        <th class="text-secondary opacity-7">Details</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recent_sessions as $session): ?>
                                    <tr>
                                        <td>
                                            <div class="d-flex px-2 py-1">
                                                <div class="d-flex flex-column justify-content-center">
                                                    <h6 class="mb-0 text-sm"><?php echo date('M d, Y', strtotime($session->start_time)); ?></h6>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <p class="text-xs font-weight-bold mb-0"><?php echo date('H:i', strtotime($session->start_time)); ?></p>
                                        </td>
                                        <td>
                                            <p class="text-xs font-weight-bold mb-0">
                                                <?php 
                                                if (!empty($session->end_time)) {
                                                    echo date('H:i', strtotime($session->end_time));
                                                } else {
                                                    echo $session->status === 'active' ? 'Active' : 'N/A';
                                                }
                                                ?>
                                            </p>
                                        </td>
                                        <td>
                                            <p class="text-xs font-weight-bold mb-0">
                                                <?php 
                                                if (!empty($session->start_time) && !empty($session->end_time)) {
                                                    $start = new DateTime($session->start_time);
                                                    $end = new DateTime($session->end_time);
                                                    $interval = $start->diff($end);
                                                    echo sprintf('%02d:%02d:%02d', 
                                                        $interval->h + ($interval->days * 24), 
                                                        $interval->i, 
                                                        $interval->s);
                                                } elseif (!empty($session->start_time) && $session->status === 'active') {
                                                    // For active sessions, calculate against current time
                                                    $start = new DateTime($session->start_time);
                                                    $end = new DateTime(); // Current time
                                                    $interval = $start->diff($end);
                                                    echo sprintf('%02d:%02d:%02d', 
                                                        $interval->h + ($interval->days * 24), 
                                                        $interval->i, 
                                                        $interval->s) . ' (ongoing)';
                                                } else {
                                                    echo '-';
                                                }
                                                ?>
                                            </p>
                                        </td>
                                        <td class="align-middle text-center text-sm">
                                            <span class="badge bg-<?php echo $session->status === 'active' ? 'success' : 'secondary'; ?>">
                                                <?php echo ucfirst($session->status); ?>
                                            </span>
                                        </td>
                                        <td class="align-middle">
                                            <a href="<?php echo site_url('employeedashboard/session_details/' . $session->id); ?>" class="btn btn-link text-secondary mb-0">
                                                <i class="fas fa-eye"></i> View
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                            
                            <!-- Sessions Pagination -->
                            <?php if(isset($sessions_pagination) && !empty($sessions_pagination)): ?>
                            <div class="d-flex justify-content-center mt-3">
                                <?php echo $sessions_pagination; ?>
                            </div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Update Task Modal -->
<div class="modal fade" id="updateTaskModal" tabindex="-1" aria-labelledby="updateTaskModalLabel" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="updateTaskModalLabel">Update Task Status</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="updateTaskForm" method="post" action="<?php echo site_url('employeedashboard/update_task_status'); ?>">
                    <?php echo form_hidden($this->security->get_csrf_token_name(), $this->security->get_csrf_hash()); ?>
                    <input type="hidden" id="task_id" name="task_id">
                    
                    <div class="mb-3">
                        <label for="task_title" class="form-label">Task</label>
                        <input type="text" class="form-control" id="task_title" readonly>
                    </div>
                    
                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status">
                            <option value="pending">Pending</option>
                            <option value="in_progress">In Progress</option>
                            <option value="completed">Completed</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="notes" class="form-label">Notes</label>
                        <textarea class="form-control" id="notes" name="notes" rows="3"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="saveTaskBtn">Save Changes</button>
            </div>
        </div>
    </div>
</div>

<!-- Work Duration Modal -->
<div class="modal fade" id="workDurationModal" tabindex="-1" aria-labelledby="workDurationModalLabel" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="workDurationModalLabel">Work Session Completed</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-4">
                    <i class="fas fa-check-circle text-success" style="font-size: 4rem;"></i>
                    <h3 class="mt-3 text-primary">THANK YOU!</h3>
                </div>
                <h5 class="text-center mb-4">Your work session has been completed successfully!</h5>
                
                <div class="card bg-light mb-3">
                    <div class="card-body">
                        <div class="row mb-2">
                            <div class="col-5 text-muted">Start Time:</div>
                            <div class="col-7 fw-bold" id="session-start-time">
                                <?php echo $this->session->flashdata('session_start_time') ? date('M d, Y H:i:s', strtotime($this->session->flashdata('session_start_time'))) : ''; ?>
                            </div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-5 text-muted">End Time:</div>
                            <div class="col-7 fw-bold" id="session-end-time">
                                <?php echo $this->session->flashdata('session_end_time') ? date('M d, Y H:i:s', strtotime($this->session->flashdata('session_end_time'))) : ''; ?>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-5 text-muted">Total Duration:</div>
                            <div class="col-7 fw-bold" id="session-total-duration">
                                <?php echo $this->session->flashdata('work_duration'); ?>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="mt-4 text-center">
                    <p class="text-muted">You will be automatically redirected to the login page.</p>
                    <div class="progress">
                        <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" style="width: 0%"></div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" onclick="window.location.href='<?php echo site_url("auth/login"); ?>'">
                    Login Again
                </button>
            </div>
        </div>
    </div>
</div>

<script>
// Use jQuery for better browser compatibility
$(document).ready(function() {
    console.log('jQuery document ready');
    
    // Check if duration modal should be shown
    <?php if ($this->session->flashdata('show_duration_modal')): ?>
    console.log('Show duration modal from flashdata');
    var workDurationModal = new bootstrap.Modal(document.getElementById('workDurationModal'));
    workDurationModal.show();
    <?php endif; ?>
    
    // Set up End Session button
    $('#endSessionBtn').on('click', function() {
        console.log('End Session button clicked');
        if (confirm('Are you sure you want to end your work session and log out?')) {
            // Show loading overlay
            showLoadingOverlay('Ending session...');
            
            // Send AJAX request to end session
            $.ajax({
                url: '<?php echo site_url("employeedashboard/end_session_ajax"); ?>',
                type: 'POST',
                data: {
                    '<?php echo $this->security->get_csrf_token_name(); ?>': '<?php echo $this->security->get_csrf_hash(); ?>'
                },
                dataType: 'json',
                success: function(response) {
                    hideLoadingOverlay();
                    console.log('End session response:', response);
                    
                    if (response && response.success) {
                        // Set session data in the modal
                        $('#session-start-time').text(response.start_time);
                        $('#session-end-time').text(response.end_time);
                        $('#session-total-duration').text(response.duration);
                        
                        // Show the modal
                        var durationModal = new bootstrap.Modal(document.getElementById('workDurationModal'));
                        durationModal.show();
                        
                        // Start the progress bar
                        var progress = 0;
                        var progressBar = $('.progress-bar');
                        var interval = setInterval(function() {
                            progress += 2;
                            progressBar.css('width', progress + '%');
                            
                            if (progress >= 100) {
                                clearInterval(interval);
                                // Redirect after 5 seconds
                                setTimeout(function() {
                                    window.location.href = '<?php echo site_url("auth/login"); ?>';
                                }, 500);
                            }
                        }, 100);
                    } else {
                        var errorMsg = response ? (response.message || 'Failed to end session') : 'Invalid response from server';
                        alert(errorMsg);
                    }
                },
                error: function(xhr, status, error) {
                    hideLoadingOverlay();
                    console.error('AJAX error:', error);
                    alert('An error occurred while ending the session. Please try again.');
                }
            });
        }
    });
    
    // Set up task update buttons
    $('.task-update-btn').on('click', function() {
        var taskId = $(this).data('task-id');
        var taskTitle = $(this).data('task-title');
        var taskStatus = $(this).data('task-status');
        var taskNotes = $(this).data('task-notes') || '';
        
        console.log('Update button clicked for task ID:', taskId);
        
        // Set form values
        $('#task_id').val(taskId);
        $('#task_title').val(taskTitle);
        $('#status').val(taskStatus);
        $('#notes').val(taskNotes);
        
        // Show the modal
        var updateModal = new bootstrap.Modal(document.getElementById('updateTaskModal'));
        updateModal.show();
    });
    
    // Save task button
    $('#saveTaskBtn').on('click', function() {
        var form = $('#updateTaskForm');
        var formData = form.serialize();
        
        // Show loading state
        var saveBtn = $(this);
        saveBtn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Saving...');
        
        // Send AJAX request
        $.ajax({
            url: form.attr('action'),
            type: 'POST',
            data: formData,
            dataType: 'json',
            success: function(response) {
                console.log('Task update response:', response);
                
                if (response.success) {
                    // Hide the modal
                    var updateModal = bootstrap.Modal.getInstance(document.getElementById('updateTaskModal'));
                    updateModal.hide();
                    
                    // Show success message and reload page
                    alert('Task updated successfully!');
                    window.location.reload();
                } else {
                    alert(response.message || 'Failed to update task');
                    saveBtn.prop('disabled', false).text('Save Changes');
                }
            },
            error: function(xhr, status, error) {
                console.error('AJAX error:', error);
                alert('An error occurred while updating the task. Please try again.');
                saveBtn.prop('disabled', false).text('Save Changes');
            }
        });
    });
    
    // Set up session timer
    setupSessionTimer();
    
    // Update task counts
    updateTaskCounts();
});

// Session timer function
function setupSessionTimer() {
    var timerElement = document.getElementById('session-timer');
    if (timerElement) {
        var startTime = parseInt(timerElement.getAttribute('data-start-time'));
        
        function updateTimer() {
            var now = new Date().getTime();
            var diff = now - startTime;
            
            var hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            var minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
            var seconds = Math.floor((diff % (1000 * 60)) / 1000);
            
            hours = hours < 10 ? "0" + hours : hours;
            minutes = minutes < 10 ? "0" + minutes : minutes;
            seconds = seconds < 10 ? "0" + seconds : seconds;
            
            var timerDisplay = document.querySelector("#session-timer .timer");
            if (timerDisplay) {
                timerDisplay.textContent = hours + ":" + minutes + ":" + seconds;
            }
            
            // Update duration text
            var durationElement = document.getElementById("session-duration");
            if (durationElement) {
                var durationText = "";
                if (hours > 0) durationText += hours + " hr" + (hours > 1 ? "s" : "") + " ";
                if (minutes > 0) durationText += minutes + " min" + (minutes > 1 ? "s" : "") + " ";
                if (hours === 0 && minutes === 0) durationText = seconds + " sec" + (seconds > 1 ? "s" : "");
                
                durationElement.textContent = durationText.trim();
            }
        }
        
        // Update every second
        updateTimer();
        setInterval(updateTimer, 1000);
    }
}

// Show loading overlay
function showLoadingOverlay(message) {
    // Remove any existing overlay
    hideLoadingOverlay();
    
    var overlay = $('<div id="loading-overlay"></div>').css({
        'position': 'fixed',
        'top': 0,
        'left': 0,
        'width': '100%',
        'height': '100%',
        'background-color': 'rgba(0, 0, 0, 0.5)',
        'z-index': 9999,
        'display': 'flex',
        'justify-content': 'center',
        'align-items': 'center'
    });
    
    var content = $('<div></div>').css({
        'background-color': 'white',
        'padding': '20px',
        'border-radius': '5px',
        'text-align': 'center'
    });
    
    var spinner = $('<div class="spinner-border text-primary me-2" role="status"></div>');
    var text = $('<span></span>').text(message || 'Loading...');
    
    content.append(spinner).append(text);
    overlay.append(content);
    
    $('body').append(overlay);
}

// Hide loading overlay
function hideLoadingOverlay() {
    $('#loading-overlay').remove();
}

// Update task counts via AJAX
function updateTaskCounts() {
    $.get('<?php echo site_url("employeedashboard/get_task_counts_ajax"); ?>', function(response) {
        if (response.success) {
            $('#completed-tasks-count').text(response.completed_count);
            $('#active-tasks-count').text(response.active_count);
            $('#completed-tasks-display').text(response.completed_count);
            $('#total-tasks-count').text(response.total_count);
            $('#in-progress-tasks-count').text(response.in_progress_count);
            $('#pending-tasks-count').text(response.pending_count);
        }
    });
}
</script> 