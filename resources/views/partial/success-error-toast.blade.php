{{-- coloque isto no seu layout, logo após a tag <body> --}}
<div class="position-fixed top-0 end-0 p-3" style="z-index:1080">

    {{-- Success --}}
    @if (session('success'))
        <div id="successToast" class="toast align-items-center text-bg-success border-0 mb-2" role="alert"
            aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body">
                    {{ session('success') }}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"
                    aria-label="Fechar"></button>
            </div>
        </div>
    @endif

    {{-- Any validation error? --}}
    @if ($errors->any())
        <div id="errorToast" class="toast align-items-center text-bg-danger border-0" role="alert"
            aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body">
                    {{-- mostra só o primeiro erro, mas poderia listar todos --}}
                    {{ $errors->first() }}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"
                    aria-label="Fechar"></button>
            </div>
        </div>
    @endif

</div>

@stack('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        // Success toast
        const s = document.getElementById('successToast')
        if (s) new bootstrap.Toast(s, {
            delay: 3000
        }).show()

        // Error toast (validação)
        const e = document.getElementById('errorToast')
        if (e) new bootstrap.Toast(e, {
            delay: 5000
        }).show()
    })
</script>
