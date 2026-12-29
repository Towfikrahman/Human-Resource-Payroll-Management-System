USE hrms;
ALTER TABLE sites DROP INDEX site_name, ADD UNIQUE(site_name, location);
