<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title><?= $title ?></title>

    <style type="text/css">

        .grid-item {
            border: 1px solid #ddd; /* Border untuk item */
            border-radius: 4px; /* Sudut membulat */
            padding: 10px; /* Padding dalam item */
            box-shadow: 0 4px 8px rgba(0,0,0,0.1); /* Bayangan untuk efek */
        }
      
        table {
            border-left: 0.01em solid black;
            border-right: 0;
            border-top: 0.01em solid black;
            border-bottom: 0;
            border-collapse: collapse;
        }

        table td,
        table th {
            border-left: 0;
            border-right: 0.01em solid black;
            border-top: 0;
            border-bottom: 0.01em solid black;
        }
         
    </style>
</head>

<body>
    <br />
    <h3 align="center">Laporan Absensi <?= $user['nama_siswa'] ?>
        <h6>
            <?php if (!empty($tgl_awal) && !empty($tgl_akhir)) : ?>
                Tanggal : <?= mediumdate_indo(date($tgl_awal)) ?> - <?= mediumdate_indo(date($tgl_akhir)) ?>
            <?php endif ?>
            </h6>
    </h3>
    <?php
        if (!empty($tgl_awal) && !empty($tgl_akhir)){
            $this->db->where('tgl >=', $tgl_awal);
            $this->db->where('tgl <=', $tgl_akhir);
        }
        $sum_hadir = $this->db->get_where('absen', ['status' => 'Hadir', 'id_siswa' => $user['id_siswa']])->num_rows();

        if (!empty($tgl_awal) && !empty($tgl_akhir)){
            $this->db->where('tgl >=', $tgl_awal);
            $this->db->where('tgl <=', $tgl_akhir);
        }
        $sum_alpa = $this->db->get_where('absen', ['status' => 'Tidak Hadir', 'id_siswa' => $user['id_siswa']])->num_rows();

        if (!empty($tgl_awal) && !empty($tgl_akhir)){
            $this->db->where('tgl >=', $tgl_awal);
            $this->db->where('tgl <=', $tgl_akhir);
        }
        $sum_izin = $this->db->get_where('absen', ['status' => 'Izin', 'id_siswa' => $user['id_siswa']])->num_rows(); 
    ?>

    <div class="grid-item">
        <table width="100%" style="border-collapse: collapse; border: none;">
            <tr style="border: none;">
                <td width="100" style="border: none; padding: 3px;">NISN</td>
                <td style="border: none; padding: 3px;">: <?= $user['nis'] ?></td>
            </tr>
            <tr style="border: none;">
                <td style="border: none; padding: 3px;">Nama Lengkap</td>
                <td style="border: none; padding: 3px;">: <?= $user['nama_siswa'] ?></td>
            </tr>
            <tr style="border: none;">
                <td style="border: none; padding: 3px;">Pendidikan</td>
                <td style="border: none; padding: 3px;">: <?= $user['pend_name'] ?></td>
            </tr>
            <tr style="border: none;">
                <td style="border: none; padding: 3px;">Kelas</td>
                <td style="border: none; padding: 3px;">: <?= $user['class_name'] ?> <?= ($user['majors_name']) ? ' - ' . $user['majors_name'] : '' ?></td>
            </tr>
        </table>
    </div>
       
    <br />

    <div class="grid-item">
        <table width="100%" style="border-collapse: collapse; border: none;">
            <tr style="border: none;">
                <td style="border: none; padding: 3px;">Hadir : <?= ($sum_hadir) ? $sum_hadir : ' - ' ?></td>
                <td style="border: none; padding: 3px;">Alpa : <?= ($sum_alpa) ? $sum_alpa : ' - ' ?></td>
                <td style="border: none; padding: 3px;">Izin : <?= ($sum_izin) ? $sum_izin : ' - ' ?></td>
            </tr>
        </table>
    </div>

    <br />

    <table border="1" cellspacing="0" cellpadding="5" width="100%">
        <thead>
            <tr>
                <th>No.</th>
                <th>Tanggal</th>
                <th>Waktu</th>
                <th>Absensi</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>

            <?php $i = 1; foreach ($absen as $d) : ?>
          
                <tr>
                    <td>
                        <center><?= $i ?></center>
                    </td>
                    <td>
                        <center><?= mediumdate_indo($d['tgl']) ?></center>
                    </td>
                    <td>
                        <center><?= $d['waktu'] ?></center>
                    </td>
                    <td>
                        <center><?= $d['status'] ?></center>
                    </td>
                    <td>
                        <center><?= ($d['ket']) ? $d['ket'] : ' - ' ?></center>
                    </td>
                </tr>
            <?php $i++;
            endforeach ?>

        </tbody>
    </table>
</body>

</html>