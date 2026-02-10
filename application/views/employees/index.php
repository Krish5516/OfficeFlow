<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header pb-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <h1>Employees Management</h1>
                        <a href="<?php echo site_url('employees/add'); ?>" class="btn btn-primary btn-sm">
                            <i class="fas fa-plus me-1"></i> Add Employee
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <?php if ($this->session->flashdata('success')): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <?php echo $this->session->flashdata('success'); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>
                    
                    <div class="table-responsive">
                        <table class="table align-items-center mb-0">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Username</th>
                                    <th>Full Name</th>
                                    <th>Email</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($employees as $employee): ?>
                                <tr>
                                    <td><?php echo $employee->id; ?></td>
                                    <td><?php echo $employee->username; ?></td>
                                    <td><?php echo $employee->full_name; ?></td>
                                    <td><?php echo $employee->email ?? 'N/A'; ?></td>
                                    <td>
                                        <?php 
                                        $active_session = $this->user_model->get_active_session($employee->id);
                                        if ($active_session) {
                                            echo '<span class="badge bg-success">Online</span>';
                                        } else {
                                            echo '<span class="badge bg-secondary">Offline</span>';
                                        }
                                        ?>
                                    </td>
                                    <td>
                                        <div class="btn-group">
                                            <a href="<?php echo site_url('employees/view/' . $employee->id); ?>" class="btn btn-sm btn-info">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="<?php echo site_url('employees/edit/' . $employee->id); ?>" class="btn btn-sm btn-warning">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="<?php echo site_url('employees/delete/' . $employee->id); ?>" class="btn btn-sm btn-danger" 
                                               onclick="return confirm('Are you sure you want to delete this employee?')">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                                
                                <?php if (empty($employees)): ?>
                                <tr>
                                    <td colspan="6" class="text-center">No employees found</td>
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