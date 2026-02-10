<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header pb-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <h6>Task Management</h6>
                        <div>
                            <a href="<?php echo site_url('tasks/add'); ?>" class="btn btn-sm btn-primary">
                                <i class="fas fa-plus me-1"></i> Add Task
                            </a>
                            <a href="<?php echo site_url('tasks/assign'); ?>" class="btn btn-sm btn-success">
                                <i class="fas fa-tasks me-1"></i> Assign Task
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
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
                    
                    <div class="table-responsive">
                        <table class="table align-items-center mb-0">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Title</th>
                                    <th>Description</th>
                                    <th>Status</th>
                                    <th>Created At</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($tasks as $task): ?>
                                <tr>
                                    <td><?php echo $task->id; ?></td>
                                    <td><?php echo $task->title; ?></td>
                                    <td><?php echo $task->description ?? 'N/A'; ?></td>
                                    <td>
                                        <?php if ($task->status === 'pending'): ?>
                                            <span class="badge bg-warning">Pending</span>
                                        <?php elseif ($task->status === 'in_progress'): ?>
                                            <span class="badge bg-info">In Progress</span>
                                        <?php elseif ($task->status === 'completed'): ?>
                                            <span class="badge bg-success">Completed</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo date('Y-m-d H:i', strtotime($task->created_at)); ?></td>
                                    <td>
                                        <div class="btn-group">
                                            <a href="<?php echo site_url('tasks/edit/' . $task->id); ?>" class="btn btn-sm btn-warning">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="<?php echo site_url('tasks/assign/' . $task->id); ?>" class="btn btn-sm btn-info">
                                                <i class="fas fa-user-plus"></i>
                                            </a>
                                            <a href="<?php echo site_url('tasks/delete/' . $task->id); ?>" class="btn btn-sm btn-danger" 
                                               onclick="return confirm('Are you sure you want to delete this task?')">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                                
                                <?php if (empty($tasks)): ?>
                                <tr>
                                    <td colspan="6" class="text-center">No tasks found</td>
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