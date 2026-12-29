CREATE DATABASE IF NOT EXISTS hrms CHARACTER SET utf8mb4;
USE hrms;
CREATE TABLE users(user_id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(80) NOT NULL, email VARCHAR(120) NOT NULL UNIQUE,
 password_hash VARCHAR(255) NOT NULL, otp_hash VARCHAR(255), otp_expires_at DATETIME);
CREATE TABLE sites(site_id INT AUTO_INCREMENT PRIMARY KEY, site_name VARCHAR(100) NOT NULL, location VARCHAR(120) NOT NULL, UNIQUE(site_name,location));
CREATE TABLE departments(department_id INT AUTO_INCREMENT PRIMARY KEY, department_name VARCHAR(100) NOT NULL UNIQUE);
CREATE TABLE employees(employee_id INT AUTO_INCREMENT PRIMARY KEY, emp_code VARCHAR(20) NOT NULL UNIQUE, name VARCHAR(100) NOT NULL,
 site_id INT, department_id INT, designation VARCHAR(80), joining_date DATE, email VARCHAR(120), gender ENUM('Male','Female','Other'),
 dob DATE, mobile VARCHAR(20), nid_number VARCHAR(20) UNIQUE, address VARCHAR(255), city VARCHAR(80), signature VARCHAR(255), photo_path VARCHAR(255),
 annual_salary DECIMAL(12,2) NOT NULL DEFAULT 0, basic_percent DECIMAL(5,2) NOT NULL DEFAULT 40, bonus_percent DECIMAL(5,2) NOT NULL DEFAULT 0,
 tax_percent DECIMAL(5,2) NOT NULL DEFAULT 5, other_deduction DECIMAL(10,2) NOT NULL DEFAULT 0,
 FOREIGN KEY(site_id) REFERENCES sites(site_id) ON DELETE SET NULL,
 FOREIGN KEY(department_id) REFERENCES departments(department_id) ON DELETE SET NULL);
CREATE TABLE attendance(attendance_id INT AUTO_INCREMENT PRIMARY KEY, employee_id INT NOT NULL, att_date DATE NOT NULL,
 status ENUM('P','AM','PM','A') NOT NULL, UNIQUE(employee_id,att_date),
 FOREIGN KEY(employee_id) REFERENCES employees(employee_id) ON DELETE CASCADE);
CREATE TABLE holidays(holiday_id INT AUTO_INCREMENT PRIMARY KEY, holiday_date DATE NOT NULL UNIQUE);
CREATE TABLE notes(note_id INT AUTO_INCREMENT PRIMARY KEY, employee_id INT, title VARCHAR(150) NOT NULL, content TEXT,
 advance_amount DECIMAL(10,2), deduct_month DATE, is_pinned TINYINT(1) NOT NULL DEFAULT 0, created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(employee_id) REFERENCES employees(employee_id) ON DELETE CASCADE);
CREATE TABLE payrolls(payroll_id INT AUTO_INCREMENT PRIMARY KEY, employee_id INT NOT NULL, pay_month DATE NOT NULL,
 monthly_salary DECIMAL(12,2), basic_percent DECIMAL(5,2), bonus_percent DECIMAL(5,2), tax_percent DECIMAL(5,2),
 other_deduction DECIMAL(10,2), advance_amount DECIMAL(10,2), present_days DECIMAL(4,1), weekly_off_days INT, holiday_days INT,
 submitted_at DATETIME DEFAULT CURRENT_TIMESTAMP, UNIQUE(employee_id,pay_month),
 FOREIGN KEY(employee_id) REFERENCES employees(employee_id) ON DELETE CASCADE);

CREATE VIEW payroll_history AS
SELECT x.*, ROUND(x.earnings*x.tax_percent/100,2) AS tax,
 GREATEST(ROUND(x.earnings*(1-x.tax_percent/100)-x.other_deduction-x.advance_amount,2),0) AS net_pay
