<!-- Begin Page Content -->
<div class="container-fluid">

    <div class="row">
        <div class="col-md-12">
            <div class="card shadow mb-4">
                <div class="card-body">
                    <h4 class="mb-5 header-title"><i class="fas fa-list"></i> <?= $title ?>
                        <div class="float-right mr-1">
                            <a href="<?= base_url('admin/pegawai/tambah_pegawai') ?>" class="btn btn-block btn-custome btn-sm"><i class="fa fa-plus-circle"></i> Tambah</a>
                        </div>
                    </h4>
                    <?= $this->session->flashdata('message') ?>
                    <div class="card-footer bg-info text-white shadow mb-2">
                        <div class="card-body">
                            <i class="fa fa-bell"></i> Untuk setiap level <b>Guru</b> wajib menambahkan data kelas pengajar.
                        </div>
                    </div>
                    <div style="width:100%; overflow-x:scroll">
                        <table class="table table-hover display" id="mytable" cellspacing="0" width="100%">
                            <thead>
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">Nama Lengkap</th>
                                    <th scope="col">Email</th>
                                    <th scope="col">Telepon</th>
                                    <th scope="col">Level</th>
                                    <th scope="col">Kelas Pengajar</th>
                                    <th scope="col">Point Referral</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $i = 1;
                                foreach ($pegawai as $d) : ?>
                                    <tr>
                                        <th scope="row"><?= $i ?></th>
                                        <td><?= $d['nama'] ?></td>
                                        <td><?= $d['email'] ?></td>
                                        <td><?= $d['telp'] ?></td>
                                        <td>
                                            <?php if ($d['role_id'] == '2') : ?>
                                                <span class="badge badge-success">Kesiswaan</span>
                                            <?php elseif ($d['role_id'] == '3') : ?>
                                                <span class="badge badge-secondary">Bendahara</span>
                                            <?php elseif ($d['role_id'] == '4') : ?>
                                                <span class="badge badge-primary">Guru</span>
                                            <?php elseif ($d['role_id'] == '5') : ?>
                                                <span class="badge badge-warning">Pegawai Umum</span>
                                            <?php elseif ($d['role_id'] == '6') : ?>
                                                <span class="badge badge-light">Marketing</span>
                                            <?php endif ?>
                                        </td>
                                        <td>
                                            <a href="" class="badge badge-custome" data-toggle="modal" data-target="#dkData<?= $d['id'] ?>">Data Kelas Pengajar</a>
                                            <a href="" class="badge badge-success" data-toggle="modal" data-target="#dktData<?= $d['id'] ?>">Tambah</a>
                                        </td>
                                        <td><?= ($d['jumlah_reff'])? $d['jumlah_reff'] : '0' ?></td>
                                        <td>
                                            <a href="" class="badge badge-primary" data-toggle="modal" data-target="#wdData<?= $d['id'] ?>">Withdraw</a>
                                            <a href="<?= base_url('admin/pegawai/update_pegawai?id=') ?><?= $d['id'] ?>" class="badge badge-success">Edit</a>
                                            <a href="" class="badge badge-danger" data-toggle="modal" data-target="#deleteData<?= $d['id'] ?>">Hapus</a>

                                        </td>
                                    </tr>
                                <?php $i++;
                                endforeach ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Data Hapus  -->

        <?php foreach ($pegawai as $d) : ?>
            <!--delete Data-->
            <div class="modal fade" id="deleteData<?= $d['id'] ?>" role="dialog" aria-labelledby="addNewDataLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="addNewDataLabel">Hapus Pegawai</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <p>Anda yakin ingin menghapus data <?= $d['nama'] ?></p>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                            <a href="<?= base_url('admin/pegawai/hapus_pegawai?id=') ?><?= $d['id'] ?>" class="btn btn-danger"><i class="fa fa-trash"></i> Hapus</a>
                        </div>

                    </div>
                </div>
            </div>

            <div class="modal fade" id="wdData<?= $d['id'] ?>" role="dialog" aria-labelledby="addNewDataLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="addNewDataLabel">Withdraw Point Referral</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <form action="<?= base_url('admin/pegawai/withdraw') ?>" method="post">
                            <input type="hidden" name="id" value="<?= $d['id'] ?>">
                            <div class="modal-body">
                                <div class="form-group">
                                    <label>Jumlah Withdraw</label>
                                    <input type="number" class="form-control" name="jumlah" placeholder="Jumlah Withdraw">
                                </div>
                            </div>

                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                                <button type="submit" class="btn btn-custome"><i class="fa fa-money-check-alt"></i> Withdraw</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="dktData<?= $d['id'] ?>" role="dialog" aria-labelledby="addNewDataLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="addNewDataLabel">Tambah Kelas Pengajar</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <form action="<?= base_url('admin/pegawai/kelas_pengajar') ?>" method="post">
                            <input type="hidden" name="id_peng" value="<?= $d['id'] ?>">
                            <div class="modal-body">
                           
                                <div class="form-group">
                                    <label>Pendidikan</label>
                                    <select class="form-control" id="pendidikan<?= $d['id'] ?>" name="pendidikan">
                                        <option>- Pilih pendidikan -</option>
                                        <?php foreach ($pendidikan as $row) : ?>
                                            <option value="<?= $row['id'] ?>"><?= $row['nama'] ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <?= form_error('pendidikan', '<small class="text-danger pl-3">', ' </small>') ?>
                                </div>
                            
                                <div id="major-kelas<?= $d['id'] ?>"></div>

                            </div>

                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                                <button type="submit" class="btn btn-custome">Tambah</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="dkData<?= $d['id'] ?>" role="dialog" aria-labelledby="addNewDataLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="addNewDataLabel">Data Kelas Pengajar</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                            <div class="modal-body">
                               <table class="table table-bordered">
                                <tr>
                                    <td>Pendidikan</td>
                                    <td>Kelas</td>
                                    <td>Aksi</td>
                                </tr>
                                <?php $kelas_pengajar = $this->Main_model->get_kelas_pengajar(['id_peng' => $d['id']]); ?>
                                <?php foreach ($kelas_pengajar as $kp) : ?>
                                    <tr>
                                        <td><?= $kp['pend_name'] ?></td>
                                        <td><?= $kp['class_name'] ?> <?= ($kp['majors_name']) ? ' - '.$kp['majors_name'] : '' ?></td>
                                        <td><a href="<?= base_url('admin/pegawai/hapus_kelas_pengajar?id='.$kp['id']) ?>" class="badge badge-danger" onclick="return confirm('Hapus data?');">Hapus</a></td>
                                    </tr>
                                <?php endforeach; ?>
                               </table>
                            
                            </div>

                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                            </div>
                    </div>
                </div>
            </div>

        <?php endforeach ?>

    </div>

</div>


<script type="text/javascript">
    $(document).ready(function() {
        <?php foreach ($pegawai as $d) : ?>
            $('#pendidikan<?= $d['id'] ?>').change(function() {
                id = <?= $d['id'] ?>;
                $.ajax({
                    url: '<?= site_url('get/get_majors_kelas_pegawai'); ?>',
                    data: {
                        id: id,
                        pend: this.value
                    },
                    method: 'post',
                    success: function(data) {
                        $('#major-kelas'+id).html(data);
                        
                        $('#jurusan'+id).change(function() {
                            $.ajax({
                                type: 'POST',
                                url: '<?= site_url('get/get_kelas_majors'); ?>',
                                data: {
                                    majors: this.value
                                },
                                cache: false,
                                success: function(response) {
                                    if (response.trim() === '') {
                                        $('#div-kelas'+id).hide();
                                    } else {
                                        $('#kelas'+id).html(response);
                                        $('#div-kelas'+id).show();
                                    }
                                }
                            });
                        });

                    }
                });
            });
        <?php endforeach; ?>
    });
</script>
