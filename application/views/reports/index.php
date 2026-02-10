<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header pb-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <h6>Work Sessions Report</h6>
                        <div>
                            <a href="<?php echo site_url('reports/export?format=csv&start_date=' . $start_date . '&end_date=' . $end_date); ?>" class="btn btn-sm btn-primary">
                                <i class="fas fa-file-csv me-1"></i> Export CSV
                            </a>
                            <a href="<?php echo site_url('reports/export?format=pdf&start_date=' . $start_date . '&end_date=' . $end_date); ?>" class="btn btn-sm btn-danger">
                                <i class="fas fa-file-pdf me-1"></i> Export PDF
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Filter Form -->
                    <form method="get" action="<?php echo site_url('reports'); ?>" class="mb-4">
                        <div class="row">
                            <div class="col-md-3 mb-3">
                                <label for="start_date" class="form-label">Start Date</label>
                                <input type="date" class="form-control" id="start_date" name="start_date" value="<?php echo $start_date; ?>">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label for="end_date" class="form-label">End Date</label>
                                <input type="date" class="form-control" id="end_date" name="end_date" value="<?php echo $end_date; ?>">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label for="employee_id" class="form-label">Employee</label>
                                <select class="form-select" id="employee_id" name="employee_id">
                                    <option value="">All Employees</option>
                                    <?php foreach ($employees as $employee): ?>
                                    <option value="<?php echo $employee->id; ?>" <?php echo $this->input->get('employee_id') == $employee->id ? 'selected' : ''; ?>>
                                        <?php echo $employee->full_name; ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-3 mb-3 d-flex align-items-end">
                                <button type="submit" class="btn btn-primary">Apply Filters</button>
                            </div>
                        </div>
                    </form>
                    
                    <!-- Sessions Table -->
                    <div class="table-responsive">
                        <table class="table align-items-center mb-0">
                            <thead>
                                <tr>
                                    <th>Employee</th>
                                    <th>Start Time</th>
                                    <th>End Time</th>
                                    <th>Duration</th>
                                    <th>Status</th>
                                    <th>Tasks</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($sessions as $session): ?>
                                <tr>
                                    <td><?php echo $session->full_name; ?></td>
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
                                        if(isset($session->end_time)) {
                                            echo date('Y-m-d H:i:s', strtotime($session->end_time));
                                        } else {
                                            echo 'N/A';
                                        }
                                        ?>
                                    </td>
                                    <td>
                                        <?php 
                                        if (isset($session->start_time) && isset($session->end_time)) {
                                            $start = new DateTime($session->start_time);
                                            $end = new DateTime($session->end_time);
                                            $interval = $start->diff($end);
                                            echo $interval->format('%h hours, %i minutes');
                                        } elseif (isset($session->start_time) && $session->status === 'active') {
                                            $start = new DateTime($session->start_time);
                                            $end = new DateTime();
                                            $interval = $start->diff($end);
                                            echo $interval->format('%h hours, %i minutes') . ' (ongoing)';
                                        } else {
                                            echo 'N/A';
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
                                            <i class="fas fa-tasks me-1"></i> View Tasks
                                        </button>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                                
                                <?php if (empty($sessions)): ?>
                                <tr>
                                    <td colspan="6" class="text-center">No sessions found in the selected period</td>
                                </tr>
                                <?php endif; ?>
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

    // Apply filters
    $('#apply-filters').click(function() {
        $('#filter-form').submit();
    });
});
</script> 