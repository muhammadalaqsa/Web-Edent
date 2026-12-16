TYPE=VIEW
query=select `m`.`nama` AS `nama_mahasiswa`,`mk`.`nama_mk` AS `nama_mk`,`n`.`nilai` AS `nilai` from ((`db_akademik`.`nilai` `n` join `db_akademik`.`mahasiswa` `m` on(`n`.`nim` = `m`.`nim`)) join `db_akademik`.`matakuliah` `mk` on(`n`.`kode_mk` = `mk`.`kode_mk`))
md5=9e7e9d80b179b8cdd8e200cc57d71064
updatable=1
algorithm=0
definer_user=root
definer_host=localhost
suid=2
with_check_option=0
timestamp=0001777432010906341
create-version=2
source=select m.nama as nama_mahasiswa, mk.nama_mk as nama_mk, n.nilai from nilai n join mahasiswa m on n.nim = m.nim join matakuliah mk on n.kode_mk = mk.kode_mk
client_cs_name=cp850
connection_cl_name=cp850_general_ci
view_body_utf8=select `m`.`nama` AS `nama_mahasiswa`,`mk`.`nama_mk` AS `nama_mk`,`n`.`nilai` AS `nilai` from ((`db_akademik`.`nilai` `n` join `db_akademik`.`mahasiswa` `m` on(`n`.`nim` = `m`.`nim`)) join `db_akademik`.`matakuliah` `mk` on(`n`.`kode_mk` = `mk`.`kode_mk`))
mariadb-version=100432
