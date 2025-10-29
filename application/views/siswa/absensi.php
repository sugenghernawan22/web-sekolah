<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <div class="row">
        <div class="col-lg-12">
            <div class="card shadow mb-4">
                <div class="card-body">
                    <h1 class="h3 mb-4 text-gray-800"><i class="fas fa-list"></i> <?= $title ?>
                        <div class="float-right pr-1">
                            <a href="" class="btn btn-block btn-custome btn-sm" data-toggle="modal" data-target="#printData"><i class="fa fa-print"></i> Print</a>
                        </div>
                    </h1>
                    <div class="card-footer bg-info text-white shadow mb-2">
                        <div class="card-body">
                            <i class="fa fa-bell"></i> Jika ada data yang kurang valid di bawah ini, Silahkan hubungi ke pengurus melalui <a href="<?= base_url('siswa/konseling') ?>" class="badge badge-primary"> Konseling</a>
                        </div>
                    </div>
                    <div style="width:100%; overflow-x:scroll">
                        <table class="table table-hover" id="mytable">
                            <thead>
                                <tr>
                                    <th scope="col">No</th>
                                    <th scope="col">Tanggal</th>
                                    <th scope="col">Waktu</th>
                                    <th scope="col">Absensi</th>
                                    <th scope="col">Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>

                                <?php $i = 1; foreach ($data as $d) : ?>
                                    <tr>
                                        <th width="50"><?= $i ?></th>
                                        <td><?= mediumdate_indo($d['tgl']) ?></td>
                                        <td><?= $d['waktu'] ?></td>
                                        <td><?= $d['status'] ?></td>
                                        <td><?= ($d['ket']) ? $d['ket'] : ' - ' ?></td>
                                    </tr>
                                <?php $i++; endforeach ?>

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /.container-fluid -->

<!--print Data-->
<div class="modal fade" id="printData" role="dialog" aria-labelledby="addNewDataLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addNewDataLabel"><i class="fa fa-print"></i> Print <?= $title ?></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form target="_blank" action="<?= base_url('laporan/laporan_absensi_persiswa') ?>" method="post">
                <div class="modal-body">

                    <input type="hidden" name="siswa" value="<?= $user['id'] ?>">

                    <div class="form-group">
                        <label for="tgl_awal">Dari Tanggal</label>
                        <input class="form-control" type="date" id="tgl_awal" name="tgl_awal" value="<?= set_value('tgl_awal') ?>">
                        <?= form_error('tgl_awal', '<small class="text-danger pl-3">', '</small>'); ?>
                    </div>
                    <div class="form-group">
                        <label for="tgl_akhir">Sampai Tanggal</label>
                        <input class="form-control" type="date" id="tgl_akhir" name="tgl_akhir" value="<?= set_value('tgl_akhir') ?>">
                        <?= form_error('tgl_akhir', '<small class="text-danger pl-3">', '</small>'); ?>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-custome"><i class="fa fa-print"></i> Print</button>
                </div>
            </form>
        </div>
    </div>
</div>

</div>
<!-- End of Main Content -->