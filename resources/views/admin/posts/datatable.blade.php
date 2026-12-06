@extends('layouts.admin')

@section('title', 'DataTable Berita – UniBoard')
@section('page-title', 'DataTable Berita')

@push('styles')
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.2/css/dataTables.bootstrap5.min.css">
@endpush

@section('konten')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <p class="text-muted mb-0">Pencarian, pengurutan, dan pagination diproses oleh Laravel DataTables.</p>
        <a href="{{ route('admin.posts.index') }}" class="btn btn-outline-secondary">Kembali ke kelola berita</a>
    </div>
    <section class="card border-0 shadow-sm">
        <div class="card-body table-responsive">
            <table id="posts-table" class="table table-striped align-middle w-100">
                <thead><tr><th>Judul</th><th>Kategori</th><th>Penulis</th><th>Status</th><th>Tanggal terbit</th></tr></thead>
            </table>
        </div>
    </section>
@endsection

@push('scripts')
    <script src="https://cdn.datatables.net/2.3.2/js/dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/2.3.2/js/dataTables.bootstrap5.min.js"></script>
    <script>
        const editBaseUrl = @json($editBaseUrl);
        const dataTable = new DataTable('#posts-table', {
            processing: true,
            serverSide: true,
            ajax: @json($dataUrl),
            columns: [
                {
                    data: 'title',
                    name: 'title',
                    render: function (value, type, row) {
                        if (type !== 'display') {
                            return value;
                        }

                        const link = document.createElement('a');
                        link.href = `${editBaseUrl}/${encodeURIComponent(row.id)}/edit`;
                        link.textContent = value;

                        return link.outerHTML;
                    }
                },
                { data: 'category_name', name: 'category_name' },
                { data: 'author_name', name: 'author_name' },
                { data: 'status', name: 'is_published' },
                { data: 'published_at', name: 'published_at' }
            ],
            order: [[4, 'desc']],
            pageLength: 10,
            language: {
                url: 'https://cdn.datatables.net/plug-ins/2.3.2/i18n/id.json'
            }
        });
    </script>
@endpush
