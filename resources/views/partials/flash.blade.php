@if (session('status'))
    <div class="container-ev pt-3" role="status">
        <div class="alert alert-success d-flex align-items-start gap-2 mb-0" role="alert">
            <i class="bi bi-check-circle-fill mt-1" aria-hidden="true"></i>
            <div>{{ session('status') }}</div>
        </div>
    </div>
@endif

@if (session('warning'))
    <div class="container-ev pt-3" role="status">
        <div class="alert alert-warning d-flex align-items-start gap-2 mb-0" role="alert">
            <i class="bi bi-exclamation-triangle-fill mt-1" aria-hidden="true"></i>
            <div>{{ session('warning') }}</div>
        </div>
    </div>
@endif

@if (session('error'))
    <div class="container-ev pt-3" role="status">
        <div class="alert alert-danger d-flex align-items-start gap-2 mb-0" role="alert">
            <i class="bi bi-x-octagon-fill mt-1" aria-hidden="true"></i>
            <div>{{ session('error') }}</div>
        </div>
    </div>
@endif

@if ($errors->any() && ! request()->routeIs('admin.*'))
    <div class="container-ev pt-3" role="alert">
        <div class="alert alert-danger mb-0">
            <div class="d-flex align-items-start gap-2">
                <i class="bi bi-exclamation-octagon-fill mt-1" aria-hidden="true"></i>
                <div>
                    <strong>Ada isian yang perlu diperbaiki.</strong>
                    <ul class="mb-0 mt-1 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endif
