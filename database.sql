CREATE TABLE IF NOT EXISTS users (
  id int(11) NOT NULL AUTO_INCREMENT,
  username varchar(50) NOT NULL,
  password varchar(255) NOT NULL,
  email varchar(100) NOT NULL,
  role enum('admin','employee') NOT NULL DEFAULT 'employee',
  created_at timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY username (username),
  UNIQUE KEY email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE IF NOT EXISTS employees (
  id int(11) NOT NULL AUTO_INCREMENT,
  user_id int(11) NOT NULL,
  full_name varchar(100) NOT NULL,
  position varchar(100) DEFAULT NULL,
  department varchar(100) DEFAULT NULL,
  hire_date date DEFAULT NULL,
  status enum('active','inactive') NOT NULL DEFAULT 'active',
  created_at timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY user_id (user_id),
  CONSTRAINT employees_ibfk_1 FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE IF NOT EXISTS work_sessions (
  id int(11) NOT NULL AUTO_INCREMENT,
  user_id int(11) NOT NULL,
  start_time datetime NOT NULL,
  end_time datetime DEFAULT NULL,
  status enum('active','completed') NOT NULL DEFAULT 'active',
  created_at timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY user_id (user_id),
  CONSTRAINT work_sessions_ibfk_1 FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE IF NOT EXISTS tasks (
  id int(11) NOT NULL AUTO_INCREMENT,
  title varchar(255) NOT NULL,
  description text,
  status enum('pending','in_progress','completed') NOT NULL DEFAULT 'pending',
  notes text,
  created_at timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE IF NOT EXISTS session_tasks (
  id int(11) NOT NULL AUTO_INCREMENT,
  session_id int(11) NOT NULL,
  task_id int(11) NOT NULL,
  assigned_at timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY session_id (session_id),
  KEY task_id (task_id),
  CONSTRAINT session_tasks_ibfk_1 FOREIGN KEY (session_id) REFERENCES work_sessions (id) ON DELETE CASCADE,
  CONSTRAINT session_tasks_ibfk_2 FOREIGN KEY (task_id) REFERENCES tasks (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Insert sample admin and employee users
INSERT INTO users (username, password, email, role, created_at) VALUES
('admin', '$2y$10$ZSoYxQhhTuhsg5HuukfdNOHc0F4rraFI4dM1jDIUN6yOBpVwdVNHu', 'admin@example.com', 'admin', NOW()),
('employee', '$2y$10$GghuCcXrchSGn8sz.PR7WO65lV681h2oPtP3uAcYE1sNwov1yiWN2', 'employee@example.com', 'employee', NOW());

-- Insert sample employees
INSERT INTO employees (user_id, full_name, position, department, hire_date, status) VALUES
((SELECT id FROM users WHERE username = 'employee'), 'John Doe', 'Software Developer', 'IT', '2023-01-15', 'active');

-- Insert sample tasks
INSERT INTO tasks (title, description, status, created_at) VALUES
('Complete project documentation', 'Create comprehensive documentation for the Company Dashboard project.', 'pending', NOW()),
('Fix login bug', 'Investigate and fix the login authentication issue on the employee portal.', 'pending', NOW()),
('Create monthly report', 'Generate the monthly employee productivity report for management.', 'pending', NOW()); 