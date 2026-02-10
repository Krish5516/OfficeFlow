<div class="container-fluid py-4">
    <div class="row">
        <div class="col-lg-8 col-md-10 mx-auto">
            <div class="card mb-4">
                <div class="card-header pb-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <h6><?php echo isset($employee) ? 'Edit Employee' : 'Add New Employee'; ?></h6>
                        <a href="<?php echo site_url('employees'); ?>" class="btn btn-sm btn-secondary">
                            <i class="fas fa-arrow-left me-1"></i> Back to List
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <?php if (validation_errors()): ?>
                        <div class="alert alert-danger">
                            <?php echo validation_errors(); ?>
                        </div>
                    <?php endif; ?>
                    
                    <form method="post" action="<?php echo isset($employee) ? site_url('employees/edit/' . $employee->id) : site_url('employees/add'); ?>">
                        <?php echo form_hidden($this->security->get_csrf_token_name(), $this->security->get_csrf_hash()); ?>
                        
                        <div class="mb-3">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" class="form-control" id="username" name="username" 
                                   value="<?php echo isset($employee) ? $employee->username : set_value('username'); ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="full_name" class="form-label">Full Name</label>
                            <input type="text" class="form-control" id="full_name" name="full_name" 
                                   value="<?php echo isset($employee) ? $employee->full_name : set_value('full_name'); ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="email" class="form-label">Email Address</label>
                            <input type="email" class="form-control" id="email" name="email" 
                                   value="<?php echo isset($employee) ? $employee->email : set_value('email'); ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label for="password" class="form-label">
                                <?php echo isset($employee) ? 'New Password (leave empty to keep current)' : 'Password'; ?>
                            </label>
                            <input type="password" class="form-control" id="password" name="password" 
                                   <?php echo !isset($employee) ? 'required' : ''; ?>>
                        </div>
                        
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <button type="reset" class="btn btn-light me-md-2">Reset</button>
                            <button type="submit" class="btn btn-primary">
                                <?php echo isset($employee) ? 'Update Employee' : 'Add Employee'; ?>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div> 