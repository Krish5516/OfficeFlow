        </div> <!-- End container-fluid -->
    </div> <!-- End main-content -->

    <!-- JavaScript -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Check session status every 5 minutes
        setInterval(function() {
            $.get('<?php echo site_url("auth/check_session"); ?>', function(response) {
                if (response.status === 'expired') {
                    window.location.href = '<?php echo site_url("auth"); ?>';
                }
            });
        }, 300000);
        
        // Toggle sidebar on mobile
        $(document).ready(function() {
            $('#sidebarToggle').on('click', function() {
                $('#sidebar').toggleClass('active');
            });
            
            // Add modal initialization for View Details buttons
            $('.view-details').on('click', function() {
                var sessionId = $(this).data('session-id');
                $.get('<?php echo site_url("dashboard/get_session_tasks"); ?>/' + sessionId, function(data) {
                    $('#session-details-content').html(data);
                    $('#sessionDetailsModal').modal('show');
                });
            });
            
            // Make tables responsive
            $('.table').addClass('w-100');
        });

        // Sidebar toggle
        $('#sidebarCollapse, #sidebarCollapseDesktop').on('click', function() {
            $('.sidebar').toggleClass('collapsed');
            $('.main-content').toggleClass('expanded');
        });

        // On mobile, collapse sidebar when clicking outside
        $(document).on('click', function(e) {
            if ($(window).width() < 992 && 
                !$(e.target).closest('.sidebar').length && 
                !$(e.target).closest('#sidebarCollapse').length &&
                !$(e.target).closest('#sidebarCollapseDesktop').length) {
                $('.sidebar').addClass('collapsed');
                $('.main-content').addClass('expanded');
            }
        });
        
        // Initialize tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        });
    </script>
        </div>

    <!-- Custom Page JavaScript -->
    <?php if(isset($js_file)): ?>
    <script>
        $(document).ready(function() {
            // Task assignment confirmation
            if($("#assignTaskForm").length) {
                $("#assignTaskForm").on("submit", function(e) {
                    e.preventDefault();
                    
                    const form = $(this);
                    const taskId = $("#task_id").val();
                    const sessionId = $("#session_id").val();
                    const taskText = $("#task_id option:selected").text();
                    const employeeText = $("#session_id option:selected").text();
                    
                    // Show confirmation dialog
                    if (confirm(`Are you sure you want to assign the task "${taskText}" to ${employeeText}?`)) {
                        form.off('submit').submit();
                    }
                });
                
                console.log("Task assignment form initialized with confirmation");
            }
        });
    </script>
    <?php endif; ?>
</body>
</html> 