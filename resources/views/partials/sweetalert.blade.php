@if(session('success'))

<script>

document.addEventListener('DOMContentLoaded', function () {

    Swal.fire({

        icon: 'success',

        title: 'Berhasil',

        text: @json(session('success')),

        timer: 2000,

        showConfirmButton: false

    });

});

</script>

@endif



@if(session('error'))

<script>

document.addEventListener('DOMContentLoaded', function () {

    Swal.fire({

        icon: 'error',

        title: 'Terjadi Kesalahan',

        text: @json(session('error'))

    });

});

</script>

@endif



@if(session('warning'))

<script>

document.addEventListener('DOMContentLoaded', function () {

    Swal.fire({

        icon: 'warning',

        title: 'Peringatan',

        text: @json(session('warning'))

    });

});

</script>

@endif



@if(session('info'))

<script>

document.addEventListener('DOMContentLoaded', function () {

    Swal.fire({

        icon: 'info',

        title: 'Informasi',

        text: @json(session('info'))

    });

});

</script>

@endif



@if($errors->any())

<script>

document.addEventListener('DOMContentLoaded', function () {

    Swal.fire({

        icon: 'error',

        title: 'Validasi Gagal',

        html: `{!! implode('<br>', $errors->all()) !!}`

    });

});

</script>

@endif