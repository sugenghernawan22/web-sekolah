
<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->

    <div class="row">

        <div class="col-md-12 text-center">
            <h1 class="h3 mb-4 text-gray-800"><?= $title ?></h1>
            <hr />
        </div>
        <div class="col-md-12">
			<?= $this->session->flashdata('message') ?>
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-custome"><i class="pt-2 fa fa-search fa-fw"></i> Transaksi Pembayaran Siswa Perkelas</h6>
				</div>
                	<div class="card-body">

						<?= form_open(current_url(), array('class' => 'form-horizontal', 'method' => 'get')) ?>
							<div class="form-row">

								<div class="form-group col-lg-2">
									<label>Pilih Jenis Pembayaran</label>
									<select class="form-control" id="jenis" name="jenis">
										<option value="">- Pilih Jenis -</option>
										<?php foreach ($jenis as $row) : ?>
											<option <?= (isset($f['jenis']) and $f['jenis'] == $row['payment_id']) ? 'selected' : '' ?> value="<?= $row['payment_id'] ?>"><?= $row['pos_name'] . ' - T.P ' . $row['period_start'] . '/' . $row['period_end'] ?></option>
										<?php endforeach; ?>
									</select>
								</div>

								<div class="form-group col-lg-2">
									<label>Pilih Bulan</label>
									<select class="form-control" id="month" name="month">
										<option value="">- Pilih Bulan -</option>
										<?php foreach ($data_bulan as $row) : ?>
											<option <?= (isset($f['month']) and $f['month'] == $row['id']) ? 'selected' : '' ?> value="<?= $row['id'] ?>"><?= $row['month_name'] ?></option>
										<?php endforeach; ?>
									</select>
								</div>
								
								<div class="form-group col-lg-2">
									<label>Pilih Pendidikan</label>
									<select class="form-control" id="pendidikan" name="pend">
										<option value="">- Pilih Pendidikan -</option>
										<?php foreach ($pend as $row) : ?>
											<option <?= (isset($f['pend']) and $f['pend'] == $row['id']) ? 'selected' : '' ?> value="<?= $row['id'] ?>"><?= $row['nama'] ?></option>
										<?php endforeach; ?>
									</select>
								</div>

								<div id="jurus" class="form-group col-lg-2">
									<label>Pilih Kejuruan</label>
									<select class="form-control" id="majors" name="mjr">
										<option value="">-- Pilih Kejuruan --</option>
										<?php foreach ($majors as $row) : ?>
											<option <?= (isset($f['mjr']) and $f['mjr'] == $row['id']) ? 'selected' : '' ?> value="<?= $row['id'] ?>"><?= $row['nama'] ?></option>
										<?php endforeach; ?>
									</select>
								</div>

								<div id="kelasan" class="form-group col-lg-2">
									<label>Pilih Kelas</label>
									<select class="form-control" id="kelas" name="kls">
										<option value="">-- Pilih Kelas --</option>
										<?php foreach ($class as $row) : ?>
											<option <?= (isset($f['kls']) and $f['kls'] == $row['id']) ? 'selected' : '' ?> value="<?= $row['id'] ?>"><?= $row['nama'] ?></option>
										<?php endforeach; ?>
									</select>
								</div>
								<div class="form-group col-lg-2">
									<label>Tampil Data</label><br>
									<button type="submit" class="btn btn-custome"><i class="fa fa-search"></i> Tampilkan Data</button>
								</div>

							</div>
						</form>

					</div>

					<br>
			</div>
				<?= $this->session->flashdata('messageKet') ?>
				<?php if ($f) : ?>
					<div class="card shadow mb-4">
						<div class="card-header py-3">
							<h6 class="m-0 font-weight-bold text-custome"> Daftar Transaki Siswa - Bulan : <?= $bulan->month_name ?></h6>
						</div>
						<div class="card-body table-responsive row">
							<table class="table table-hover" id="mytable">
								<tr>
									<th>No</th>
									<?php if(empty($f['jenis'])) : ?>
									<th>Jenis Pembayaran</th>
									<?php endif ?>
									<th>NISN</th>
									<th>Nama</th>
									<th>Pendidikan</th>
									<th>Kelas</th>
									<th>Aksi</th>
								</tr>
								<tbody>
									<?php $i = 1; foreach ($student as $row) : ?>
										<tr>
											<td><?= $i; ?></td>
											<?php if(empty($f['jenis'])) : ?>
											<td><?= $row['pos_name'] . ' - T.P ' . $row['period_start'] . '/' . $row['period_end'] ?></td>
											<?php endif ?>
											<td><?= $row['nis']; ?></td>
											<td><?= $row['nama']; ?></td>
											<td><?= $row['pend_name']; ?></td>
											<td><?= $row['class_name']; ?> <?= ($row['majors_name'])? ' - '.$row['majors_name']:'' ?></td>
											<td>
												<?php if($row['bulan_status'] == 'UNPAID') : ?>
													<a target="_blank" href="<?= $row['url_inv'] ?>" class="btn btn-xs btn-warning">
												<?php elseif($row['bulan_status'] == 'PAID') : ?>
													<a href="<?= ($row['kode_inv'] == 'MANUAL') ? site_url('admin/payout/not_pay_bulan/' . $row['payment_payment_id'] . '/' . $row['student_student_id'] . '/' . $row['bulan_id']) : '#' ?>" onclick="return confirm('<?= 'Anda Akan Menghapus Pembayaran bulan ' . $row['month_name'] . '?' ?>')" class="btn btn-xs btn-success" <?= ($row['kode_inv'] !== 'MANUAL') ? 'style="pointer-events: none"' : '' ?> >
												<?php else : ?>
													<a href="<?= site_url('admin/payout/pay_bulan/' . $row['payment_payment_id'] . '/' . $row['student_student_id'] . '/' . $row['bulan_id']) ?>"  onclick="return confirm('<?= 'Anda Akan Melakukan Pembayaran bulan ' . $row['month_name'] . '?' ?>')" class="btn btn-xs btn-danger">
												<?php endif ?>
														<b><?= ($row['bulan_status'] == 'PAID') ? '(' . pretty_date($row['bulan_date_pay'], 'd/m/y', false) . ')' : number_format($row['bulan_bill'], 0, ',', '.') ?></b>
													</a>
												<?php if($row['bulan_status'] == 'PAID' && $row['kode_inv'] !== 'MANUAL') : ?>
													<badge class="badge badge-info" style="pointer-events: none"><i class="fa fa-wallet"></i> Payment</badge>
												<?php endif ?>
										
												<a style="color:white;" data-toggle="modal" data-target="#addDesc<?= $row['bulan_id'] ?>" class="btn btn-xs btn-custome"><i class="fa fa-edit margin-r-5"></i> <b>Tambah Keterangan</b></a>
											</td>
										</tr>
									<?php $i++; endforeach; ?>
								</tbody>
							</table>
						</div>
					</div>

					<?php foreach ($student as $row) : ?>
					<div class="modal fade" id="addDesc<?= $row['bulan_id'] ?>" role="dialog">
						<div class="modal-dialog modal-md">
							<div class="modal-content">
								<div class="modal-header">
									<h4 class="modal-title">Tambah Keterangan</h4>
								</div>
								<?= form_open('admin/payout/update_pay_bulan_desc/', array('method' => 'post')); ?>
								<div class="modal-body">
									<input type="hidden" name="bulan_id" value="<?= $row['bulan_id'] ?>">
									<input type="hidden" name="jenis" value="<?= $f['jenis'] ?>">
									<input type="hidden" name="month" value="<?= $f['month'] ?>">
									<input type="hidden" name="pend" value="<?= $f['pend'] ?>">
									<input type="hidden" name="mjr" value="<?= $f['mjr'] ?>">
									<input type="hidden" name="kls" value="<?= $f['kls'] ?>">
									<div class="row">
										<div class="col-md-12">
											<label>Keterangan *</label>
											<input type="text" required="" name="bulan_pay_desc" value="<?= $row['bulan_pay_desc'] ?>" class="form-control" placeholder="Keterangan">
										</div>
									</div>
								</div>
								<div class="modal-footer">
									<button type="submit" class="btn btn-custome"><i class="fa fa-save margin-r-5"></i> Simpan</button>
									<button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="fa fa-times"></i> Tutup</button>
								</div>
							</div>
							<?= form_close(); ?>
						</div>
					</div>
					<?php endforeach; ?>

				<?php endif ?>
		</div>
	</div>
