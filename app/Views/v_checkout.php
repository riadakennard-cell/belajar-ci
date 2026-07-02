<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<div class="row">
    <div class="col-lg-6">
        <?= form_open('buy', 'class="row g-3"') ?>

<?= form_hidden('username', session()->get('username')) ?>
<?= form_input([
            'type'  => 'hidden',
            'name'  => 'total_harga',
            'id'    => 'total_harga',
            'value' => ''
        ]) ?>

<div class="col-12">
    <?= form_label('Nama', 'nama', ['class' => 'form-label']) ?>
    <?= form_input([
        'name'     => 'nama',
        'id'       => 'nama',
        'class'    => 'form-control',
        'value'    => session()->get('username'),
        'readonly' => true]) ?>
</div>
<div class="col-12">
    <?= form_label('Alamat', 'alamat', ['class' => 'form-label']) ?>
    <?= form_input([
        'name'  => 'alamat',
        'id'    => 'alamat',
        'class' => 'form-control']) ?>
</div> 
<div class="col-12"> 
    <?= form_label('Kelurahan', 'kelurahan', ['class' => 'form-label']) ?>
    <?= form_dropdown('kelurahan', [], '', ['id' => 'kelurahan', 'class' => 'form-control']) ?>
</div>
<div class="col-12"> 
    <?= form_label('Layanan', 'layanan', ['class' => 'form-label']) ?> 
    <?= form_dropdown('layanan', [], '', ['id' => 'layanan', 'class' => 'form-control']) ?>
</div>
<div class="col-12">
    <?= form_label('Ongkir', 'ongkir', ['class' => 'form-label']) ?>
    <?= form_input([
        'name'     => 'ongkir',
        'id'       => 'ongkir',
        'class'    => 'form-control',
        'readonly' => true]) ?>
</div>
<div class="col-12">
    <?= form_label('Kode Voucher', 'voucher_code', ['class' => 'form-label']) ?>
    <?= form_input([
        'name' => 'voucher_code',
        'id' => 'voucher_code',
        'class' => 'form-control',
        'placeholder' => 'Contoh: FLASH10'
    ]) ?>
</div>
<div class="col-12">
    <?= form_submit(
        'submit',
        'Buat Pesanan',
        ['class' => 'btn btn-primary']) ?>
</div>

<?= form_close() ?> 
    </div>
    <div class="col-lg-6">
        <table class="table">
  <thead>
      <tr>
          <th scope="col">Nama</th>
          <th scope="col">Harga</th>
          <th scope="col">Jumlah</th>
          <th scope="col">Sub Total</th>
      </tr>
  </thead>
  <tbody>
      <?php 
      if (!empty($items)) :
          foreach ($items as $index => $item) :
      ?>
              <tr>
                  <td><?= $item['name'] ?></td>
                  <td><?= number_to_currency($item['price'], 'IDR') ?></td>
                  <td><?= $item['qty'] ?></td>
                  <td><?= number_to_currency($item['price'] * $item['qty'], 'IDR') ?></td>
              </tr>
      <?php
          endforeach;
      endif;
      ?>
      <tr>
    <td colspan="2"></td>
    <td><strong>Subtotal</strong></td>
    <td id="subtotal">
        <?= number_to_currency($total, 'IDR') ?>
    </td>
</tr>

<tr>
    <td colspan="2"></td>
    <td class="text-danger">
        Diskon Voucher
    </td>
    <td class="text-danger" id="diskon">
        - IDR 0
    </td>
</tr>

<tr>
    <td colspan="2"></td>
    <td>
        PPN (11%)
    </td>
    <td id="ppn">
        IDR 0
    </td>
</tr>

<tr>
    <td colspan="2"></td>
    <td>
        Biaya Admin
    </td>
    <td id="admin">
        IDR 0
    </td>
</tr>

<tr>
    <td colspan="2"></td>
    <td class="text-success">
        <strong>
            Subtotal
            <br>
            <small>(+PPN+Admin−Voucher)</small>
        </strong>
    </td>
    <td id="subtotal_semua" class="fw-bold text-success">
        IDR 0
    </td>
