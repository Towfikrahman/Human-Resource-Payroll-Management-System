<?php // form ar profile dui jaygay ei list
$sections = [
 'Basic Info'=>['emp_code'=>'Employee ID','name'=>'Employee Name','site_id'=>'Site','department_id'=>'Department','designation'=>'Designation',
   'joining_date'=>'Date of Joining','email'=>'Email','gender'=>'Gender','dob'=>'Date of Birth','mobile'=>'Mobile','nid_number'=>'NID Number'],
 'Address'=>['address'=>'Address','city'=>'City'],
 'Other Info'=>['signature'=>'Employee Signature','annual_salary'=>'Annual Salary']];
$options = [
 'site_id'=>array_column($db->query("SELECT site_id, CONCAT(site_name,' (',location,')') FROM sites")->fetch_all(), 1, 0),
 'department_id'=>array_column($db->query('SELECT department_id, department_name FROM departments')->fetch_all(), 1, 0),
 'gender'=>['Male'=>'Male','Female'=>'Female','Other'=>'Other']];
