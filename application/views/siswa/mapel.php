<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <div class="row">
        <div class="col-lg-12">
            <div class="card shadow mb-4">
                <div class="card-body">
                    <h1 class="h3 mb-4 text-gray-800"><i class="fas fa-list"></i> <?= $title ?></h1>
                 
                    <div style="width:100%; overflow-x:scroll">
                        <table class="table table-hover" id="mytable">
                            <thead>
                                <tr>
                                    <th scope="col">No</th>
                                    <th scope="col">Mata Pelajaran</th>
                                    <th scope="col">Guru</th>
                                    <th scope="col">Hari</th>
                                    <th scope="col">Jam</th>
                                </tr>
                            </thead>
                            <tbody>

                                <?php $i = 1; foreach ($mapel as $d) : ?>
                                <?php 
                                $currentDate = date('Y-m-d');
                                $dr_tgl = isset($d['dr_tgl']) ? $d['dr_tgl'] : null;
                                $to_tgl = isset($d['to_tgl']) ? $d['to_tgl'] : null;
                                if ($dr_tgl && $to_tgl && $currentDate >= $dr_tgl && $currentDate <= $to_tgl) : ?>
                                    <tr>
                                        <th width="50"><?= $i ?></th>
                                        <td><?= $d['kode_mapel'] .' - '. $d['nama_mapel'] ?> 
                                            <?php if($d['link']) : ?>
                                            <a href="<?= $d['link'] ?>" target="_blank" class="badge badge-custome"><i class="fa fa-eye"></i> View</a>
                                            <?php endif ?>
                                        </td>
                                        <td><?= $d['guru'] ?></td>
                                        <td><?= $d['hari'] ?></td>
                                        <td><?= $d['jam'] ?></td>
                                    </tr>
                                <?php endif ?>
                                <?php $i++; endforeach ?>

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /.container-fluid -->

</div>
<!-- End of Main Content -->