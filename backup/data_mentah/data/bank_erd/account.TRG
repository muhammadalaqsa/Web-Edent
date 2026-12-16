TYPE=TRIGGERS
triggers='CREATE DEFINER=`root`@`localhost` TRIGGER before_account_update\nBEFORE UPDATE\nON account FOR EACH ROW\nBEGIN\n    IF NEW.Balance < 0 THEN\n        SIGNAL SQLSTATE \'45000\'\n            SET MESSAGE_TEXT = \'Saldo tidak boleh negatif\';\n    END IF;\n\n    IF NEW.Account_Number <> OLD.Account_Number THEN\n        SIGNAL SQLSTATE \'45000\'\n            SET MESSAGE_TEXT = \'Account_Number tidak boleh diubah\';\n    END IF;\nEND' 'CREATE DEFINER=`root`@`localhost` TRIGGER after_account_update\nAFTER UPDATE\nON account FOR EACH ROW\nBEGIN\n    IF OLD.Balance <> NEW.Balance THEN\n        INSERT INTO account_balance_log (Account_ID, Old_Balance, New_Balance, Difference)\n        VALUES (OLD.Account_ID, OLD.Balance, NEW.Balance, NEW.Balance - OLD.Balance);\n    END IF;\nEND'
sql_modes=1098907648 1098907648
definers='root@localhost' 'root@localhost'
client_cs_names='cp850' 'cp850'
connection_cl_names='cp850_general_ci' 'cp850_general_ci'
db_cl_names='utf8mb4_unicode_ci' 'utf8mb4_unicode_ci'
created=1794194547076844 1794194547083215
