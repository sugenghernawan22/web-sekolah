<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <div class="row">
        <div class="col-lg-12">
            <div class="card shadow mb-4">
                <div class="card-body">
                    <h1 class="h3 mb-4 text-gray-800"><i class="fas fa-list"></i> <?= $title ?>
                        <div class="float-right">
                            <a href="" class="btn btn-block btn-sm btn-custome" data-toggle="modal" data-target="#addNewData"><i class="fa fa-plus-circle"></i> Tambah Data</a>
                        </div>
                    </h1>
                    <?= $this->session->flashdata('message') ?>
                    <div style="width:100%; overflow-x:scroll">
                        <table class="table table-hover" id="mytable">
                            <thead>
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">Nama siswa</th>
                                    <th scope="col">Kursi</th>
                                    <th scope="col">Tipe</th>
                                    <th scope="col">Pendidikan</th>
                                    <th scope="col">Kelas</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $i = 1;
                                foreach ($kursi as $d) : ?>
                                    <tr>
                                        <th scope="row"><?= $i ?></th>
                                        <td><?php if (!$d['id_siswa']) : ?>
                                                <span class="badge badge-danger">Masih kosong</span>
                                                <a href="#" class="badge badge-success" data-toggle="modal" data-target="#tambahsiswa<?= $d['id'] ?>">Tambah</a>
                                            <?php else : ?>
                                                <span class="p-2 badge badge-secondary"><?= $d['nama_siswa'] ?></span>
                                                <a href="#" class="badge badge-success" data-toggle="modal" data-target="#ubahsiswa<?= $d['id'] ?>">Ubah</a>
                                                <a href="#" class="badge badge-danger" data-toggle="modal" data-target="#kosongData<?= $d['id'] ?>">Kosongkan</a>
                                            <?php endif ?>
                                        </td>
                                        <td><?= $d['nama'] ?></td>
                                        <td><?= $d['tipe'] ?></td>
                                        <td><?= $d['pend_name'] ?></td>
                                        <td><?= $d['class_name'] ?> <?= ($d['majors_name']) ? ' - '.$d['majors_name'] : '' ?></td>
                                        <td>
                                            <a href="#" class="badge badge-custome" data-toggle="modal" data-target="#updateData<?= $d['id'] ?>">Edit</a>
                                            <a href="#" class="badge badge-danger" data-toggle="modal" data-target="#deleteData<?= $d['id'] ?>">Hapus</a>
                                        </td>
                                    </tr>

                                    <!--update Data-->
                                    <div class="modal fade" id="updateData<?= $d['id'] ?>" role="dialog" aria-labelledby="addNewDataLabel" aria-hidden="true">
                                        <div class="modal-dialog" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="addNewDataLabel">Update Data Kursi</h5>
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <form action="<?= base_url('admin/kursi/update_data_kursi') ?>" method="post">
                                                    <div class="modal-body">

                                                        <div class="form-group">
                                                            <label for="">Nama Kursi</label>
                                                            <input type="text" class="form-control" id="kursi" name="kursi" value="<?= $d['nama'] ?>" placeholder="Nama Kursi">
                                                        </div>
                                                        <input type="hidden" name="id" id="id" value="<?= $d['id'] ?>">

                                                        <div class="form-group">
                                                            <label for="tipe">Tipe</label>
                                                            <select class="form-control" id="tipe" name="tipe">

                                                                <?php if ($d['tipe'] == 'Kursi A') : ?>
                                                                    <option value="Kursi A">
                                                                        Kursi A (Terpilih)
                                                                    </option>
                                                                    <option value="Kursi B">Kursi B</option>
                                                                <?php elseif ($d['tipe'] == 'Kursi B') : ?>
                                                                    <option value="Kursi B">
                                                                        Kursi B (Terpilih)
                                                                    </option>
                                                                    <option value="Kursi A">Kursi A</option>
                                                                <?php endif; ?>

                                                                <option value="">Kursi A</option>
                                                                <option value="Kursi B">Kursi B</option>
                                                            </select>
                                                        </div>

                                                        <div class="form-group">
                                                            <label for="pendidikan">Jenjang Pendidikan</label>
                                                            <input type="text" class="form-control" value="<?= $d['pend_name'] ?>" disabled>
                                                        </div>

                                                        <?php if($d['majors_name']) : ?>
                                                        <div class="form-group">
                                                            <label>Kejuruan</label>
                                                            <input type="text" class="form-control" value="<?= $d['majors_name'] ?>" disabled>
                                                        </div>
                                                        <?php endif ?>
                                                        
                                                        <div class="form-group">
                                                            <label for="kelas">Nama Kelas</label>
                                                            <input type="text" class="form-control" value="<?= $d['class_name'] ?>" disabled>
                                                        </div>

                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                                                        <button type="submit" class="btn btn-custome">Update</button>
                                                    </div>

                                                </form>
                                            </div>
                                        </div>
                                    </div>


                                    <div class="modal fade" id="tambahsiswa<?= $d['id'] ?>" role="dialog" aria-labelledby="addNewDataLabel" aria-hidden="true">
                                        <div class="modal-dialog" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="addNewDataLabel">Tambah Isi Kursi</h5>
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <form action="<?= base_url('admin/kursi/tambah_isi_kursi') ?>" method="post">
                                                    <div class="modal-body">
                                                        <input type="hidden" name="id" id="id" value="<?= $d['id'] ?>">
                                                        <input type="hidden" name="page" value="admin">
                                                        <div class="form-group">
                                                            <label for="siswa">siswa</label>
                                                            <select style="width:100%!important;" class="form-control js-example-basic-single" name="siswa">
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                                                        <button type="submit" class="btn btn-custome">Tambah</button>
                                                    </div>

                                                </form>
                                            </div>
                                        </div>
                                    </div>


                                    <div class="modal fade" id="ubahsiswa<?= $d['id'] ?>" role="dialog" aria-labelledby="addNewDataLabel" aria-hidden="true">
                                        <div class="modal-dialog" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="addNewDataLabel">Ubah Isi Kursi</h5>
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <form action="<?= base_url('admin/kursi/update_isi_kursi') ?>" method="post">
                                                    <div class="modal-body">
                                                        <input type="hidden" name="id" id="id" value="<?= $d['id'] ?>">
                                                        <input type="hidden" name="page" value="admin">
                                                        <div class="form-group">
                                                            <label for="siswa">Nama siswa</label>
                                                            <input type="text" class="form-control" value="<?= $d['nama_siswa'] ?>" disabled>
                                                        </div>
                                                        <div class="form-group text-center">
                                                            Ubah ke <i class="fa fa-exchange"></i>
                                                        </div>

                                                        <div class="form-group">
                                                            <label for="siswa">siswa</label>
                                                            <select style="width:100%!important;" class="form-control js-example-basic-single" name="siswa">
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                                                        <button type="submit" class="btn btn-custome">Ubah</button>
                                                    </div>

                                                </form>
                                            </div>
                                        </div>
                                    </div>

                                    <!--delete Data-->
                                    <div class="modal fade" id="deleteData<?= $d['id'] ?>" role="dialog" aria-labelledby="addNewDataLabel" aria-hidden="true">
                                        <div class="modal-dialog" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="addNewDataLabel">Hapus Kursi</h5>
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                    <p>Anda yakin ingin menghapus data Kursi <b><?= $d['nama'] ?></b></p>
                                                </div>

                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                                                    <a href="<?= base_url('admin/kursi/hapus_kursi?id='.$d['id'].'&id_kelas='.$d['id_kelas'].'&page=admin') ?>" class="btn btn-danger"><i class="fa fa-trash"></i> Hapus</a>
                                                </div>

                                            </div>
                                        </div>
                                    </div>

                                    <!--kosong Data-->
                                    <div class="modal fade" id="kosongData<?= $d['id'] ?>" role="dialog" aria-labelledby="addNewDataLabel" aria-hidden="true">
                                        <div class="modal-dialog" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="addNewDataLabel">Kosongkan Kursi</h5>
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                    <p>Anda yakin ingin mengosongkan data Kursi <b><?= $d['nama'] ?></b></p>
                                                </div>

                                                <div class="modal-footer">
                                                    <form action="<?= base_url('admin/kursi/kosongkan_kursi') ?>" method="post">
                                                        <input type="hidden" name="id" id="id" value="<?= $d['id'] ?>">
                                                        <input type="hidden" name="page" value="admin">
                                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                                                        <button type="submit" class="btn btn-danger">Kosongkan</button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php $i++;
                                endforeach ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /.container-fluid -->

    <!-- Modal -->
    <div class="modal fade" id="addNewData" role="dialog" aria-labelledby="addNewDataLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addNewDataLabel">Tambah Data Kursi</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="<?= base_url('admin/kursi') ?>" method="post">
                    <div class="modal-body">

                        <div class="form-group">
                            <label for="">Nama Kursi</label>
                            <input type="text" class="form-control" id="kursi" name="kursi" placeholder="Nama Kursi">
                        </div>
                        <div class="form-group">
                            <label for="tipe">Tipe</label>
                            <select class="form-control" id="tipe" name="tipe">
                                <option>- Pilih Tipe -</option>
                                <option value="Kursi A">Kursi A</option>
                                <option value="Kursi B">Kursi B</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="pendidikan">Jenjang Pendidikan</label>
                            <select class="form-control" id="pendidikan" name="pendidikan">
                                <option value="">- Pilih Pendidikan -</option>
                                <?php foreach ($pendidikan as $a) : ?>
                                    <option value="<?= $a['id'] ?>"><?= $a['nama'] ?></option>
                                <?php endforeach ?>
                            </select>
                            <?= form_error('pendidikan', '<small class="text-danger pl-3">', '</small>'); ?>
                        </div>

                        <div id="major-kelas"></div>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                        <button type="submit" class="btn btn-custome">Tambah</button>
                    </div>

                </form>
            </div>
        </div>
    </div>

