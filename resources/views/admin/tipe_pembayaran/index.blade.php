<x-layouts.admin title="Manajemen Tipe Pembayaran">

    @if (session('success'))
        <div class="toast toast-bottom toast-center">
            <div class="alert alert-success">
                <span>{{ session('success') }}</span>
            </div>
        </div>

        <script>
            setTimeout(() => {
                document.querySelector('.toast')?.remove()
            }, 3000)
        </script>
    @endif

    <div class="container mx-auto p-10">
        <div class="flex">
            <h1 class="text-3xl font-semibold mb-4">Manajemen Tipe Pembayaran</h1>
            <button class="btn btn-primary ml-auto" onclick="add_modal.showModal()">Tambah Tipe Pembayaran</button>
        </div>
        <div class="overflow-x-auto rounded-box bg-white p-5 shadow-xs">
            <table class="table">
                <!-- head -->
                <thead>
                    <tr>
                        <th>No</th>
                        <th class="w-1/4">Nama Tipe</th>
                        <th class="w-2/4">Deskripsi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($tipePembayaran as $index => $tipe)
                        <tr>
                            <th>{{ $index + 1 }}</th>
                            <td>{{ $tipe->nama }}</td>
                            <td>{{ $tipe->deskripsi ?? '-' }}</td>
                            <td>
                                <button class="btn btn-sm btn-primary mr-2" onclick="openEditModal(this)"
                                    data-id="{{ $tipe->id }}" data-nama="{{ $tipe->nama }}"
                                    data-deskripsi="{{ $tipe->deskripsi }}">Edit</button>
                                <button class="btn btn-sm bg-red-500 text-white" onclick="openDeleteModal(this)"
                                    data-id="{{ $tipe->id }}">Hapus</button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">Tidak ada tipe pembayaran tersedia.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Add Modal -->
    <dialog id="add_modal" class="modal">
        <form method="POST" action="{{ route('admin.tipe-pembayaran.store') }}" class="modal-box">
            @csrf
            <h3 class="text-lg font-bold mb-4">Tambah Tipe Pembayaran</h3>
            <div class="form-control w-full mb-4">
                <label class="label mb-2">
                    <span class="label-text">Nama Tipe</span>
                </label>
                <input type="text" placeholder="Masukkan nama tipe pembayaran" class="input input-bordered w-full" name="nama"
                    required />
            </div>
            <div class="form-control w-full mb-4">
                <label class="label mb-2">
                    <span class="label-text">Deskripsi</span>
                </label>
                <textarea class="textarea textarea-bordered w-full" placeholder="Deskripsi (opsional)"
                    name="deskripsi"></textarea>
            </div>
            <div class="modal-action">
                <button class="btn btn-primary" type="submit">Simpan</button>
                <button class="btn" onclick="add_modal.close()" type="button">Batal</button>
            </div>
        </form>
    </dialog>

    <!-- Edit Modal -->
    <dialog id="edit_modal" class="modal">
        <form method="POST" class="modal-box">
            @csrf
            @method('PUT')

            <input type="hidden" name="id" id="edit_tipe_id">

            <h3 class="text-lg font-bold mb-4">Edit Tipe Pembayaran</h3>
            <div class="form-control w-full mb-4">
                <label class="label mb-2">
                    <span class="label-text">Nama Tipe</span>
                </label>
                <input type="text" placeholder="Masukkan nama tipe pembayaran" class="input input-bordered w-full"
                    id="edit_tipe_nama" name="nama" required />
            </div>
            <div class="form-control w-full mb-4">
                <label class="label mb-2">
                    <span class="label-text">Deskripsi</span>
                </label>
                <textarea class="textarea textarea-bordered w-full" placeholder="Deskripsi" id="edit_tipe_deskripsi"
                    name="deskripsi"></textarea>
            </div>
            <div class="modal-action">
                <button class="btn btn-primary" type="submit">Simpan</button>
                <button class="btn" onclick="edit_modal.close()" type="button">Batal</button>
            </div>
        </form>
    </dialog>

    <!-- Delete Modal -->
    <dialog id="delete_modal" class="modal">
        <form method="POST" class="modal-box">
            @csrf
            @method('DELETE')

            <input type="hidden" name="id" id="delete_tipe_id">

            <h3 class="text-lg font-bold mb-4">Hapus Tipe Pembayaran</h3>
            <p>Apakah Anda yakin ingin menghapus tipe pembayaran ini?</p>
            <div class="modal-action">
                <button class="btn btn-primary" type="submit">Hapus</button>
                <button class="btn" onclick="delete_modal.close()" type="button">Batal</button>
            </div>
        </form>
    </dialog>

    <script>
        function openEditModal(button) {
            const nama = button.dataset.nama;
            const deskripsi = button.dataset.deskripsi;
            const id = button.dataset.id;
            const form = document.querySelector('#edit_modal form');

            document.getElementById("edit_tipe_nama").value = nama;
            document.getElementById("edit_tipe_deskripsi").value = deskripsi || '';
            document.getElementById("edit_tipe_id").value = id;

            // Set action with ID parameter
            form.action = `/admin/tipe-pembayaran/${id}`

            edit_modal.showModal();
        }

        function openDeleteModal(button) {
            const id = button.dataset.id;
            const form = document.querySelector('#delete_modal form');
            document.getElementById("delete_tipe_id").value = id;

            // Set action with ID parameter
            form.action = `/admin/tipe-pembayaran/${id}`

            delete_modal.showModal();
        }
    </script>

</x-layouts.admin>
