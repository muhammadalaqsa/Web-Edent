TYPE=TRIGGERS
triggers='CREATE DEFINER=`root`@`localhost` TRIGGER update_items_trigger\nAFTER UPDATE\nON items\nFOR EACH ROW\nBEGIN\n    INSERT INTO item_changes (item_id, change_type)\n    VALUES (NEW.id, \'UPDATE\');\nEND'
sql_modes=1098907648
definers='root@localhost'
client_cs_names='cp850'
connection_cl_names='cp850_general_ci'
db_cl_names='utf8mb4_general_ci'
created=1793582204307026
