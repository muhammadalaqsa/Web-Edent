TYPE=TRIGGERS
triggers='CREATE DEFINER=`root`@`localhost` TRIGGER after_members_insert\nAFTER INSERT\nON members FOR EACH ROW\nBEGIN\n    IF NEW.birthDate IS NULL THEN\n        INSERT INTO reminders(memberId, message)\n        VALUES(new.id,CONCAT(\'Hi \', NEW.name, \', please update your date of birth.\'));\n    END IF;\nEND'
sql_modes=1098907648
definers='root@localhost'
client_cs_names='cp850'
connection_cl_names='cp850_general_ci'
db_cl_names='utf8mb4_general_ci'
created=1793584402284028