</div>


<script type="text/javascript">
    $(document).ready(function() {
        $('.js-example-basic-single').select2({
            ajax: {
                url: "<?= base_url('get/getsiswa') ?>",
                dataType: "json",
                type: "post",
                delay: 250,
                data: function(params) {
                    return {
                        search: params.term,
                    }
                },
                processResults: function(data) {
                    return {
                        results: data
                    };
                },
                cache: true
            },
            placeholder: 'Ketik Nama siswa',
            minimumInputLength: 3,
        });
    });
</script>

<!-- /.container-fluid -->
<script type="text/javascript">
    $(document).ready(function() {
        $('#pendidikan').change(function() {
            $.ajax({
                url: '<?= site_url('get/get_majors_kelas_peng'); ?>',
                data: {
                    pend: this.value
                },
                method: 'post',
                success: function(data) {
                    console.log(data);
                    $('#major-kelas').html(data);
                    
                    $('#jurusan').change(function() {
                        $.ajax({
                            type: 'POST',
                            url: '<?= site_url('get/get_kelas_majors'); ?>',
                            data: {
                                majors: this.value
                            },
                            cache: false,
                            success: function(response) {
                                if (response.trim() === '') {
                                    $('#div-kelas').hide();
                                } else {
                                    $('#kelas').html(response);
                                    $('#div-kelas').show();
                                }
                            }
                        });
                    });

                }
            });
          
        });
    });
</script>