</tr>
<tr>
    <td colspan="2"></td>
    <td>
        <strong>
            Grand Total
            <br>
            <small>(incl. Ongkir)</small>
        </strong>
    </td>
    <td class="fw-bold fs-5" id="total">
        <?= number_to_currency($total, 'IDR') ?>
    </td>
</tr>
  </tbody>
</table>
    </div>
</div>
<?= $this->endSection() ?>
<?= $this->section('script') ?>
<script>
$(document).ready(function() {
    let ongkir = 0;
let subtotal = <?= $total ?>;

let diskon = 0;
let ppn = 0;
let admin = 0;

hitungTotal();

function hitungTotal() {

    // ==========================
    // KODE VOUCHER
    // ==========================
    let voucher = ($("#voucher_code").val() || "").toUpperCase();

    // ==========================
    // HITUNG DISKON
    // (dari subtotal barang)
    // ==========================
    if (voucher == "FLASH10") {

        diskon = subtotal * 0.10;

    } else if (voucher == "FLASH15") {

        diskon = subtotal * 0.15;

    } else if (voucher == "MEMBER20") {

        diskon = subtotal * 0.20;

    } else {

        diskon = 0;

    }

    // ==========================
    // HITUNG PPN
    // 11% dari subtotal barang
    // ==========================
    ppn = subtotal * 0.11;

    // ==========================
    // HITUNG BIAYA ADMIN
    // dari subtotal barang
    // ==========================
    if (subtotal <= 20000000) {

        admin = subtotal * 0.006;

    } else if (subtotal <= 40000000) {

        admin = subtotal * 0.008;

    } else {

        admin = subtotal * 0.01;

    }

    // ==========================
    // SUBTOTAL AKHIR
    // ==========================
    let subtotalSemua = subtotal - diskon + ppn + admin;

    // ==========================
    // GRAND TOTAL
    // ==========================
    let total = subtotalSemua + ongkir;

    // ==========================
    // INPUT HIDDEN
    // ==========================
    $("#ongkir").val(ongkir);

    $("#total_harga").val(total);

    // ==========================
    // TAMPILKAN KE HALAMAN
    // ==========================
    $("#subtotal").text(
        "IDR " + subtotal.toLocaleString("id-ID")
    );

    $("#diskon").text(
        "- IDR " + diskon.toLocaleString("id-ID")
    );

    $("#ppn").text(
        "IDR " + ppn.toLocaleString("id-ID")
    );

    $("#admin").text(
        "IDR " + admin.toLocaleString("id-ID")
    );

    $("#subtotal_semua").text(
        "IDR " + subtotalSemua.toLocaleString("id-ID")
    );

    $("#ongkir_text").text(
        "IDR " + ongkir.toLocaleString("id-ID")
    );

    $("#total").text(
        "IDR " + total.toLocaleString("id-ID")
    );

}	$('#kelurahan').select2({
	    placeholder: 'Cari daerah tujuan',
	    minimumInputLength: 3,
        ajax: {
    url: '<?= site_url('ajax/destinations') ?>',
    dataType: 'json',
    delay: 300,
    data: function(params) {
        return {
            q: params.term
        };
    },
    processResults: function(data) {
        return data;
    },
    cache: true
}
	});
    $("#kelurahan").on('change', function () {
    let id_kelurahan = $(this).val();

    $("#layanan").empty();
    ongkir = 0;
    hitungTotal(); 

$.ajax({
    url: "<?= site_url('ajax/costs') ?>", 
    dataType: "json",
    data: {
        destination: id_kelurahan
    },
    success: function (data) {

    data.forEach(function(item){
        $("#layanan").append(
            $("<option>",{
                value: item.cost,
                text: item.description + " (" + item.service + ") : estimasi " + item.etd
            })
        );
    });

}
}); 
});
$("#layanan").on('change', function() {
    ongkir = parseInt($(this).val());
    hitungTotal();
});     
$("#voucher_code").on("keyup", function () {    
    hitungTotal();

});
});
</script>
<?= $this->endSection() ?>