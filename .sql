CREATE TABLE form_submissions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(255) NOT NULL,
    last_name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    job_title VARCHAR(255) NOT NULL,
    company_size TEXT NOT NULL,
    industry VARCHAR(255) NOT NULL,
    agree BOOLEAN NOT NULL,
    submission_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

