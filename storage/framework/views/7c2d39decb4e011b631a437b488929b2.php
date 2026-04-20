<!DOCTYPE html>
<html>
<head>
    <title>Bayar</title>
</head>
<body>

<h2>Test Pembayaran</h2>

<button onclick="bayar()">Bayar Sekarang</button>

<script src="https://app.sandbox.midtrans.com/snap/snap.js"
data-client-key="<?php echo e(env('MIDTRANS_CLIENT_KEY')); ?>"></script>

<script>
function bayar() {
    fetch('/api/payment/<?php echo e($id); ?>')
    .then(res => res.json())
    .then(data => {
        window.snap.pay(data.snap_token);
    });
}
</script>

</body>
</html><?php /**PATH D:\Kuliah\Foto\KELOMPOK-5-main\resources\views/bayar.blade.php ENDPATH**/ ?>