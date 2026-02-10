<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Employee Tracking System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .login-container {
            max-width: 400px;
            margin: 100px auto;
            padding: 20px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="login-container">
            <h2 class="text-center mb-4">Employee Tracking System</h2>
            <?php if($this->session->flashdata('error')): ?>
                <div class="alert alert-danger">
                    <?php echo $this->session->flashdata('error'); ?>
                </div>
            <?php endif; ?>
            <form id="login-form" method="post" action="<?php echo site_url('auth/login'); ?>">
                <?php echo form_hidden($this->security->get_csrf_token_name(), $this->security->get_csrf_hash()); ?>
                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" class="form-control" id="username" name="username" required>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">Login</button>
            </form>
        </div>
    </div>

    <!-- Work Duration Modal -->
    <div class="modal fade" id="workDurationModal" tabindex="-1" aria-labelledby="workDurationModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="workDurationModalLabel">Work Session Completed</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="text-center mb-3">
                        <i class="fas fa-check-circle text-success" style="font-size: 3rem;"></i>
                    </div>
                    <h5 class="text-center mb-4">Your work session has been completed successfully!</h5>
                    
                    <div class="card bg-light mb-3">
                        <div class="card-body">
                            <div class="row mb-2">
                                <div class="col-5 text-muted">Start Time:</div>
                                <div class="col-7 fw-bold">
                                    <?php 
                                    $start_time = isset($session_start_time) ? $session_start_time : $this->session->flashdata('session_start_time');
                                    echo $start_time ? date('M d, Y H:i:s', strtotime($start_time)) : '';
                                    ?>
                                </div>
                            </div>
                            <div class="row mb-2">
                                <div class="col-5 text-muted">End Time:</div>
                                <div class="col-7 fw-bold">
                                    <?php 
                                    $end_time = isset($session_end_time) ? $session_end_time : $this->session->flashdata('session_end_time');
                                    echo $end_time ? date('M d, Y H:i:s', strtotime($end_time)) : '';
                                    ?>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-5 text-muted">Total Duration:</div>
                                <div class="col-7 fw-bold">
                                    <?php 
                                    $duration = isset($work_duration) ? $work_duration : $this->session->flashdata('work_duration');
                                    echo $duration ? $duration : '';
                                    ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#login-form').on('submit', function(e) {
                e.preventDefault();
                
                // Show loading state
                const submitButton = $(this).find('button[type="submit"]');
                const originalText = submitButton.text();
                submitButton.prop('disabled', true).text('Logging in...');
                
                // Submit the form normally instead of using AJAX
                this.submit();
            });
            
            // Show work duration modal if needed
            <?php if (isset($show_duration_modal) && $show_duration_modal === true): ?>
            console.log('Showing work duration modal');
            setTimeout(function() {
                $('#workDurationModal').modal('show');
            }, 500);
            <?php endif; ?>
        });
    </script>
</body>
</html> 