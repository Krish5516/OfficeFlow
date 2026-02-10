-- Create tasks table
CREATE TABLE IF NOT EXISTS `tasks` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `title` varchar(255) NOT NULL,
    `description` text DEFAULT NULL,
    `status` enum('pending','in_progress','completed') NOT NULL DEFAULT 'pending',
    `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Create session_tasks join table
CREATE TABLE IF NOT EXISTS `session_tasks` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `session_id` int(11) NOT NULL,
    `task_id` int(11) NOT NULL,
    `status` enum('pending','in_progress','completed') NOT NULL DEFAULT 'pending',
    `notes` text DEFAULT NULL,
    `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `session_id` (`session_id`),
    KEY `task_id` (`task_id`),
    CONSTRAINT `session_tasks_ibfk_1` FOREIGN KEY (`session_id`) REFERENCES `work_sessions` (`id`) ON DELETE CASCADE,
    CONSTRAINT `session_tasks_ibfk_2` FOREIGN KEY (`task_id`) REFERENCES `tasks` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert some sample tasks
INSERT INTO `tasks` (`title`, `description`, `status`) VALUES
('Complete project documentation', 'Write detailed documentation for the current project', 'pending'),
('Bug fixes for login feature', 'Fix reported bugs in the login functionality', 'pending'),
('Design new landing page', 'Create mockups for the new landing page', 'pending'),
('Implement payment gateway', 'Integrate Stripe payment gateway into the app', 'pending'),
('Optimize database queries', 'Review and optimize slow database queries', 'pending'); 