CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(160) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('admin','teacher','parent') NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS students (
  id INT AUTO_INCREMENT PRIMARY KEY,
  admission_no VARCHAR(40) UNIQUE,
  name VARCHAR(120) NOT NULL,
  class_name VARCHAR(50) NOT NULL,
  parent_user_id INT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (parent_user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS attendance (
  id INT AUTO_INCREMENT PRIMARY KEY,
  student_id INT NOT NULL,
  attendance_date DATE NOT NULL,
  status ENUM('present','absent','late') NOT NULL,
  taken_by INT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uniq_attendance (student_id, attendance_date),
  FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
  FOREIGN KEY (taken_by) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS results (
  id INT AUTO_INCREMENT PRIMARY KEY,
  student_id INT NOT NULL,
  term VARCHAR(30) NOT NULL,
  session VARCHAR(20) NOT NULL,
  subject VARCHAR(80) NOT NULL,
  score INT NOT NULL,
  teacher_remark TEXT,
  admin_approved TINYINT(1) DEFAULT 0,
  admin_remark TEXT,
  recorded_by INT NOT NULL,
  approved_by INT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
  FOREIGN KEY (recorded_by) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (approved_by) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS payments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  parent_id INT NOT NULL,
  student_id INT NOT NULL,
  reference VARCHAR(80) NOT NULL UNIQUE,
  amount INT NOT NULL,
  purpose VARCHAR(120) NOT NULL,
  status ENUM('pending','success','failed') DEFAULT 'pending',
  metadata JSON NULL,
  paid_at DATETIME NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (parent_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
);

INSERT INTO users (name, email, password_hash, role) VALUES
('PHIA Administrator', 'admin@phia.edu.ng', '$2y$12$mUY486egqduyE9Qe3OLL.OGstVIvBEimzemAYMCA0q/jr4UAuz9TC', 'admin'),
('Mrs. Ijeoma Form Teacher', 'teacher@phia.edu.ng', '$2y$12$mUY486egqduyE9Qe3OLL.OGstVIvBEimzemAYMCA0q/jr4UAuz9TC', 'teacher'),
('Mr. Briggs Parent', 'parent@phia.edu.ng', '$2y$12$mUY486egqduyE9Qe3OLL.OGstVIvBEimzemAYMCA0q/jr4UAuz9TC', 'parent')
ON DUPLICATE KEY UPDATE email = VALUES(email);

INSERT INTO students (admission_no, name, class_name, parent_user_id)
SELECT 'PHIA-001', 'Ada Briggs', 'JSS 1', u.id FROM users u WHERE u.email = 'parent@phia.edu.ng'
ON DUPLICATE KEY UPDATE name = VALUES(name);
