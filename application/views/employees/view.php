<div class="container-fluid py-4">
    <div class="row">
        <div class="col-lg-4">
            <div class="card mb-4">
                <div class="card-header pb-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <h6>Employee Details</h6>
                        <div>
                            <a href="<?php echo site_url('employees/edit/' . $employee->id); ?>" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit me-1"></i> Edit
                            </a>
                            <a href="<?php echo site_url('employees'); ?>" class="btn btn-sm btn-secondary">
                                <i class="fas fa-arrow-left me-1"></i> Back
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="text-center mb-4">
                        <div class="bg-gradient-primary text-white rounded-circle mx-auto mb-3" style="width: 80px; height: 80px; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-user fa-3x"></i>
                        </div>
                        <h5 class="mb-0"><?php echo $employee->full_name; ?></h5>
                        <p class="text-muted"><?php echo ucfirst($employee->role); ?></p>
                    </div>
                    
                    <hr>
                    
                    <div class="mb-3">
                        <strong>Username:</strong> <?php echo $employee->username; ?>
                    </div>
                    
                    <div class="mb-3">
                        <strong>Email:</strong> <?php echo $employee->email ?? 'Not provided'; ?>
                    </div>
                    
                    <div class="mb-3">
                        <strong>Status:</strong>
                        <?php 
                        $active_session = $this->user_model->get_active_session($employee->id);
                        if ($active_session) {
                            echo '<span class="badge bg-success">Online</span>';
                        } else {
                            echo '<span class="badge bg-secondary">Offline</span>';
                        }
                        ?>
                    </div>
                    
                    <?php if ($active_session): ?>
                    <div class="mb-3">
                        <strong>Current Session:</strong>
                        <p class="mb-0">Started: <?php echo date('Y-m-d H:i:s', strtotime($active_session->start_time)); ?></p>
                        <p class="mb-0">
                            Duration: 
                            <?php 
                            $start = new DateTime($active_session->start_time);
                            $end = new DateTime();
                            $interval = $start->diff($end);
                            echo $interval->format('%h hours, %i minutes');
                            ?>
                        </p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-header pb-0">
                    <h6>Work Sessions</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table align-items-center mb-0">
                            <thead>
                                <tr>
                                    <th>Start Time</th>
                                    <th>End Time</th>
                                    <th>Duration</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($sessions as $session): ?>
                                <tr>
                                    <td><?php echo date('Y-m-d H:i:s', strtotime($session->start_time)); ?></td>
                                    <td>
                                        <?php echo $session->end_time ? date('Y-m-d H:i:s', strtotime($session->end_time)) : '-'; ?>
                                    </td>
                                    <td>
                                        <?php 
                                        if ($session->start_time && $session->end_time) {
                                            $start = new DateTime($session->start_time);
                                            $end = new DateTime($session->end_time);
                                            $interval = $start->diff($end);
                                            echo $interval->format('%h hours, %i minutes');
                                        } elseif ($session->start_time && $session->status === 'active') {
                                            $start = new DateTime($session->start_time);
                                            $end = new DateTime();
                                            $interval = $start->diff($end);
                                            echo $interval->format('%h hours, %i minutes') . ' (ongoing)';
                                        } else {
                                            echo '-';
                                        }
                                        ?>
                                    </td>
                                    <td>
                                        <?php if ($session->status === 'active'): ?>
                                            <span class="badge bg-success">Active</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">Ended</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-info view-details" data-session-id="<?php echo $session->id; ?>">
                                            View Tasks
                                        </button>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                                
                                <?php if (empty($sessions)): ?>
                                <tr>
                                    <td colspan="5" class="text-center">No sessions found</td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <div class="card">
                <div class="card-header pb-0">
                    <h6>Assigned Tasks</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table align-items-center mb-0">
                            <thead>
                                <tr>
                                    <th>Task</th>
                                    <th>Description</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($tasks as $task): ?>
                                <tr>
                                    <td><?php echo $task->title; ?></td>
                                    <td><?php echo $task->description ?? '-'; ?></td>
                                    <td>
                                        <?php if ($task->status === 'pending'): ?>
                                            <span class="badge bg-warning">Pending</span>
                                        <?php elseif ($task->status === 'in_progress'): ?>
                                            <span class="badge bg-info">In Progress</span>
                                        <?php elseif ($task->status === 'completed'): ?>
                                            <span class="badge bg-success">Completed</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                                
                                <?php if (empty($tasks)): ?>
                                <tr>
                                    <td colspan="3" class="text-center">No tasks assigned yet</td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Session Details Modal -->
<div class="modal fade" id="sessionDetailsModal" tabindex="-1" aria-labelledby="sessionDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="sessionDetailsModalLabel">Session Tasks</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="session-details-content"></div>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // View session details
    $('.view-details').click(function() {
        var sessionId = $(this).data('session-id');
        $.get('<?php echo site_url("dashboard/get_session_tasks"); ?>/' + sessionId, function(data) {
            $('#session-details-content').html(data);
            $('#sessionDetailsModal').modal('show');
        });
    });
});
</script> 