</div>

<script type="text/javascript">
$(document).ready(function() {
	<?php if(!isset($f['pend']) || empty($f['pend']) || $f['pend'] = '') : ?>
	$("#kelasan").hide();
	<?php endif ?>
	<?php if(!isset($f['pend']) || empty($pendkkn['majors'])) : ?>
	$("#jurus").hide();
	<?php endif ?>
	
	$('#pendidikan').change(function() {
		$.ajax({
			type: 'POST',
			url: '<?= site_url('get/get_kelas_all'); ?>',
			data: {
				pendidikan: this.value
			},
			cache: false,
			success: function(response) {
				$('#kelas').html(response);
				$("#kelasan").show();
			}
		});
		$.ajax({
			type: 'POST',
			url: '<?= site_url('get/get_id_majors'); ?>',
			data: {
				pendidikan: this.value
			},
			cache: false,
			success: function(response) {
				if(response == 1){
					$("#jurus").show();
				}else if(response == 0){
					$("#jurus").hide();
				}
			}
		});
	});
	$('#majors').change(function() {
		$.ajax({
			type: 'POST',
			url: '<?= site_url('get/get_kelas_majors_peng'); ?>',
			data: {
				majors: this.value
			},
			cache: false,
			success: function(response) {
				if (response.trim() === '') {
					$('#kelasan').hide();
				} else {
					$('#kelas').html(response);
					$('#kelasan').show();
				}
			}
		});
	});
});
</script>