<div class="container-fluid py-4">
    <!-- Flash Messages -->
    <?php if($this->session->flashdata('success')): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?php echo $this->session->flashdata('success'); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php endif; ?>
    
    <?php if($this->session->flashdata('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <?php echo $this->session->flashdata('error'); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php endif; ?>
    
    <?php if($this->session->flashdata('session_started')): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        Work session started successfully! You can now track your tasks.
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php endif; ?>

    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header pb-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <h6>Current Work Session</h6>
                        <div>
                            <?php if ($active_session): ?>
                                <button class="btn btn-danger" id="end-session">End Session</button>
                            <?php else: ?>
                                <form action="<?php echo site_url('dashboard/start_session'); ?>" method="post" id="start-session-form" style="display: inline;">
                                    <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
                                    <button type="button" class="btn btn-success" id="start-session">Start Session</button>
                                    <noscript>
                                        <button type="submit" class="btn btn-success">Start Session (JS disabled)</button>
                                    </noscript>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <?php if ($active_session): ?>
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>Login Time:</strong> <?php echo date('Y-m-d H:i:s', strtotime($active_session->start_time)); ?></p>
                                <p><strong>Duration:</strong> <span id="session-duration">Calculating...</span></p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Tasks Completed:</strong> <span id="tasks-completed">0</span></p>
                                <p><strong>Active Tasks:</strong> <span id="active-tasks">0</span></p>
                            </div>
                        </div>
                    <?php else: ?>
                        <p class="text-muted">No active session. Click "Start Session" to begin tracking your work.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <?php if ($active_session): ?>
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header pb-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <h6>Current Tasks</h6>
                        <!-- <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addTaskModal">
                            Add Task
                        </button> -->
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table align-items-center mb-0">
                            <thead>
                                <tr>
                                    <th>Task</th>
                                    <th>Status</th>
                                    <th>Notes</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="current-tasks">
                                <?php foreach ($session_tasks as $task): ?>
                                <tr>
                                    <td><?php echo $task->title; ?></td>
                                    <td>
                                        <select class="form-select form-select-sm task-status" data-task-id="<?php echo $task->id; ?>">
                                            <option value="pending" <?php echo $task->status === 'pending' ? 'selected' : ''; ?>>Pending</option>
                                            <option value="in_progress" <?php echo $task->status === 'in_progress' ? 'selected' : ''; ?>>In Progress</option>
                                            <option value="completed" <?php echo $task->status === 'completed' ? 'selected' : ''; ?>>Completed</option>
                                        </select>
                                    </td>
                                    <td>
                                        <input type="text" class="form-control form-control-sm task-notes" 
                                               data-task-id="<?php echo $task->id; ?>" 
                                               value="<?php echo $task->notes; ?>"
                                               placeholder="Add notes...">
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-primary update-task" data-task-id="<?php echo $task->id; ?>">
                                            Update
                                        </button>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header pb-0">
                    <h6>Recent Sessions</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table align-items-center mb-0">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Login Time</th>
                                    <th>Logout Time</th>
                                    <th>Duration</th>
                                    <th>Tasks Completed</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recent_sessions as $session): ?>
                                <tr>
                                    <td><?php echo date('Y-m-d', strtotime($session->start_time)); ?></td>
                                    <td><?php echo date('H:i:s', strtotime($session->start_time)); ?></td>
                                    <td><?php echo isset($session->end_time) ? date('H:i:s', strtotime($session->end_time)) : '-'; ?></td>
                                    <td>
                                        <?php 
                                        if (isset($session->start_time) && isset($session->end_time)) {
                                            $start = new DateTime($session->start_time);
                                            $end = new DateTime($session->end_time);
                                            $interval = $start->diff($end);
                                            echo $interval->format('%H:%I:%S');
                                        } else {
                                            echo '-';
                                        }
                                        ?>
                                    </td>
                                    <td><?php echo count($this->user_model->get_session_tasks($session->id)); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Pagination -->
                    <?php if(isset($pagination) && !empty($pagination)): ?>
                    <div class="d-flex justify-content-center mt-4">
                        <?php echo $pagination; ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Task Modal
<div class="modal fade" id="addTaskModal" tabindex="-1" aria-labelledby="addTaskModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addTaskModalLabel">Add New Task</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="add-task-form">
                    <div class="mb-3">
                        <label for="task-title" class="form-label">Task Title</label>
                        <input type="text" class="form-control" id="task-title" required>
                    </div>
                    <div class="mb-3">
                        <label for="task-notes" class="form-label">Notes</label>
                        <textarea class="form-control" id="task-notes" rows="3"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" id="save-task">Save Task</button>
            </div>
        </div>
    </div>
</div> -->

<!-- Update Task Modal -->
<div class="modal fade" id="updateTaskModal" tabindex="-1" aria-labelledby="updateTaskModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="updateTaskModalLabel">Update Task</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="update-task-form">
                    <input type="hidden" id="modal-task-id">
                    <div class="mb-3">
                        <label for="modal-task-title" class="form-label">Task Title</label>
                        <input type="text" class="form-control" id="modal-task-title" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="modal-task-status" class="form-label">Status</label>
                        <select class="form-select" id="modal-task-status">
                            <option value="pending">Pending</option>
                            <option value="in_progress">In Progress</option>
                            <option value="completed">Completed</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="modal-task-notes" class="form-label">Notes</label>
                        <textarea class="form-control" id="modal-task-notes" rows="3"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" id="modal-save-task">Save Changes</button>
            </div>
        </div>
    </div>
</div>

<!-- Session End Modal -->
<div class="modal fade" id="sessionEndModal" tabindex="-1" aria-labelledby="sessionEndModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="sessionEndModalLabel">Work Session Ended</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-success">
                    <p><strong>Your work session has been completed.</strong></p>
                    <hr>
                    <p><strong>Start Time:</strong> <span id="session-start-time"><?php $start_time = $this->session->flashdata('start_time'); echo $start_time ? $start_time : ''; ?></span></p>
                    <p><strong>End Time:</strong> <span id="session-end-time"><?php $end_time = $this->session->flashdata('end_time'); echo $end_time ? $end_time : ''; ?></span></p>
                    <p><strong>Total Duration:</strong> <span id="session-total-duration"><?php $duration = $this->session->flashdata('session_duration'); echo $duration ? $duration : ''; ?></span></p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Work Duration Modal -->
<div class="modal fade" id="workDurationModal" tabindex="-1" aria-labelledby="workDurationModalLabel" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title" id="workDurationModalLabel">Work Session Completed</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-4">
                    <i class="fas fa-check-circle text-success" style="font-size: 5rem;"></i>
                    <h3 class="mt-3 text-success fw-bold">THANK YOU!</h3>
                    <p class="lead">Your work session has been completed successfully!</p>
                </div>
                
                <div class="card bg-light mb-4 border-success">
                    <div class="card-header bg-success bg-opacity-25 fw-bold">Session Summary</div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-5 text-muted">Start Time:</div>
                            <div class="col-7 fw-bold" id="wd-session-start-time"></div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-5 text-muted">End Time:</div>
                            <div class="col-7 fw-bold" id="wd-session-end-time"></div>
                        </div>
                        <div class="row">
                            <div class="col-5 text-muted">Total Duration:</div>
                            <div class="col-7 fw-bold text-success" id="wd-session-total-duration"></div>
                        </div>
                    </div>
                </div>
                
                <div class="mt-4 text-center">
                    <p class="text-muted">You will be automatically redirected to the login page.</p>
                    <div class="progress">
                        <div class="progress-bar bg-success progress-bar-striped progress-bar-animated" role="progressbar" style="width: 0%"></div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-success" onclick="window.location.href='<?php echo site_url('auth/login'); ?>'">
                    <i class="fas fa-sign-in-alt me-1"></i> Login Again
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Overlay for loading -->
<div id="loading-overlay" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.7); z-index: 9999; justify-content: center; align-items: center;">
    <div style="background-color: white; padding: 20px; border-radius: 5px; text-align: center;">
        <div class="spinner-border text-primary mb-2" role="status"></div>
        <div id="loading-message">Processing...</div>
    </div>
