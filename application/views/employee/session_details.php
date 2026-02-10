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

    <!-- Session Details Card -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header pb-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <h6>Session Details</h6>
                        <a href="<?php echo site_url('employeedashboard'); ?>" class="btn btn-sm btn-secondary">
                            <i class="fas fa-arrow-left me-1"></i> Back to Dashboard
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Date:</strong> <?php echo date('M d, Y', strtotime($session->start_time)); ?></p>
                            <p><strong>Start Time:</strong> <?php echo date('H:i:s', strtotime($session->start_time)); ?></p>
                            <p><strong>End Time:</strong> <?php echo !empty($session->end_time) ? date('H:i:s', strtotime($session->end_time)) : 'Still Active'; ?></p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Status:</strong> 
                                <span class="badge bg-<?php echo $session->status === 'active' ? 'success' : 'secondary'; ?>">
                                    <?php echo ucfirst($session->status); ?>
                                </span>
                            </p>
                            <p><strong>Duration:</strong> 
                                <?php 
                                if (!empty($session->end_time)) {
                                    $start = new DateTime($session->start_time);
                                    $end = new DateTime($session->end_time);
                                    $interval = $start->diff($end);
                                    echo $interval->format('%H hours, %i minutes, %s seconds');
                                } else {
                                    echo 'Ongoing';
                                }
                                ?>
                            </p>
                            <p><strong>Tasks Assigned:</strong> <?php echo count($tasks); ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tasks Card -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header pb-0">
                    <h6>Tasks During This Session</h6>
                </div>
                <div class="card-body">
                    <?php if (empty($tasks)): ?>
                        <div class="alert alert-info">
                            <p class="mb-0">No tasks were assigned during this session.</p>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table align-items-center mb-0">
                                <thead>
                                    <tr>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Task</th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Status</th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Notes</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($tasks as $task): ?>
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
                                            <p class="text-xs font-weight-bold mb-0">
                                                <?php echo !empty($task->notes) ? $task->notes : 'No notes'; ?>
                                            </p>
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
    </div>
</div> 