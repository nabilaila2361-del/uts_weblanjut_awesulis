<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>UTS Pem Web</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    @vite('resources/js/app.js')
</head>
<body class="min-vh-100 d-flex flex-column">
    <nav class="navbar navbar-expand-lg navbar-light bg-light py-1" id="home">
        <div class="container d-flex flex-wrap align-items-center">
            <a class="navbar-brand fs-6 me-4" href="#home">UTS Pem Web</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavigation" aria-controls="mainNavigation" aria-expanded="false" aria-label="Buka menu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNavigation">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link py-1" href="#home">Home</a></li>
                    <li class="nav-item"><a class="nav-link py-1" href="#team">Features</a></li>
                    <li class="nav-item"><a class="nav-link py-1" href="#features">Aweria & Sulis</a></li>
                    <li class="nav-item"><a class="nav-link py-1 disabled" href="#team">24010410003 & 24010410004</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="flex-grow-1">
        <div class="container">
            @if (session('status'))
                <div class="alert alert-success alert-dismissible fade show mt-3 mb-0" role="status">
                    {{ session('status') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger mt-3 mb-0" role="alert">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <section class="row g-3 mt-0" id="team" aria-label="Daftar anggota kelompok">
                <div class="col-12 col-sm-6 col-lg-4 d-flex">
                    <button class="btn bg-white text-dark border rounded-3 shadow-sm w-100 h-100 d-flex align-items-center justify-content-center" type="button" data-member-trigger data-member-mode="create" data-member-action="{{ route('members.store') }}" aria-label="Tambah anggota">
                        <span class="ratio ratio-1x1 w-25" aria-hidden="true">
                            <span class="rounded-circle bg-success text-white d-flex align-items-center justify-content-center fs-1 fw-light">+</span>
                        </span>
                    </button>
                </div>

                @foreach ($members as $member)
                    <div class="col-12 col-sm-6 col-lg-4 d-flex">
                        <article class="card w-100 h-100 border-0 rounded-3 shadow-sm overflow-hidden">
                            <div class="ratio ratio-1x1 bg-white">
                                @if ($member->photo_url)
                                    <img src="{{ $member->photo_url }}" alt="Foto {{ $member->name }}" class="w-100 h-100 object-fit-cover">
                                @else
                                    <span class="position-absolute top-50 start-50 translate-middle w-25 h-25 rounded-circle bg-success text-white d-flex align-items-center justify-content-center fw-bold fs-4" aria-label="Inisial {{ $member->name }}">{{ $member->initials }}</span>
                                @endif
                            </div>
                            <div class="card-body d-flex flex-column">
                                <h2 class="h6 fw-bold mb-1">{{ $member->name }}</h2>
                                <p class="small text-secondary mb-3">
                                    @if ($member->nim)
                                        NIM {{ $member->nim }}@if ($member->description) — @endif
                                    @endif
                                    {{ $member->description }}
                                </p>
                                <div class="border-top pt-2 mt-auto d-flex gap-2">
                                    <button
                                        class="btn btn-sm btn-outline-primary"
                                        type="button"
                                        data-member-trigger
                                        data-member-mode="edit"
                                        data-member-action="{{ route('members.update', $member) }}"
                                        data-member-id="{{ $member->id }}"
                                        data-member-name="{{ $member->name }}"
                                        data-member-nim="{{ $member->nim }}"
                                        data-member-description="{{ $member->description }}"
                                    >Edit</button>
                                    <form action="{{ route('members.destroy', $member) }}" method="POST" data-confirm-delete data-member-name="{{ $member->name }}">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button>
                                    </form>
                                </div>
                            </div>
                        </article>
                    </div>
                @endforeach
            </section>
        </div>
    </main>

    <footer class="container mt-auto pt-4 text-center text-secondary small">
        <nav class="d-flex flex-wrap justify-content-center gap-3 mb-3" a
        ria-label="Navigasi footer">
            <a class="link-secondary text-decoration-none" href="#home">Home</a>
            <a class="link-secondary text-decoration-none" href="#team">Features</a>
            <a class="link-secondary text-decoration-none" href="#team">Pricing</a>
            <a class="link-secondary text-decoration-none" href="#team">FAQs</a>
            <a class="link-secondary text-decoration-none" href="#home">About</a>
        </nav>
        <p class="border-top py-3 mb-0">© {{ now()->year }} Dibuat sejujurnya oleh {{ $master->name }} dan tim. Tanpa mencontek dari tim lain.</p>
    </footer>

    <div
        class="modal fade"
        id="memberModal"
        tabindex="-1"
        aria-labelledby="memberModalLabel"
        aria-hidden="true"
        data-validation-errors="{{ $errors->hasAny(['name', 'nim', 'description', 'photo']) ? 'true' : 'false' }}"
        data-editing-member-id="{{ old('editing_member_id') }}"
    >
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form id="memberForm" action="{{ route('members.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="_method" id="memberMethod" value="POST">
                    <input type="hidden" name="editing_member_id" id="editingMemberId" value="{{ old('editing_member_id') }}">
                    <div class="modal-header">
                        <h2 class="modal-title fs-5" id="memberModalLabel">Tambah anggota kelompok</h2>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label" for="memberName">Nama anggota</label>
                            <input class="form-control @error('name') is-invalid @enderror" id="memberName" name="name" value="{{ old('name') }}" required maxlength="100">
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="memberNim">NIM</label>
                            <input class="form-control @error('nim') is-invalid @enderror" id="memberNim" name="nim" value="{{ old('nim') }}" maxlength="30">
                            @error('nim')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="memberDescription">Deskripsi singkat</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" id="memberDescription" name="description" rows="3" maxlength="500">{{ old('description') }}</textarea>
                            @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div>
                            <label class="form-label" for="memberPhoto">Foto</label>
                            <input class="form-control @error('photo') is-invalid @enderror" id="memberPhoto" name="photo" type="file" accept="image/jpeg,image/png,image/webp">
                            <div class="form-text">JPG, PNG, atau WEBP; maksimal 2 MB. Foto lama akan diganti saat foto baru dipilih.</div>
                            @error('photo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary" id="memberSubmit">Tambah</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
