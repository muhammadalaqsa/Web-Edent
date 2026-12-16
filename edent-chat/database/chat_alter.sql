-- Penanda pengirim: kolom sender_id saja tidak cukup, karena id client dan id editor bisa sama (mis. keduanya 1).
ALTER TABLE message
  ADD COLUMN sender_role VARCHAR(10) NOT NULL DEFAULT 'client' AFTER sender_id;
