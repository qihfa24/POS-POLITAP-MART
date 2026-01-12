<x-backend>
    @php $v = optional($barang->updated_at)->timestamp ?? time(); @endphp

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-8 offset-md-2">
                    <div class="card card-info">
                        <div class="card-header">
                            <h3 class="card-title">Edit Data Barang</h3>
                        </div>

                        {{-- Alert flash --}}
                        @if (session('success'))
                            <div class="alert alert-success m-3">{{ session('success') }}</div>
                        @endif
                        @if (session('error'))
                            <div class="alert alert-danger m-3">{{ session('error') }}</div>
                        @endif

                        {{-- Error validasi --}}
                        @if ($errors->any())
                            <div class="alert alert-danger m-3">
                                <strong>Periksa kembali input berikut:</strong>
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        {{-- FORM --}}
                        <form action="{{ route('barang.update', $barang->kode_barang) }}" method="POST" enctype="multipart/form-data" class="js-confirm-save">
                            @csrf
                            @method('PUT')

                            <div class="card-body">
                                <div class="form-group">
                                    <label for="kode_barang">Kode Barang</label>
                                    <input type="text"
                                           id="kode_barang"
                                           class="form-control"
                                           value="{{ $barang->kode_barang }}"
                                           readonly>
                                    <small class="text-muted">Kode barang tidak bisa diubah.</small>
                                </div>

                                <div class="form-group">
                                    <label for="nama_barang">Nama Barang</label>
                                    <input type="text"
                                           name="nama_barang" id="nama_barang"
                                           class="form-control @error('nama_barang') is-invalid @enderror"
                                           value="{{ old('nama_barang', $barang->nama_barang) }}" required>
                                    @error('nama_barang') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="form-group">
                                    <label for="satuan">Satuan</label>
                                    <input type="text"
                                           name="satuan" id="satuan"
                                           class="form-control @error('satuan') is-invalid @enderror"
                                           value="{{ old('satuan', $barang->satuan) }}" required>
                                    @error('satuan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="form-group">
                                    <label for="harga_jual">Harga Jual</label>
                                    <input type="number"
                                           name="harga_jual" id="harga_jual"
                                           class="form-control @error('harga_jual') is-invalid @enderror"
                                           value="{{ old('harga_jual', $barang->harga_jual) }}" required>
                                    @error('harga_jual') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="form-group">
                                    <label for="tanggal">Tanggal</label>
                                    <input type="date"
                                           name="tanggal" id="tanggal"
                                           class="form-control @error('tanggal') is-invalid @enderror"
                                           value="{{ old('tanggal', \Illuminate\Support\Carbon::parse($barang->tanggal)->format('Y-m-d')) }}" required>
                                    @error('tanggal') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="form-group">
                                    <label for="stok">Stok</label>
                                    <input type="number"
                                           name="stok" id="stok"
                                           class="form-control @error('stok') is-invalid @enderror"
                                           value="{{ old('stok', $barang->stok) }}" required>
                                    @error('stok') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                {{-- ====== FOTO BARANG ====== --}}
                                <div class="form-group">
                                    <label>Foto Saat Ini</label>
                                    <div class="mb-2">
                                        @if ($barang->foto)
                                            <a href="{{ route('barang.foto', $barang->kode_barang) }}?v={{ $v }}" target="_blank">
                                                <img src="{{ route('barang.foto', $barang->kode_barang) }}?v={{ $v }}"
                                                     alt="Foto {{ $barang->nama_barang }}"
                                                     style="width:110px;height:110px;object-fit:cover;border-radius:10px;box-shadow:0 0 6px rgba(0,0,0,.2);">
                                            </a>
                                        @else
                                            <span class="badge bg-secondary">Tidak ada foto</span>
                                        @endif
                                    </div>

                                    <label for="foto">Ganti Foto (opsional)</label>
                                    {{-- Tombol kamera --}}
                                    <div class="mb-2">
                                        <button type="button"
                                                class="btn btn-outline-primary btn-sm"
                                                data-toggle="modal" data-target="#cameraModal">
                                            <i class="fas fa-camera"></i> Ambil dari Kamera
                                        </button>
                                        <small class="text-muted ms-2 d-block">Kosongkan jika tidak ingin mengganti foto.</small>
                                    </div>

                                    {{-- Hidden input untuk hasil kamera (base64) --}}
                                    <input type="hidden" name="foto_webcam" id="foto_webcam">

                                    {{-- Input file biasa --}}
                                    <input type="file"
                                           name="foto" id="foto"
                                           class="form-control @error('foto') is-invalid @enderror"
                                           accept="image/*" capture="environment">
                                    <small class="form-text text-muted">
                                        Format: JPG, JPEG, PNG, WEBP. Maks 2MB.
                                    </small>
                                    @error('foto') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                                </div>
                                {{-- ====== /FOTO BARANG ====== --}}
                            </div>

                            <div class="card-footer">
                                <button type="submit" class="btn btn-success float-right">Simpan Perubahan</button>
                                <a href="{{ route('barang.index') }}" class="btn btn-secondary float-left">Kembali</a>
                            </div>
                        </form>
                        {{-- /FORM --}}

                        {{-- ====== MODAL KAMERA ====== --}}
                        <div class="modal fade" id="cameraModal" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title"><i class="fas fa-camera"></i> Kamera</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close" id="btnCloseCamX">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>

                                    <div class="modal-body text-center">
                                        <video id="camVideo" autoplay playsinline style="max-width:100%; border-radius:8px;"></video>
                                        <canvas id="camCanvas" class="d-none"></canvas>
                                    </div>

                                    <div class="modal-footer d-flex justify-content-between">
                                        <div>
                                            <button type="button" class="btn btn-secondary" id="btnSwitchCam">
                                                <i class="fas fa-sync-alt"></i> Ganti Kamera
                                            </button>
                                        </div>
                                        <div>
                                            <button type="button" class="btn btn-outline-secondary" data-dismiss="modal" id="btnCloseCam">Tutup</button>
                                            <button type="button" class="btn btn-success" id="btnShot">
                                                <i class="fas fa-check"></i> Pakai Foto
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{-- ====== /MODAL KAMERA ====== --}}

                        {{-- ====== SCRIPT KAMERA ====== --}}
                        @push('scripts')
                        @once
                        <script>
                        (function(){
                          let stream = null;
                          let useBack = true;

                          async function startCam() {
                            try {
                              stream = await navigator.mediaDevices.getUserMedia({
                                video: { facingMode: useBack ? { exact: "environment" } : "user" },
                                audio: false
                              });
                            } catch (e) {
                              stream = await navigator.mediaDevices.getUserMedia({ video: true, audio: false });
                            }
                            const video = document.getElementById('camVideo');
                            video.srcObject = stream;
                          }

                          function stopCam() {
                            if (!stream) return;
                            stream.getTracks().forEach(t => t.stop());
                            stream = null;
                          }

                          $('#cameraModal').on('shown.bs.modal', startCam);
                          $('#cameraModal').on('hidden.bs.modal', stopCam);
                          document.getElementById('btnCloseCam')?.addEventListener('click', () => $('#cameraModal').modal('hide'));
                          document.getElementById('btnCloseCamX')?.addEventListener('click', () => $('#cameraModal').modal('hide'));

                          document.getElementById('btnSwitchCam').addEventListener('click', async () => {
                            useBack = !useBack;
                            stopCam();
                            await startCam();
                          });

                          document.getElementById('btnShot').addEventListener('click', () => {
                            const video = document.getElementById('camVideo');
                            const canvas = document.getElementById('camCanvas');
                            const w = video.videoWidth, h = video.videoHeight;
                            canvas.width = w; canvas.height = h;
                            const ctx = canvas.getContext('2d');
                            ctx.drawImage(video, 0, 0, w, h);

                            const dataUrl = canvas.toDataURL('image/jpeg', 0.9);
                            document.getElementById('foto_webcam').value = dataUrl;

                            const fileInput = document.getElementById('foto');
                            if (fileInput) fileInput.value = '';

                            $('#cameraModal').modal('hide');
                          });
                        })();
                        </script>
                        @endonce
                        @endpush
                        {{-- ====== /SCRIPT KAMERA ====== --}}
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-backend>
