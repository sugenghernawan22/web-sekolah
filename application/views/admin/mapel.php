<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <div class="row">
        <div class="col-lg-12">
            <div class="card shadow mb-4">
                <div class="card-body">
                    <h1 class="h3 mb-4 text-gray-800"><i class="fas fa-list"></i> <?= $title ?>
                    <?php if ($user['role_id'] == '1' || $user['role_id'] == '2') : ?>
                        <div class="float-right">
                            <a href="" class="btn btn-block btn-sm btn-custome" data-toggle="modal" data-target="#addNewData"><i class="fa fa-plus-circle"></i> Tambah Data</a>
                        </div>
                        <?php endif ?>
                    </h1>
                    <?= form_open(current_url(), array('class' => 'form-horizontal', 'method' => 'get')) ?>
                        <div class="form-row">
                            <div class="form-group col-lg-3 col-sm-12">
                                <label for="pendidikan">Jenjang Pendidikan</label>
                                <select class="form-control" id="pendidikanF" name="pd">
                                    <option value="">- Pilih Pendidikan -</option>
                                    <?php foreach ($pendidikan as $a) : ?>
                                        <option value="<?= $a['id'] ?>" <?= (isset($get['pd']) and $get['pd'] == $a['id']) ? 'selected' : '' ?>><?= $a['nama'] ?></option>
                                    <?php endforeach ?>
                                </select>
                            </div>

                            <div class="form-group col-lg-3 col-sm-12" id="mjr-ft">
                                <label>Kejuruan</label>
                                <select class="form-control" id="major-filter" name="mjr">
                                    
                                </select>
                            </div>

                            <div class="form-group col-lg-3 col-sm-12">
                                <label>Submit</label>
                                <button class="btn btn-block btn-custome" type="submit">Filter</button>
                            </div>
                        </div>
                    <?= form_close(); ?>

                    <?= form_error('menu', '<div class="alert alert-danger" role="alert">', '</div>') ?>
                    <?= $this->session->flashdata('message') ?>
                    <div style="width:100%; overflow-x:scroll">
                        <table class="table table-hover" id="mytable">
                            <thead>
                                <tr>
                                    <th scope="col">No</th>
                                    <th scope="col">Mata Pelajaran</th>
                                    <th scope="col">Guru</th>
                                    <th scope="col">Pendidikan</th>
                                    <th scope="col">Kelas</th>
                                    <th scope="col">Hari</th>
                                    <th scope="col">Jam</th>
                                    <?php if ($user['role_id'] == '1' || $user['role_id'] == '2') : ?>
                                    <th scope="col">Action</th>
                                    <?php endif ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $i = 1; foreach ($mapel as $d) : ?>
                                <?php 
                                if ($user['role_id'] == '4') {
                                $currentDate = date('Y-m-d');
                                $dr_tgl = isset($d['dr_tgl']) ? $d['dr_tgl'] : null;
                                $to_tgl = isset($d['to_tgl']) ? $d['to_tgl'] : null;
                                if ($user['role_id'] == '1' && $dr_tgl && $to_tgl && $currentDate >= $dr_tgl && $currentDate <= $to_tgl) : ?>

                                    <tr>
                                        <th width="50"><?= $i ?></th>
                                        <td><?= $d['kode_mapel'] .' - '. $d['nama_mapel'] ?> 
                                            <?php if($d['link']) : ?>
                                            <a href="<?= $d['link'] ?>" target="_blank" class="badge badge-primary"><i class="fa fa-eye"></i> View</a>
                                            <?php endif ?>
                                        </td>
                                        <td><?= $d['guru'] ?></td>
                                        <td><?= $d['pend_name'] ?></td>
                                        <td><?= $d['class_name'] ?> <?= ($d['majors_name']) ? ' - '.$d['majors_name'] : '' ?></td>
                                        <td><?= $d['hari'] ?></td>
                                        <td><?= $d['jam'] ?></td>
                                    </tr>

                                <?php endif;
                                } else { ?>

                                    <tr>
                                        <th width="50"><?= $i ?></th>
                                        <td><?= $d['kode_mapel'] .' - '. $d['nama_mapel'] ?> 
                                            <?php if($d['link']) : ?>
                                            <a href="<?= $d['link'] ?>" target="_blank" class="badge badge-primary"><i class="fa fa-eye"></i> View</a>
                                            <?php endif ?>
                                        </td>
                                        <td><?= $d['guru'] ?></td>
                                        <td><?= $d['pend_name'] ?></td>
                                        <td><?= $d['class_name'] ?> <?= ($d['majors_name']) ? ' - '.$d['majors_name'] : '' ?></td>
                                        <td><?= $d['hari'] ?></td>
                                        <td><?= $d['jam'] ?></td>
                                        <td width="200">
                                            <a href="#" class="badge badge-success" data-toggle="modal" data-target="#updateData<?= $d['id'] ?>">Edit</a>
                                            <a href="" class="badge badge-danger" data-toggle="modal" data-target="#deleteData<?= $d['id'] ?>">Hapus</a>
                                        </td>
                                    </tr>


                                    <?php if ($user['role_id'] == '1' || $user['role_id'] == '2') : ?>
                                    <!--update Data-->
                                    <div class="modal fade" id="updateData<?= $d['id'] ?>" role="dialog" aria-labelledby="addNewDataLabel" aria-hidden="true">
                                        <div class="modal-dialog" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="addNewDataLabel">Ubah <?= $title ?></h5>
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <form action="<?= base_url('admin/mapel/update_mapel') ?>" method="post">
                                                    <input type="hidden" value="<?= $d['id'] ?>" name="id">
                                                    <input type="hidden" value="<?= $d['id_kelas'] ?>" name="kelas">
                                                    <div class="modal-body">

                                                    <div class="form-group">
                                                        <label for="mapel">Mata Pelajaran</label> <a href="<?= base_url('admin/mapel/data_mapel') ?>" class="badge badge-primary">Tambah</a>
                                                        <select class="form-control" id="mapel" name="id_mapel">
                                                            <option value="">- Pilih Mapel -</option>
                                                            <?php foreach ($data_mapel as $a) : ?>
                                                                <option value="<?= $a['id'] ?>" <?= ($d['id_mapel'] == $a['id']) ? 'selected':'' ?>><?= $a['kode'] .' - '. $a['mapel'] ?></option>
                                                            <?php endforeach ?>
                                                        </select>
                                                    </div>

                                                    <div class="form-group">
                                                        <label for="Guru">Guru</label>
                                                        <select style="width:100%!important;" class="form-control js-example-basic-single" name="id_peng">
                                                            <option value="<?= $d['id_peng'] ?>" selected><?= $d['guru'] ?></option>
                                                        </select>
                                                    </div>

                                                    <div class="form-group">
                                                        <label>Jenjang Pendidikan</label>
                                                        <input type="text" class="form-control" value="<?= $d['pend_name'] ?>" disabled>
                                                    </div>

                                                    <?php if($d['majors_name']) : ?>
                                                    <div class="form-group">
                                                        <label>Kejuruan</label>
                                                        <input type="text" class="form-control" value="<?= $d['majors_name'] ?>" disabled>
                                                    </div>
                                                    <?php endif ?>

                                                    <div class="form-group">
                                                        <label>Kelas</label>
                                                        <input type="text" class="form-control" value="<?= $d['class_name'] ?>" disabled>
                                                    </div>

                                                    <div class="form-group row">
                                                        <div class="form-group col-md-6">
                                                            <label for="dr_tgl">Dari Tanggal</label>
                                                            <input class="form-control" type="date" id="dr_tgl" name="dr_tgl" value="<?= $d['dr_tgl'] ?>">
                                                        </div>

                                                        <div class="form-group col-md-6">
                                                            <label for="to_tgl">Sampai Tanggal</label>
                                                            <input class="form-control" type="date" id="to_tgl" name="to_tgl" value="<?= $d['to_tgl'] ?>">
                                                        </div>
                                                    </div>

                                                    <div class="form-group">
                                                        <label for="hari">Hari</label>
                                                        <select class="form-control" id="hari" name="hari">
                                                            <option value="">Pilih Hari</option>
                                                            <?= generate_day_options($d['hari']); ?>
                                                        </select>
                                                    </div>

                                                    <div class="form-group">
                                                        <label for="">Jam Pelajaran</label>
                                                        <input type="text" class="form-control" id="jam" name="jam" value="<?= $d['jam'] ?>" placeholder="Jam Pelajaran (ex. 08:00 - 08:45)">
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
                                                    <h5 class="modal-title" id="addNewDataLabel">Hapus <?= $title ?></h5>
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                    <p>Anda yakin ingin menghapus jadwal pelajaran?</p>
                                                </div>

                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                                                    <a href="<?= base_url('admin/mapel/hapus_mapel?id=') ?><?= $d['id'] ?>" class="btn btn-danger"><i class="fa fa-trash"></i> Hapus</a>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                    <?php endif ?>

                                <?php } $i++; endforeach ?>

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