FROM (SELECT p.*, e.emp_code, e.name, e.designation, s.site_name,
  DAY(LAST_DAY(p.pay_month)) AS total_days,
  DAY(LAST_DAY(p.pay_month))-p.weekly_off_days-p.holiday_days AS working_days,
  ROUND((p.monthly_salary + p.monthly_salary*p.basic_percent/100*p.bonus_percent/100)
   *LEAST(1, p.present_days/GREATEST(1, DAY(LAST_DAY(p.pay_month))-p.weekly_off_days-p.holiday_days)),2) AS earnings
 FROM payrolls p JOIN employees e USING(employee_id) LEFT JOIN sites s USING(site_id)) x;

DELIMITER $$
CREATE TRIGGER notes_check_insert BEFORE INSERT ON notes FOR EACH ROW
BEGIN
 IF NEW.advance_amount IS NOT NULL AND (NEW.advance_amount<=0 OR NEW.employee_id IS NULL OR NEW.deduct_month IS NULL) THEN
  SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Advance needs an employee, a month and a positive amount';
 END IF;
END$$
CREATE TRIGGER notes_check_update BEFORE UPDATE ON notes FOR EACH ROW
BEGIN
 IF NEW.advance_amount IS NOT NULL AND (NEW.advance_amount<=0 OR NEW.employee_id IS NULL OR NEW.deduct_month IS NULL) THEN
  SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Advance needs an employee, a month and a positive amount';
 END IF;
END$$
CREATE PROCEDURE generate_payroll(IN p_emp INT, IN p_month DATE)
BEGIN
 DECLARE d, last_d DATE; DECLARE off_days, hol_days INT DEFAULT 0;
 DECLARE present DECIMAL(4,1); DECLARE adv DECIMAL(10,2);
 SET d = DATE_FORMAT(p_month,'%Y-%m-01'); SET p_month = d; SET last_d = LAST_DAY(d);
 WHILE d <= last_d DO
  IF DAYOFWEEK(d) IN (6,7) THEN SET off_days = off_days+1;  -- Friday, Saturday
  ELSEIF EXISTS(SELECT 1 FROM holidays WHERE holiday_date=d) THEN SET hol_days = hol_days+1;
  END IF;
  SET d = d + INTERVAL 1 DAY;
 END WHILE;
 SELECT COALESCE(SUM(CASE status WHEN 'P' THEN 1 WHEN 'A' THEN 0 ELSE 0.5 END),0) INTO present FROM attendance
  WHERE employee_id=p_emp AND att_date BETWEEN p_month AND last_d AND DAYOFWEEK(att_date) NOT IN (6,7)
  AND att_date NOT IN (SELECT holiday_date FROM holidays);
 SELECT COALESCE(SUM(advance_amount),0) INTO adv FROM notes
  WHERE employee_id=p_emp AND DATE_FORMAT(deduct_month,'%Y-%m')=DATE_FORMAT(p_month,'%Y-%m');
 REPLACE INTO payrolls(employee_id,pay_month,monthly_salary,basic_percent,bonus_percent,tax_percent,other_deduction,
  advance_amount,present_days,weekly_off_days,holiday_days)
 SELECT employee_id,p_month,annual_salary/12,basic_percent,bonus_percent,tax_percent,other_deduction,adv,present,off_days,hol_days
 FROM employees WHERE employee_id=p_emp;
END$$
DELIMITER ;

INSERT INTO sites(site_name,location) VALUES('Head Office','Dhaka'),('Branch','Savar');
INSERT INTO departments(department_name) VALUES('Human Resource'),('IT'),('Marketing');
INSERT INTO users(name,email,password_hash) VALUES('Admin','admin@gmail.com','$5$dH0HQU4mgNJE2Zxg$zLKT.GKqMwF1D/Gi092hi3B0PgvyzZHZouTBSH5EWf7');
