<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header pb-0">
                    <h6>Overview</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-xl-3 col-sm-6 mb-4">
                            <div class="card">
                                <div class="card-body p-3">
                                    <div class="row">
                                        <div class="col-8">
                                            <div class="numbers">
                                                <p class="text-sm mb-0 text-uppercase font-weight-bold">Active Sessions</p>
                                                <h5 class="font-weight-bolder" id="active-sessions-count">
                                                    <?php echo isset($active_users_count) ? $active_users_count : 0; ?>
                                                </h5>
                                            </div>
                                        </div>
                                        <div class="col-4 text-end">
                                            <div class="icon icon-shape bg-gradient-primary shadow-primary text-center rounded-circle">
                                                <i class="fas fa-users text-lg opacity-10"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-sm-6 mb-4">
                            <div class="card">
                                <div class="card-body p-3">
                                    <div class="row">
                                        <div class="col-8">
                                            <div class="numbers">
                                                <p class="text-sm mb-0 text-uppercase font-weight-bold">Total Employees</p>
                                                <h5 class="font-weight-bolder"><?php echo $total_employees; ?></h5>
                                            </div>
                                        </div>
                                        <div class="col-4 text-end">
                                            <div class="icon icon-shape bg-gradient-success shadow-success text-center rounded-circle">
                                                <i class="fas fa-user-tie text-lg opacity-10"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-sm-6 mb-4">
                            <div class="card">
                                <div class="card-body p-3">
                                    <div class="row">
                                        <div class="col-8">
                                            <div class="numbers">
                                                <p class="text-sm mb-0 text-uppercase font-weight-bold">Total Tasks</p>
                                                <h5 class="font-weight-bolder"><?php echo $total_tasks; ?></h5>
                                            </div>
                                        </div>
                                        <div class="col-4 text-end">
                                            <div class="icon icon-shape bg-gradient-warning shadow-warning text-center rounded-circle">
                                                <i class="fas fa-tasks text-lg opacity-10"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header pb-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <h6>Active Sessions</h6>
                        <div>
                            <a href="<?php echo site_url('reports/export?format=csv'); ?>" class="btn btn-sm btn-primary">
                                <i class="fas fa-file-csv me-1"></i> Export CSV
                            </a>
                            <a href="<?php echo site_url('reports/export?format=pdf'); ?>" class="btn btn-sm btn-danger">
                                <i class="fas fa-file-pdf me-1"></i> Export PDF
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table align-items-center mb-0">
                            <thead>
                                <tr>
                                    <th>Employee</th>
                                    <th>Login Time</th>
                                    <th>Current Tasks</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="active-sessions-table">
                                <?php foreach ($active_sessions as $session): ?>
                                <tr>
                                    <td>
                                        <?php 
                                        if (isset($session->employee_name) && !empty($session->employee_name)) {
                                            echo $session->employee_name;
                                        } elseif (isset($session->full_name) && !empty($session->full_name)) {
                                            echo $session->full_name;
                                        } elseif (isset($session->username) && !empty($session->username)) {
                                            echo $session->username;
                                        } else {
                                            echo 'Unknown';
                                        }
                                        ?>
                                    </td>
                                    <td>
                                        <?php 
                                        if(isset($session->start_time)) {
                                            echo date('Y-m-d H:i:s', strtotime($session->start_time));
                                        } else {
                                            echo 'N/A';
                                        }
                                        ?>
                                    </td>
                                    <td>
                                        <?php 
                                        try {
                                            $task_count = count($this->user_model->get_session_tasks($session->id)); 
                                            echo '<span class="badge bg-primary">' . $task_count . ' tasks</span>';
                                        } catch (Exception $e) {
                                            echo '<span class="badge bg-secondary">0 tasks</span>';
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
                                            View Details
                                        </button>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Sessions Pagination -->
                    <?php if(isset($sessions_pagination) && !empty($sessions_pagination)): ?>
                    <div class="d-flex justify-content-center mt-3">
                        <?php echo $sessions_pagination; ?>
                    </div>
                    <?php endif; ?>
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
                <h5 class="modal-title" id="sessionDetailsModalLabel">Session Details</h5>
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
    // Refresh active sessions every 30 seconds
    setInterval(function() {
        $.get('<?php echo site_url("dashboard/get_sessions"); ?>', function(data) {
            updateActiveSessions(data);
        });
    }, 30000);

    // View session details
    $('.view-details').click(function() {
        var sessionId = $(this).data('session-id');
        $.get('<?php echo site_url("dashboard/get_session_tasks"); ?>/' + sessionId, function(data) {
            $('#session-details-content').html(data);
            $('#sessionDetailsModal').modal('show');
        });
    });
});

function updateActiveSessions(sessions) {
    var tbody = $('#active-sessions-table');
    tbody.empty();
    
    sessions.forEach(function(session) {
        if (session.status === 'active') {
            // Get the employee name, using the first available property
            var employeeName = 'Unknown';
            if (session.employee_name && session.employee_name.trim() !== '') {
                employeeName = session.employee_name;
            } else if (session.full_name && session.full_name.trim() !== '') {
                employeeName = session.full_name;
            } else if (session.username && session.username.trim() !== '') {
                employeeName = session.username;
            }
            
            var row = `
                <tr>
                    <td>${employeeName}</td>
                    <td>${session.start_time ? new Date(session.start_time).toLocaleString() : 'N/A'}</td>
                    <td><span class="badge bg-primary">${session.task_count || 0} tasks</span></td>
                    <td><span class="badge bg-success">Active</span></td>
                    <td>
                        <button class="btn btn-sm btn-info view-details" data-session-id="${session.id}">
                            View Details
                        </button>
                    </td>
                </tr>
            `;
            tbody.append(row);
        }
    });
    
    $('#active-sessions-count').text(sessions.filter(s => s.status === 'active').length);
}
</script>