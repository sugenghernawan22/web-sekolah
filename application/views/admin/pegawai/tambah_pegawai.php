<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->

    <div class="row">

        <div class="col-md-12 text-center">
            <h1 class="h3 mb-4 text-gray-800"><i class="fa fa-user-plus fa-fw"></i> Tambah Pegawai Baru</h1>
            <hr />
        </div>
        <div class="col-md-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-custome"><i class="pt-2 fa fa-list-alt fa-fw"></i> Form Pendaftaran

                        <div class="float-right">
                            <a href="<?= base_url('admin/pegawai') ?>" class="btn btn-block btn-custome btn-sm"><i class="fa fa-angle-double-left"></i> Data Pegawai</a>
                        </div>
                    </h6>
                </div>
                <div class="card-body">
                    <?= form_error('menu', '<div class="alert alert-danger" role="alert">', '</div>') ?>
                    <?= $this->session->flashdata('message') ?>
                    <form action="<?= base_url('admin/pegawai/tambah_pegawai') ?>" method="post">

                        <div class="row">
                            <div class="col-md-6">

                                <div class="form-group">
                                    <label for="id_fp">Id Fingerprint</label>
                                    <input class="form-control" type="text" id="id_fp" name="id_fp" placeholder="ID Fingerprint" value="<?= set_value('id_fp') ?>" required>
                                    <?= form_error('id_fp', '<small class="text-danger pl-3">', '</small>'); ?>
                                </div>

                                <div class="form-group">
                                    <label>NIK</label>
                                    <input type="number" class="form-control" id="nik" name="nik" placeholder="Nomor Induk Kependudukan" value="<?= set_value('nik') ?>" required>
                                    <?= form_error('nik', '<small class="text-danger pl-3">', ' </small>') ?>
                                </div>

                                <div class="form-group">
                                    <label>NIP</label>
                                    <input type="number" class="form-control" id="nip" name="nip" placeholder="Nomor Identitas Pegawai" value="<?= set_value('nip') ?>" required>
                                    <?= form_error('nip', '<small class="text-danger pl-3">', ' </small>') ?>
                                </div>

                                <div class="form-group">
                                    <label>NUPTK</label>
                                    <input type="number" class="form-control" id="nuptk" name="nuptk" placeholder="Nomor Identitas Pegawai" value="<?= set_value('nuptk') ?>" required>
                                    <?= form_error('nuptk', '<small class="text-danger pl-3">', ' </small>') ?>
                                </div>

                                <div class="form-group">
                                    <label>Nama Lengkap</label>
                                    <input type="text" class="form-control" id="nama" name="nama" placeholder="Nama Lengkap" value="<?= set_value('nama') ?>" required>
                                    <?= form_error('nama', '<small class="text-danger pl-3">', ' </small>') ?>
                                </div>
                                <div class="form-group">
                                    <label>Email</label>
                                    <input type="text" class="form-control" id="email" name="email" placeholder="Email" value="<?= set_value('email') ?>" required>
                                    <?= form_error('email', '<small class="text-danger pl-3">', ' </small>') ?>
                                </div>
                                <div class="form-group">
                                    <label>Password</label>
                                    <input type="text" class="form-control" id="password" name="password" placeholder="Password" value="<?= set_value('password') ?>" required>
                                    <?= form_error('password', '<small class="text-danger pl-3">', ' </small>') ?>
                                </div>

                                <div class="form-group">
                                    <label for="jk" class="col-form-label">Jenis Kelamin :</label>
                                    <select class="form-control" id="jk" name="jk" required>
                                        <option value="">- Jenis Kelamin -</option>
                                        <option value="L">Laki-Laki</option>
                                        <option value="P">Perempuan</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="tempat">Tempat</label>
                                    <select style="width:100%!important;" class="form-control js-example-basic-single" name="tempat">
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label>Tanggal Lahir</label>
                                    <input type="date" class="form-control" id="ttl" name="ttl" value="<?= set_value('ttl') ?>" required>
                                </div>

                                <div class="form-group">
                                    <label>Alamat</label>
                                    <textarea type="text" class="form-control" id="alamat" name="alamat" placeholder="Alamat"><?= set_value('alamat') ?></textarea>
                                    <?= form_error('alamat', '<small class="text-danger pl-3">', ' </small>') ?>
                                </div>

                                <div class="form-group">
                                    <label>Nomor WA</label>
                                    <input type="number" class="form-control" id="no_telp" name="no_telp" placeholder="Nomor WA" value="<?= set_value('no_telp') ?>" required>
                                    <?= form_error('no_telp', '<small class="text-danger pl-3">', ' </small>') ?>
                                </div>

                                <div class="form-group">
                                    <label>Gol Darah</label>
                                    <input type="text" class="form-control" id="gol_darah" name="gol_darah" placeholder="Gol Darah" value="<?= set_value('gol_darah') ?>" required>
                                    <?= form_error('gol_darah', '<small class="text-danger pl-3">', ' </small>') ?>
                                </div>

                                <div class="form-group">
                                    <label>Nama Ibu</label>
                                    <input type="text" class="form-control" id="nama_ibu" name="nama_ibu" placeholder="Nama Ibu" value="<?= set_value('nama_ibu') ?>" required>
                                    <?= form_error('nama_ibu', '<small class="text-danger pl-3">', ' </small>') ?>
                                </div>

                                <div class="form-group">
                                    <label>Sertifikasi</label>
                                    <input type="text" class="form-control" id="sertifikasi" name="sertifikasi" placeholder="Sertifikasi" value="<?= set_value('sertifikasi') ?>" required>
                                    <?= form_error('sertifikasi', '<small class="text-danger pl-3">', ' </small>') ?>
                                </div>

                            </div>

                            <div class="col-md-6">
                                
                            <div class="form-group">
                                <label>TMT</label>
                                <input type="text" class="form-control" id="tmt" name="tmt" placeholder="Terhitung Mulai Tanggal" value="<?= set_value('tmt') ?>" required>
                                <?= form_error('tmt', '<small class="text-danger pl-3">', ' </small>') ?>
                            </div>
                                
                            <div class="form-group">
                                <label>Pendidikan</label>
                                <input type="text" class="form-control" id="pend" name="pend" placeholder="Pendidikan" value="<?= set_value('pend') ?>" required>
                                <?= form_error('pend', '<small class="text-danger pl-3">', ' </small>') ?>
                            </div>
                                
                            <div class="form-group">
                                <label>Satuan Pendidikan</label>
                                <input type="text" class="form-control" id="satuan_pend" name="satuan_pend" placeholder="Satuan Pendidikan" value="<?= set_value('satuan_pend') ?>" required>
                                <?= form_error('satuan_pend', '<small class="text-danger pl-3">', ' </small>') ?>
                            </div>
                                
                            <div class="form-group">
                                <label>Bidang Study</label>
                                <input type="text" class="form-control" id="study" name="study" placeholder="Bidang Study" value="<?= set_value('study') ?>" required>
                                <?= form_error('study', '<small class="text-danger pl-3">', ' </small>') ?>
                            </div>
                                
                            <div class="form-group">
                                <label>Tahun Lulus</label>
                                <input type="number" class="form-control" id="thn_lulus" name="thn_lulus" placeholder="Tahun Lulus" value="<?= set_value('thn_lulus') ?>" required>
                                <?= form_error('thn_lulus', '<small class="text-danger pl-3">', ' </small>') ?>
                            </div>

                            <hr class="divider">
                            <hr class="divider">

                            <div class="form-group">
                                    <label for="level" class="col-form-label">Level</label>
                                    <select class="form-control" id="level" name="level" required>
                                        <option value="">- Pilih Level -</option>
                                        <?php if ($user['role_id'] == '1') : ?>
                                        <option value="1">Admin</option>
                                        <?php endif ?>
                                        <option value="2">Kesiswaan</option>
                                        <?php if ($user['role_id'] == '1') : ?>
                                        <option value="3">Bendahara</option>
                                        <?php endif ?>
                                        <option value="4">Guru</option>
                                        <option value="5">Pegawai Umum</option>
                                        <option value="6">Marketing</option>
                                    </select>
                                </div>
                                
                                <div class="form-group">
                                    <label for="divisi">Divisi / Jabatan</label> <a href="<?= base_url('admin/data_divisi') ?>" class="badge badge-custome">Tambah</a>
                                    <select class="form-control" id="divisi" name="divisi" required>
                                        <option value="">- Pilih Divisi / Jabatan -</option>
                                        <?php foreach ($divisi as $a) : ?>
                                            <option value="<?= $a['id'] ?>"><?= $a['nama'] ?></option>
                                        <?php endforeach ?>
                                    </select>
                                    <?= form_error('divisi', '<small class="text-danger pl-3">', '</small>'); ?>
                                </div>


                                <div class="form-group">
                                    <div class="card shadow mb-4">
                                        <div class="card-header py-3">
                                            <h6 class="m-0 font-weight-bold text-custome"><i class="fa fa-money-bill fa-fw"></i> Keuangan</h6>
                                        </div>
                                        <div class="card-body">

                                            <div class="form-group">
                                                <label for="">Intensif</label>
                                                <input type="number" class="form-control" id="intensif" name="intensif" value="<?= set_value('intensif') ?>" placeholder="Intensif">
                                            </div>
                                            <div class="form-group">
                                                <label for="">Total Jam</label>
                                                <input type="number" class="form-control" id="jam_mengajar" name="jam_mengajar" value="<?= set_value('jam_mengajar', '8') ?>" placeholder="Jumlah Jam mengajar">
                                            </div>.

                                            <div class="form-group">
                                                <label for="">Nominal Jam Mengajar</label>
                                                <input type="number" class="form-control" id="nominal_jam" name="nominal_jam" value="<?= set_value('nominal_jam') ?>" placeholder="Nominal Jam mengajar">
                                            </div>

                                            <div class="form-group">
                                                <label>BPJS</label>
                                                <input type="number" class="form-control" id="bpjs" name="bpjs" placeholder="Nominal BPJS" value="<?= set_value('bpjs') ?>">
                                                <?= form_error('bpjs', '<small class="text-danger pl-3">', ' </small>') ?>
                                            </div>

                                            <div class="form-group">
                                                <label>Koperasi</label>
                                                <input type="number" class="form-control" id="koperasi" name="koperasi" placeholder="Nominal Koperasi" value="<?= set_value('koperasi') ?>">
                                                <?= form_error('koperasi', '<small class="text-danger pl-3">', ' </small>') ?>
                                            </div>

                                            <div class="form-group">
                                                <label>Simpanan</label>
                                                <input type="number" class="form-control" id="simpanan" name="simpanan" placeholder="Nominal Simpanan" value="<?= set_value('simpanan') ?>">
                                                <?= form_error('simpanan', '<small class="text-danger pl-3">', ' </small>') ?>
                                            </div>

                                            <div class="form-group">
                                                <label>Tabungan</label>
                                                <input type="number" class="form-control" id="tabungan" name="tabungan" placeholder="Nominal Tabungan" value="<?= set_value('tabungan') ?>">
                                                <?= form_error('tabungan', '<small class="text-danger pl-3">', ' </small>') ?>
                                            </div>

                                        </div>
                                    </div>
                                </div>

                            </div>

                        </div>
                        <div class="pt-3 form-group row">
                            <div class="col-md-12">
                                <button type="submit" class="btn-block btn btn-custome" onclick="return confirm('Lanjutkan Simpan Data Pegawai?');">Simpan Data Pegawai</button>
                            </div>
                        </div>

                    </form>
                </div>
            </div>
        </div>

    </div>
</div>
<!-- /.container-fluid -->

<script type="text/javascript">
$(document).ready(function() {
    $('.js-example-basic-single').select2({
        ajax: {
            url: "<?= base_url('get/getKota') ?>",
            dataType: "json",
            type: "post",
            delay: 250,
            data: function(params) {
                return {
                    search: params.term,
                }
            },
            processResults: function(data) {
                console.log(data);
                return {
                    results: data
                };
            },
            cache: true
        },
        placeholder: 'Ketik Nama Kota',
        minimumInputLength: 3,
    });
});
</script>