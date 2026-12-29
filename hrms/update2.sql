USE hrms;
CREATE OR REPLACE VIEW payroll_history AS
SELECT x.*, ROUND(x.earnings*x.tax_percent/100,2) AS tax,
 GREATEST(ROUND(x.earnings*(1-x.tax_percent/100)-x.other_deduction-x.advance_amount,2),0) AS net_pay
FROM (SELECT p.*, e.emp_code, e.name, e.designation, s.site_name,
  DAY(LAST_DAY(p.pay_month)) AS total_days,
  DAY(LAST_DAY(p.pay_month))-p.weekly_off_days-p.holiday_days AS working_days,
  ROUND((p.monthly_salary + p.monthly_salary*p.basic_percent/100*p.bonus_percent/100)
   *LEAST(1, p.present_days/GREATEST(1, DAY(LAST_DAY(p.pay_month))-p.weekly_off_days-p.holiday_days)),2) AS earnings
 FROM payrolls p JOIN employees e USING(employee_id) LEFT JOIN sites s USING(site_id)) x;

ALTER TABLE employees ADD UNIQUE(nid_number);
