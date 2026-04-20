<!DOCTYPE html>
<html>
<head>
    <title>Bayar</title>
</head>
<body>

<h2>Test Pembayaran</h2>

<button onclick="bayar()">Bayar Sekarang</button>

<!-- MIDTRANS SNAP -->
<script src="https://app.sandbox.midtrans.com/snap/snap.js"
data-client-key="{{ env('MIDTRANS_CLIENT_KEY') }}"></script>

<script>
function bayar() {
    fetch('/api/payment/{{ $id }}')
    .then(async (res) => {
        const data = await res.json();

        console.log('Response API:', data);

        if (!res.ok) {
            throw new Error(data.message || 'API error');
        }

        if (!data.snap_token) {
            throw new Error('Snap token tidak ditemukan');
        }

        window.snap.pay(data.snap_token, {
            onSuccess: function(result){
                console.log('success', result);
            },
            onPending: function(result){
                console.log('pending', result);
            },
            onError: function(result){
                console.log('error', result);
            },
            onClose: function(){
                console.log('popup ditutup');
            }
        });
    })
    .catch(err => {
        console.error('Gagal bayar:', err.message);
        alert('Payment gagal: ' + err.message);
    });
}
</script>

</body>
</html>