</div>

<script>
    if (typeof jQuery === 'undefined') {
        document.write('<script src="https://code.jquery.com/jquery-3.6.0.min.js"><\/script>');
        console.log('jQuery dynamically added');
    } else {
        console.log('jQuery already loaded');
    }
</script>

<script>
// Ensure DOM is loaded before attaching handlers
document.addEventListener('DOMContentLoaded', function() {
    console.log("DOM loaded, initializing button handlers");
    
    // Vanilla JS Start Session button handler as fallback
    var startButton = document.getElementById('start-session');
    if (startButton) {
        console.log("Start session button found, adding vanilla JS click handler");
        startButton.addEventListener('click', function(e) {
            e.preventDefault();
            console.log("Start session button clicked (vanilla JS)");
            
            // Show loading overlay
            var overlay = document.getElementById('loading-overlay');
            if (overlay) {
                var loadingMessage = document.getElementById('loading-message');
                if (loadingMessage) loadingMessage.textContent = "Starting session...";
                overlay.style.display = "flex";
            }
            
            try {
                // Get CSRF token
                var csrfName = '<?php echo $this->security->get_csrf_token_name(); ?>';
                var csrfHash = '<?php echo $this->security->get_csrf_hash(); ?>';
                console.log("CSRF Token:", csrfName, "Hash available:", (csrfHash ? "Yes" : "No"));
                
                // Try fetch API first
                if (window.fetch) {
                    console.log("Using fetch API to send request");
                    
                    // Create form data for the request
                    var formData = new FormData();
                    formData.append(csrfName, csrfHash);
                    
                    // Make AJAX request
                    fetch('<?php echo site_url("dashboard/start_session"); ?>', {
                        method: 'POST',
                        body: formData,
                        credentials: 'same-origin'
                    })
                    .then(function(response) {
                        console.log("Raw response received:", response);
                        return response.json();
                    })
                    .then(function(data) {
                        console.log("Start session response data:", data);
                        
                        // Hide loading overlay
                        if (overlay) overlay.style.display = "none";
                        
                        if (data.status === 'success') {
                            console.log("Session started successfully");
                            alert("Session started successfully! Reloading page...");
                            window.location.reload();
                        } else {
                            console.error("Failed to start session:", data.message);
                            alert("Failed to start session: " + (data.message || "Unknown error"));
                        }
                    })
                    .catch(function(error) {
                        console.error("Error starting session with fetch:", error);
                        // Try form submission as fallback
                        submitFormFallback();
                    });
                } else {
                    // Fallback for browsers without fetch
                    console.log("Fetch API not available, using form submission");
                    submitFormFallback();
                }
            } catch (error) {
                console.error("Error in start session handler:", error);
                // Final fallback
                submitFormFallback();
            }
            
            // Form submission fallback function
            function submitFormFallback() {
                console.log("Using form submission fallback");
                var form = document.getElementById('start-session-form');
                if (form) {
                    form.submit();
                } else {
                    // Create and submit a form programmatically as final fallback
                    var fallbackForm = document.createElement('form');
                    fallbackForm.method = 'POST';
                    fallbackForm.action = '<?php echo site_url("dashboard/start_session"); ?>';
                    
                    var csrfInput = document.createElement('input');
                    csrfInput.type = 'hidden';
                    csrfInput.name = csrfName;
                    csrfInput.value = csrfHash;
                    
                    fallbackForm.appendChild(csrfInput);
                    document.body.appendChild(fallbackForm);
                    fallbackForm.submit();
                }
            }
        });
    } else {
        console.warn("Start session button not found in the DOM");
    }
});

