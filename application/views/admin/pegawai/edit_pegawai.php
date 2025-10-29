<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->

    <div class="row">

    <!-- Modal -->
    <div class="modal fade" id="ubahPass" role="dialog" aria-labelledby="addNewDataLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addNewDataLabel">Ubah Password</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="<?= base_url('admin/pegawai/password_pegawai') ?>" method="post">
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="">Password Baru</label>
                            <input type="hidden" name="id" value="<?= $pegawai['id'] ?>">
                            <input type="text" class="form-control" id="password" name="password" placeholder="Password baru">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                        <button type="submit" class="btn btn-custome"><i class="fa fa-redo"></i> Ubah Password</button>
                    </div>

                </form>
            </div>
        </div>
    </div>
    
        <div class="col-md-12 text-center">
            <h1 class="h3 mb-4 text-gray-800"><i class="fa fa-user-plus fa-fw"></i> Edit Data Pegawai</h1>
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
                    <form action="<?= base_url('admin/pegawai/update_pegawai?id=') ?><?= $pegawai['id'] ?>" method="post">

                        <div class="row">
                            <div class="col-md-6">

                                <div class="form-group">
                                    <label for="id_fp">Id Fingerprint</label>
                                    <input class="form-control" type="text" id="id_fp" name="id_fp" placeholder="ID Fingerprint" value="<?= $pegawai['id_fingerprint'] ?>" require>
                                    <?= form_error('id_fp', '<small class="text-danger pl-3">', '</small>'); ?>
                                </div>

                                <div class="form-group">
                                    <label for="reff">Kode Referral</label>
                                    <input class="form-control" type="text" id="reff" name="reff" placeholder="Kode Referral" value="<?= $pegawai['kode_reff'] ?>" require>
                                    <?= form_error('reff', '<small class="text-danger pl-3">', '</small>'); ?>
                                </div>

                                <div class="form-group">
                                    <label>NIK</label>
                                    <input type="number" class="form-control" id="nik" name="nik" placeholder="Nomor Induk Kependudukan" value="<?= $pegawai['nik'] ?>">
                                    <?= form_error('nik', '<small class="text-danger pl-3">', ' </small>') ?>
                                </div>

                                <div class="form-group">
                                    <label>NIP</label>
                                    <input type="number" class="form-control" id="nip" name="nip" placeholder="Nomor Identitas Pegawai" value="<?= $pegawai['nip'] ?>">
                                    <?= form_error('nip', '<small class="text-danger pl-3">', ' </small>') ?>
                                </div>

                                <div class="form-group">
                                    <label>NUPTK</label>
                                    <input type="number" class="form-control" id="nuptk" name="nuptk" placeholder="Nomor Identitas Pegawai" value="<?= $pegawai['nuptk'] ?>">
                                    <?= form_error('nuptk', '<small class="text-danger pl-3">', ' </small>') ?>
                                </div>

                                <div class="form-group">
                                    <label>Nama Lengkap</label>
                                    <input type="text" class="form-control" id="nama" name="nama" placeholder="Nama Lengkap" value="<?= $pegawai['nama'] ?>">
                                    <?= form_error('nama', '<small class="text-danger pl-3">', ' </small>') ?>
                                </div>

                                <div class="form-group">
                                    <label>Email</label>
                                    <input type="text" class="form-control" id="email" name="email" placeholder="Email" value="<?= $pegawai['email'] ?>">
                                    <?= form_error('email', '<small class="text-danger pl-3">', ' </small>') ?>
                                </div>

                                <div class="form-group">
                                    <label>Password</label> :
                                    <a href="#" class="badge badge-custome" data-toggle="modal" data-target="#ubahPass">Ubah Password</a>
                                </div>

                                <div class="form-group">
                                    <label for="jk" class="col-form-label">Jenis Kelamin :</label>
                                    <select class="form-control" id="jk" name="jk">
                                        <option value="">- Jenis Kelamin -</option>
                                        <option <?= ($pegawai['jk'] == "L") ? 'selected' : '' ?> value="L">Laki-Laki</option>
                                        <option <?= ($pegawai['jk'] == "P") ? 'selected' : '' ?> value="P">Perempuan</option>
                                    </select>
                                </div>
                                
                                <div class="form-group">
                                    <label>Tempat</label>
                                    <input type="text" class="form-control" id="tempat" name="tempat" placeholder="Tempat" value="<?= $pegawai['tempat'] ?>">
                                    <?= form_error('tempat', '<small class="text-danger pl-3">', ' </small>') ?>
                                </div>

                                <div class="form-group">
                                    <label>Tanggal Lahir</label>
                                    <input type="date" class="form-control" id="ttl" name="ttl" value="<?= $pegawai['ttl'] ?>">
                                </div>

                                <div class="form-group">
                                    <label>Alamat</label>
                                    <textarea type="text" class="form-control" id="alamat" name="alamat" placeholder="Alamat"><?= $pegawai['alamat'] ?></textarea>
                                    <?= form_error('alamat', '<small class="text-danger pl-3">', ' </small>') ?>
                                </div>

                                <div class="form-group">
                                    <label>Nomor WA</label>
                                    <input type="number" class="form-control" id="no_telp" name="no_telp" placeholder="Nomor WA" value="<?= $pegawai['telp'] ?>">
                                    <?= form_error('no_telp', '<small class="text-danger pl-3">', ' </small>') ?>
                                </div>

                                <div class="form-group">
                                    <label>Gol Darah</label>
                                    <input type="text" class="form-control" id="gol_darah" name="gol_darah" placeholder="Gol Darah" value="<?= $pegawai['gol_darah'] ?>" required>
                                    <?= form_error('gol_darah', '<small class="text-danger pl-3">', ' </small>') ?>
                                </div>

                                <div class="form-group">
                                    <label>Nama Ibu</label>
                                    <input type="text" class="form-control" id="nama_ibu" name="nama_ibu" placeholder="Nama Ibu" value="<?= $pegawai['nama_ibu'] ?>" required>
                                    <?= form_error('nama_ibu', '<small class="text-danger pl-3">', ' </small>') ?>
                                </div>

                                <div class="form-group">
                                    <label>Sertifikasi</label>
                                    <input type="text" class="form-control" id="sertifikasi" name="sertifikasi" placeholder="Sertifikasi" value="<?= $pegawai['sertifikasi'] ?>" required>
                                    <?= form_error('sertifikasi', '<small class="text-danger pl-3">', ' </small>') ?>
                                </div>

                            </div>

                            <div class="col-md-6">
 
                            <div class="form-group">
                                <label>TMT</label>
                                <input type="text" class="form-control" id="tmt" name="tmt" placeholder="Terhitung Mulai Tanggal" value="<?= $pegawai['tmt'] ?>" required>
                                <?= form_error('tmt', '<small class="text-danger pl-3">', ' </small>') ?>
                            </div>
                                
                            <div class="form-group">
                                <label>Pendidikan</label>
                                <input type="text" class="form-control" id="pend" name="pend" placeholder="Pendidikan" value="<?= $pegawai['pend'] ?>" required>
                                <?= form_error('pend', '<small class="text-danger pl-3">', ' </small>') ?>
                            </div>
                                
                            <div class="form-group">
                                <label>Satuan Pendidikan</label>
                                <input type="text" class="form-control" id="satuan_pend" name="satuan_pend" placeholder="Satuan Pendidikan" value="<?= $pegawai['satuan_pend'] ?>" required>
                                <?= form_error('satuan_pend', '<small class="text-danger pl-3">', ' </small>') ?>
                            </div>
                                
                            <div class="form-group">
                                <label>Bidang Study</label>
                                <input type="text" class="form-control" id="study" name="study" placeholder="Bidang Study" value="<?= $pegawai['study'] ?>" required>
                                <?= form_error('study', '<small class="text-danger pl-3">', ' </small>') ?>
                            </div>
                                
                            <div class="form-group">
                                <label>Tahun Lulus</label>
                                <input type="number" class="form-control" id="thn_lulus" name="thn_lulus" placeholder="Tahun Lulus" value="<?= $pegawai['thn_lulus'] ?>" required>
                                <?= form_error('thn_lulus', '<small class="text-danger pl-3">', ' </small>') ?>
                            </div>

                            <hr class="divider">
                            <hr class="divider">

                            <div class="form-group">
                                    <label for="level" class="col-form-label">Level</label>
                                    <select class="form-control" id="level" name="level" required>
                                        <option value="">- Pilih Level -</option>
                                        <?php if ($user['role_id'] == '1') : ?>
                                            <option <?= ($pegawai['role_id'] == '1') ? 'selected' : '' ?> value="1">Admin</option>
                                        <?php endif ?>
                                        <option <?= ($pegawai['role_id'] == '2') ? 'selected' : '' ?> value="2">Kesiswaan</option>
                                        <?php if ($user['role_id'] == '1') : ?>
                                            <option <?= ($pegawai['role_id'] == '3') ? 'selected' : '' ?> value="3">Bendahara</option>
                                        <?php endif ?>
                                        <option <?= ($pegawai['role_id'] == '4') ? 'selected' : '' ?> value="4">Guru</option>
                                        <option <?= ($pegawai['role_id'] == '5') ? 'selected' : '' ?> value="5">Pegawai Umum</option>
                                        <option <?= ($pegawai['role_id'] == '6') ? 'selected' : '' ?> value="6">Marketing</option>
                                    </select>
                                    <?= form_error('level', '<small class="text-danger pl-3">', ' </small>') ?>
                                </div>

                                <div class="form-group">
                                    <label for="divisi">Divisi</label>  <a href="<?= base_url('admin/data_divisi') ?>" class="badge badge-custome">Tambah</a>
                                    <select class="form-control" id="divisi" name="divisi" required>
                                        <option value="">- Pilih Divisi -</option>
                                        <?php foreach ($divisi as $a) : ?>
                                            <option <?= ($pegawai['id_divisi'] == $a['id']) ? 'selected' : '' ?> value="<?= $a['id'] ?>"><?= $a['nama'] ?></option>
                                        <?php endforeach ?>
                                    </select>
                                    <?= form_error('divisi', '<small class="text-danger pl-3">', '</small>'); ?>
                                </div>

                                <div class="form-group">
                                    <label for="status" class="col-form-label">Status :</label>
                                    <select class="form-control" id="status" name="status">
                                        <?php if ($pegawai['status'] == '1') : ?>
                                            <option value="1" selected>Aktif (Terpilih)</option>
                                            <option value="0">Tidak Aktif</option>
                                        <?php elseif ($pegawai['status'] == '0') : ?>
                                            <option value="0" selected>Tidak Aktif (Terpilih)</option>
                                            <option value="1">Aktif</option>
                                        <?php endif; ?>
                                    </select>
                                </div>


                                <div class="form-group">
                                    <div class="card shadow mb-4">
                                        <div class="card-header py-3">
                                            <h6 class="m-0 font-weight-bold text-custome"><i class="fa fa-money-bill fa-fw"></i> Keuangan</h6>
                                        </div>
                                        <div class="card-body">

                                            <div class="form-group">
                                                <label for="">Intensif</label>
                                                <input type="number" class="form-control" id="intensif" name="intensif" value="<?= $pegawai['intensif'] ?>" placeholder="Intensif">
                                            </div>
                                            <div class="form-group">
                                                <label for="">Total Jam</label>
                                                <input type="number" class="form-control" id="jam_mengajar" name="jam_mengajar" value="<?= $pegawai['jam_mengajar'] ?>" placeholder="Jumlah Jam mengajar">
                                            </div>

                                            <div class="form-group">
                                                <label for="">Nominal Jam Mengajar</label>
                                                <input type="number" class="form-control" id="nominal_jam" name="nominal_jam" value="<?= $pegawai['nominal_jam'] ?>" placeholder="Nominal Jam mengajar">
                                            </div>

                                            <div class="form-group">
                                                <label>BPJS</label>
                                                <input type="number" class="form-control" id="bpjs" name="bpjs" placeholder="Nominal BPJS" value="<?= $pegawai['bpjs'] ?>">
                                                <?= form_error('bpjs', '<small class="text-danger pl-3">', ' </small>') ?>
                                            </div>

                                            <div class="form-group">
                                                <label>Koperasi</label>
                                                <input type="number" class="form-control" id="koperasi" name="koperasi" placeholder="Nominal Koperasi" value="<?= $pegawai['koperasi'] ?>">
                                                <?= form_error('koperasi', '<small class="text-danger pl-3">', ' </small>') ?>
                                            </div>

                                            <div class="form-group">
                                                <label>Simpanan</label>
                                                <input type="number" class="form-control" id="simpanan" name="simpanan" placeholder="Nominal Simpanan" value="<?= $pegawai['simpanan'] ?>">
                                                <?= form_error('simpanan', '<small class="text-danger pl-3">', ' </small>') ?>
                                            </div>

                                            <div class="form-group">
                                                <label>Tabungan</label>
                                                <input type="number" class="form-control" id="tabungan" name="tabungan" placeholder="Nominal Tabungan" value="<?= $pegawai['tabungan'] ?>">
                                                <?= form_error('tabungan', '<small class="text-danger pl-3">', ' </small>') ?>
                                            </div>
                                            
                                        </div>
                                    </div>
                                </div>

                            </div>

                        </div>
                        <div class="pt-3 form-group row">
                            <div class="col-md-12">
                                <button type="submit" class="btn-block btn btn-custome">Simpan Pendaftaran</button>
                            </div>
                        </div>

                    </form>
                </div>
            </div>
        </div>

    </div>


</div>
<!-- /.container-fluid -->