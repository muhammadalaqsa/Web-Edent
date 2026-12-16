TYPE=TRIGGERS
triggers='CREATE DEFINER=`root`@`localhost` TRIGGER before_loan_payment_delete\nBEFORE DELETE\nON loan_payment FOR EACH ROW\nBEGIN\n    IF OLD.Payment_Date < DATE_SUB(NOW(), INTERVAL 30 DAY) THEN\n        SIGNAL SQLSTATE \'45000\'\n            SET MESSAGE_TEXT = \'Angsuran lebih dari 30 hari tidak boleh dibatalkan\';\n    END IF;\nEND' 'CREATE DEFINER=`root`@`localhost` TRIGGER after_loan_payment_delete\nAFTER DELETE\nON loan_payment FOR EACH ROW\nBEGIN\n    IF OLD.Account_ID IS NOT NULL THEN\n        UPDATE account\n        SET Balance = Balance + OLD.Payment_Amount\n        WHERE Account_ID = OLD.Account_ID;\n    END IF;\nEND'
sql_modes=1098907648 1098907648
definers='root@localhost' 'root@localhost'
client_cs_names='cp850' 'cp850'
connection_cl_names='cp850_general_ci' 'cp850_general_ci'
db_cl_names='utf8mb4_unicode_ci' 'utf8mb4_unicode_ci'
created=1794194614421392 1794194621174868