$(document).ready(function() {
    console.log("Document ready - initializing dashboard");
    
    // Check if session ended flash data exists and show modal
    <?php if($this->session->flashdata('session_ended')): ?>
    console.log("Session ended flashdata detected");
    var sessionEndModal = new bootstrap.Modal(document.getElementById('sessionEndModal'));
    sessionEndModal.show();
    <?php endif; ?>
    
    // Check if show duration modal flag is set
    <?php if($this->session->flashdata('show_duration_modal')): ?>
    console.log("Show duration modal flashdata detected");
    try {
        var workDurationModal = new bootstrap.Modal(document.getElementById('workDurationModal'));
        
        // Set modal data
        $('#wd-session-start-time').text('<?php echo $this->session->flashdata("session_start_time"); ?>');
        $('#wd-session-end-time').text('<?php echo $this->session->flashdata("session_end_time"); ?>');
        $('#wd-session-total-duration').text('<?php echo $this->session->flashdata("work_duration"); ?>');
        
        // Show modal
        workDurationModal.show();
        
        // Start progress bar
        startProgressBar();
    } catch (e) {
        console.error("Error showing work duration modal:", e);
    }
    <?php endif; ?>

    // Update session duration every second
    <?php if ($active_session): ?>
    function updateDuration() {
        var loginTime = new Date('<?php echo $active_session->start_time; ?>').getTime();
        var now = new Date().getTime();
        var duration = Math.floor((now - loginTime) / 1000);
        var hours = Math.floor(duration / 3600);
        var minutes = Math.floor((duration % 3600) / 60);
        var seconds = duration % 60;
        $('#session-duration').text(hours + 'h ' + minutes + 'm ' + seconds + 's');
    }
    setInterval(updateDuration, 1000);
    updateDuration();
    <?php endif; ?>

    // End session
    $('#end-session').click(function() {
        console.log("End session button clicked");
        if (confirm('Are you sure you want to end your work session?')) {
            showLoading("Ending session...");
            
            $.ajax({
                url: '<?php echo site_url("dashboard/end_session"); ?>',
                type: 'POST',
                dataType: 'json',
                data: {
                    '<?php echo $this->security->get_csrf_token_name(); ?>': '<?php echo $this->security->get_csrf_hash(); ?>'
                },
                success: function(response) {
                    console.log("End session response:", response);
                    hideLoading();
                    
                    if (response.status === 'success') {
                        // Show the work duration modal with session details
                        $('#wd-session-start-time').text(response.start_time || '<?php echo date('M d, Y h:i A', strtotime($active_session->start_time)); ?>');
                        $('#wd-session-end-time').text(response.end_time || '<?php echo date('M d, Y h:i A'); ?>');
                        $('#wd-session-total-duration').text(response.duration || 'Not available');
                        
                        // Show the modal
                        try {
                            var workDurationModal = new bootstrap.Modal(document.getElementById('workDurationModal'));
                            workDurationModal.show();
                            
                            // Start progress bar for redirect countdown
                            startProgressBar();
                        } catch (e) {
                            console.error("Error showing work duration modal:", e);
                            alert('Thank you! Your session has ended.\nTotal duration: ' + response.duration);
                            // Redirect to login after a short delay
                            setTimeout(function() {
                                window.location.href = '<?php echo site_url("auth/login"); ?>';
                            }, 2000);
                        }
                    } else {
                        alert(response.message || 'Failed to end session. Please try again.');
                    }
                },
                error: function(xhr, status, error) {
                    console.error("Error ending session:", error, xhr.responseText);
                    hideLoading();
                    alert("An error occurred while ending the session. Please try again.");
                }
            });
        }
    });

    // Update task
    $('.update-task').click(function() {
        var taskId = $(this).data('task-id');
        console.log("Update task button clicked for task ID:", taskId);
        
        // Find task data from the table
        var status = $('.task-status[data-task-id="' + taskId + '"]').val();
        var notes = $('.task-notes[data-task-id="' + taskId + '"]').val();
        var title = $(this).closest('tr').find('td:first').text();
        
        // Check if we should use the modal
        if ($('#updateTaskModal').length) {
            // Populate modal with task data
            $('#modal-task-id').val(taskId);
            $('#modal-task-title').val(title);
            $('#modal-task-status').val(status);
            $('#modal-task-notes').val(notes);
            
            // Show modal
            var updateModal = new bootstrap.Modal(document.getElementById('updateTaskModal'));
            updateModal.show();
        } else {
            // Direct update without modal
            updateTaskDirectly(taskId, status, notes);
        }
    });
    
    // Save task from modal
    $('#modal-save-task').click(function() {
        var taskId = $('#modal-task-id').val();
        var status = $('#modal-task-status').val();
        var notes = $('#modal-task-notes').val();
        
        console.log("Saving task from modal, ID:", taskId);
        
        // Hide modal
        var modalElement = document.getElementById('updateTaskModal');
        var modal = bootstrap.Modal.getInstance(modalElement);
        if (modal) modal.hide();
        
        // Update task
        updateTaskDirectly(taskId, status, notes);
    });
    
    // Function to update task
    function updateTaskDirectly(taskId, status, notes) {
        console.log("Updating task directly, ID:", taskId, "Status:", status, "Notes:", notes);
        showLoading("Updating task...");
        
        $.ajax({
            url: '<?php echo site_url("dashboard/update_task"); ?>',
            type: 'POST',
            dataType: 'json',
            data: {
                task_id: taskId,
                status: status,
                notes: notes,
                '<?php echo $this->security->get_csrf_token_name(); ?>': '<?php echo $this->security->get_csrf_hash(); ?>'
            },
            success: function(response) {
                console.log("Update task response:", response);
                hideLoading();
                
                if (response.status === 'success') {
                    alert('Task updated successfully');
                    // Update UI to reflect changes
                    updateTaskUI(taskId, status);
                } else {
                    alert(response.message || 'Failed to update task');
                }
            },
            error: function(xhr, status, error) {
                console.error("Error updating task:", error);
                hideLoading();
                alert("An error occurred while updating the task. Please try again.");
            }
        });
    }
    
    // Function to update task UI
    function updateTaskUI(taskId, status) {
        // Update status badge color in the table
        var statusCell = $('.task-status[data-task-id="' + taskId + '"]').closest('td');
        var statusBadge = statusCell.find('.badge');
        
        if (statusBadge.length) {
            // Remove all status classes
            statusBadge.removeClass('bg-warning bg-info bg-success');
            
            // Add appropriate class based on status
            if (status === 'pending') {
                statusBadge.addClass('bg-warning').text('Pending');
            } else if (status === 'in_progress') {
                statusBadge.addClass('bg-info').text('In Progress');
            } else {
                statusBadge.addClass('bg-success').text('Completed');
            }
        }
        
        // Update counters
        updateTaskCounters();
    }
    
    // Function to update task counters
    function updateTaskCounters() {
        var completedCount = $('.task-status option[value="completed"]:selected').length;
        var pendingCount = $('.task-status option[value="pending"]:selected').length;
        var inProgressCount = $('.task-status option[value="in_progress"]:selected').length;
        
        $('#tasks-completed').text(completedCount);
        $('#active-tasks').text(pendingCount + inProgressCount);
    }
    
    // Update counters on page load
    updateTaskCounters();
    
    // Function to show loading overlay
    function showLoading(message) {
        $('#loading-message').text(message || 'Processing...');
        $('#loading-overlay').css('display', 'flex');
    }
    
    // Function to hide loading overlay
    function hideLoading() {
        $('#loading-overlay').css('display', 'none');
    }
    
    // Function to start progress bar for work duration modal
    function startProgressBar() {
        var progress = 0;
        var progressBar = $('.progress-bar');
        var interval = setInterval(function() {
            progress += 2;
            progressBar.css('width', progress + '%');
            
            if (progress >= 100) {
                clearInterval(interval);
                // Redirect after completion
                setTimeout(function() {
                    window.location.href = '<?php echo site_url("auth/login"); ?>';
                }, 500);
            }
        }, 100);
    }
});
</script> 