<?php if ($user['role_id'] == '1' || $user['role_id'] == '2') : ?>
<!-- Modal -->
<div class="modal fade" id="addNewData" role="dialog" aria-labelledby="addNewDataLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addNewDataLabel">Tambah <?= $title ?></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="<?= base_url('admin/mapel') ?>" method="post">
                <div class="modal-body">
                   
                <div class="form-group">
                    <label for="mapel">Mata Pelajaran</label> <a href="<?= base_url('admin/mapel/data_mapel') ?>" class="badge badge-primary">Tambah</a>
                    <select class="form-control" id="mapel" name="id_mapel">
                        <option value="">- Pilih Mapel -</option>
                        <?php foreach ($data_mapel as $a) : ?>
                            <option value="<?= $a['id'] ?>"><?= $a['kode'] .' - '. $a['mapel'] ?></option>
                        <?php endforeach ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="Guru">Guru</label>
                    <select style="width:100%!important;" class="form-control js-example-basic-single" name="id_peng">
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

                <div class="form-group row">
                    <div class="form-group col-md-6">
                        <label for="dr_tgl">Dari Tanggal</label>
                        <input class="form-control" type="date" id="dr_tgl" name="dr_tgl">
                    </div>

                    <div class="form-group col-md-6">
                        <label for="to_tgl">Sampai Tanggal</label>
                        <input class="form-control" type="date" id="to_tgl" name="to_tgl">
                    </div>
                </div>

                <div class="form-group">
                    <label for="hari">Hari</label>
                    <select class="form-control" id="hari" name="hari">
                        <option value="">Pilih Hari</option>
                        <?= generate_day_options(); ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="">Jam Pelajaran</label>
                    <input type="text" class="form-control" id="jam" name="jam" placeholder="Jam Pelajaran (ex. 08:00 - 08:45)">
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


<!-- Script -->
<script type="text/javascript">
$(document).ready(function() {        
    $('.js-example-basic-single').select2({
        ajax: {
            url: "<?= base_url('get/getGuru') ?>",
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
        placeholder: 'Ketik Nama Guru',
        minimumInputLength: 3,
    });
});
</script>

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
                    
                    $('#major-kelas').html(data);
                    
                    $('#jurusan').change(function() {
                        $.ajax({
                            type: 'POST',
                            url: '<?= site_url('get/get_kelas_majors_peng'); ?>',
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
<?php endif ?>
<!-- Script -->
<script type="text/javascript">
$(document).ready(function() {
    $('#mjr-ft').hide();
    $('#pendidikanF').change(function() {
        $.ajax({
            type: 'POST',
            url: '<?= site_url('get/get_majors'); ?>',
            data: {
                pendidikan: this.value
            },
            cache: false,
            success: function(data) {
                if(data){
                    $('#major-filter').html(data);
                    $('#mjr-ft').show();
                }else{
                    $('#mjr-ft').hide();
                }
            },
        });
    });

});
</script>