<!DOCTYPE html>
<html>

<head>
	<title></title>
	<link rel="stylesheet" type="text/css" href="<?= media_url('css/bootstrap.min.css') ?>">
</head>

<body>
	<section class="content">
		<div class="row">
			<div class="col-md-12 table-responsive">
				<table class="table table-bordered table-striped" id="mytable">
					<thead>
						<tr>
							<th>No</th>
							<th>Tanggal</th>
							<th>Jumlah Bayar</th>
							<th>Keterangan</th>
							<th>Aksi</th>
						</tr>
					</thead>
					<tbody>
						<?php
						if (!empty($bill)) {
							$i = 1;
							foreach ($bill as $row) :
						?>
								<tr>
									<td><?= $i; ?></td>
									<td><?= pretty_date($row['bebas_pay_input_date'], 'd F Y', false); ?></td>
									<td align="right"><?= 'Rp. ' . number_format($row['bebas_pay_bill'], 0, ',', '.') ?></td>
									<td><?= $row['bebas_pay_desc']; ?></td>
									<td>
										
										<?php if($row['bebas_pay_status'] == 'UNPAID') : ?>
											<a target="_blank" href="<?= $row['url_inv'] ?>" class="btn btn-xs btn-warning"> <b>Pending</b></a>
										<?php elseif ($row['bebas_pay_status'] == 'PAID') : ?>
											<?php if($row['kode_inv'] == 'MANUAL') : ?>
												<a class="badge badge-danger" onclick="return confirm('Anda Akan Menghapus Pembayaran <?= $row['bebas_pay_desc'] ?>?')" title="Hapus" href="<?= site_url('admin/payout/delete_pay_free/' . $row['period_id'] . '/' . $row['student_student_id'] . '/' . $row['bebas_bebas_id'] . '/' . $row['bebas_pay_id'] . '/' . $row['nis']) ?>""><span class="fa fa-trash"></span> Hapus</a>
											<?php else : ?>
												<button type="button" href="#" class="btn btn-xs btn-success" style="pointer-events: none"><b>Success</b></button> <badge class="badge badge-info" style="pointer-events: none"><i class="fa fa-wallet"></i> Payment</badge>
											<?php endif ?>
										<?php endif ?>
										
									</td>
								</tr>

							<?php $i++; endforeach; ?>
							<tr class="success">
								<td colspan="2"><b>Total Sudah Bayar</b></td>
								<td align="right"><b><?= 'Rp. ' . number_format($total_pay, 0, ',', '.') ?></b></td>
								<td colspan="3"><b>Tunggakan : <?= 'Rp. ' . number_format($total - $total_pay, 0, ',', '.') ?></b></td>
							</tr>
						<?php }  ?>

					</tbody>
				</table>
			</div>
		</div>
	</section>
</body>

</html>