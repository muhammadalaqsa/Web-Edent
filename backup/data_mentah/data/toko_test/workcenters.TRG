TYPE=TRIGGERS
triggers='CREATE DEFINER=`root`@`localhost` TRIGGER before_workcenters_insert\nBEFORE INSERT\nON WorkCenters FOR EACH ROW\nBEGIN\n    DECLARE rowcount INT;\n    \n    SELECT COUNT(*) \n    INTO rowcount\n    FROM WorkCenterStats;\n    \n    IF rowcount > 0 THEN\n        UPDATE WorkCenterStats\n        SET totalCapacity = totalCapacity + new.capacity;\n    ELSE\n        INSERT INTO WorkCenterStats(totalCapacity)\n        VALUES(new.capacity);\n    END IF; \n\nEND'
sql_modes=1098907648
definers='root@localhost'
client_cs_names='cp850'
connection_cl_names='cp850_general_ci'
db_cl_names='utf8mb4_general_ci'
created=1793583335615052
