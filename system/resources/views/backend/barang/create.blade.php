<x-backend>
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-8 offset-md-2">
                    <div class="card card-info">
                        <div class="card-header">
                            <h3 class="card-title">Tambah Data Barang</h3>
                        </div>

                        {{-- Flash message --}}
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
                        <form action="{{ route('barang.store') }}" method="POST" enctype="multipart/form-data" class="js-confirm-save">
                            @csrf
                            <div class="card-body">

                                <div class="form-group">
                                    <label for="kode_barang">Kode Barang</label>
                                    <input type="text"
                                           name="kode_barang" id="kode_barang"
                                           class="form-control @error('kode_barang') is-invalid @enderror"
                                           placeholder="Misal: BRG001"
                                           value="{{ old('kode_barang') }}" required>
                                    @error('kode_barang') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="form-group">
                                    <label for="nama_barang">Nama Barang</label>
                                    <input type="text"
                                           name="nama_barang" id="nama_barang"
                                           class="form-control @error('nama_barang') is-invalid @enderror"
                                           placeholder="Masukkan nama barang"
                                           value="{{ old('nama_barang') }}" required>
                                    @error('nama_barang') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="form-group">
                                    <label for="satuan">Satuan</label>
                                    <input type="text"
                                           name="satuan" id="satuan"
                                           class="form-control @error('satuan') is-invalid @enderror"
                                           placeholder="Contoh: pcs, box, botol"
                                           value="{{ old('satuan') }}" required>
                                    @error('satuan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="form-group">
                                    <label for="harga_jual">Harga Jual</label>
                                    <input type="number"
                                           name="harga_jual" id="harga_jual"
                                           class="form-control @error('harga_jual') is-invalid @enderror"
                                           placeholder="Masukkan harga jual"
                                           value="{{ old('harga_jual') }}" required>
                                    @error('harga_jual') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="form-group">
                                    <label for="tanggal">Tanggal</label>
                                    <input type="date"
                                           name="tanggal" id="tanggal"
                                           class="form-control @error('tanggal') is-invalid @enderror"
                                           value="{{ old('tanggal', now()->format('Y-m-d')) }}" required>
                                    @error('tanggal') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="form-group">
                                    <label for="stok">Stok</label>
                                    <input type="number"
                                           name="stok" id="stok"
                                           class="form-control @error('stok') is-invalid @enderror"
                                           placeholder="Masukkan jumlah stok"
                                           value="{{ old('stok') }}" required>
                                    @error('stok') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                {{-- ====== FOTO BARANG ====== --}}
                                <div class="form-group">
                                    <label for="foto">Foto Barang</label>

                                    {{-- Tombol ambil dari kamera (dukung BS4 & BS5) --}}
                                    <div class="mb-2">
                                        <button type="button"
                                                id="btnOpenCam"
                                                class="btn btn-outline-primary btn-sm"
                                                data-toggle="modal" data-target="#cameraModal"
                                                data-bs-toggle="modal" data-bs-target="#cameraModal">
                                            <i class="fas fa-camera"></i> Ambil dari Kamera
                                        </button>
                                    </div>

                                    {{-- Hidden input untuk hasil kamera (base64) --}}
                                    <input type="hidden" name="foto_webcam" id="foto_webcam">

                                    {{-- Input file biasa (opsional) --}}
                                    <input type="file"
                                           name="foto" id="foto"
                                           class="form-control @error('foto') is-invalid @enderror"
                                           accept="image/*" capture="environment">
                                    <small class="form-text text-muted">
                                        Pilih file atau gunakan kamera. Format: JPG, JPEG, PNG, WEBP. Maks 2MB.
                                    </small>
                                    @error('foto') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                                </div>
                                {{-- ====== /FOTO BARANG ====== --}}

                            </div>

                            <div class="card-footer">
                                <button type="submit" class="btn btn-success float-right">Simpan</button>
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

                        {{-- ====== SCRIPT: Pembuka Modal + Kamera (Desktop Friendly) ====== --}}
                        @push('scripts')
                        @once
                        <script>
                        (function(){
                          // Paksa buka modal saat tombol diklik (kalau data-toggle tidak bekerja)
                          const openBtn = document.getElementById('btnOpenCam');
                          if (openBtn) {
                            openBtn.addEventListener('click', function () {
                              console.log('[Camera] open button clicked');
                              if (typeof $ !== 'undefined' && $.fn && $.fn.modal) {
                                // Bootstrap 4 (jQuery)
                                $('#cameraModal').modal('show');
                              } else if (window.bootstrap && bootstrap.Modal) {
                                // Bootstrap 5
                                const modalEl = document.getElementById('cameraModal');
                                const m = bootstrap.Modal.getOrCreateInstance(modalEl);
                                m.show();
                              }
                            });
                          }

                          let stream = null;
                          let devices = [];
                          let currentIndex = 0;

                          async function listCams(){
                            const all = await navigator.mediaDevices.enumerateDevices();
                            devices = all.filter(d => d.kind === 'videoinput');
                            if (devices.length === 0) throw new Error('Tidak ada kamera terdeteksi');
                          }

                          async function startWith(constraint){
                            if (stream) { stream.getTracks().forEach(t=>t.stop()); stream=null; }
                            stream = await navigator.mediaDevices.getUserMedia(constraint);
                            document.getElementById('camVideo').srcObject = stream;
                          }

                          async function startCam(){
                            try {
                              if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                                alert('Browser tidak mendukung kamera. Coba Chrome/Edge/Firefox terbaru.');
                                return;
                              }
                              await listCams();

                              if (devices[currentIndex]) {
                                await startWith({ video: { deviceId: { exact: devices[currentIndex].deviceId } }, audio:false });
                                return;
                              }
                              await startWith({ video: true, audio:false });
                            } catch (err) {
                              console.error('Gagal startCam:', err);
                              try {
                                await startWith({ video: true, audio:false });
                              } catch (e2) {
                                console.error('Fallback gagal:', e2);
                                alert('Tidak bisa akses kamera. Buka via http://localhost:8000 atau HTTPS dan izinkan kamera.');
                              }
                            }
                          }

                          function stopCam(){
                            if (!stream) return;
                            stream.getTracks().forEach(t=>t.stop());
                            stream = null;
                          }

                          // Switch kamera (jika ada >1 device)
                          document.getElementById('btnSwitchCam')?.addEventListener('click', async () => {
                            try {
                              await listCams();
                              if (devices.length <= 1) return;
                              currentIndex = (currentIndex + 1) % devices.length;
                              await startCam();
                            } catch (e) { console.error('Switch camera error:', e); }
                          });

                          // Hook modal (BS4 jQuery)
                          if (typeof $ !== 'undefined' && $.fn && $.fn.modal) {
                            $('#cameraModal').on('shown.bs.modal', startCam);
                            $('#cameraModal').on('hidden.bs.modal', stopCam);
                          }
                          // Hook modal (BS5 vanilla)
                          const modalEl = document.getElementById('cameraModal');
                          if (modalEl && window.bootstrap && bootstrap.Modal) {
                            modalEl.addEventListener('shown.bs.modal', startCam);
                            modalEl.addEventListener('hidden.bs.modal', stopCam);
                          }
                          document.getElementById('btnCloseCam')?.addEventListener('click', () => {
                            if (typeof $ !== 'undefined') $('#cameraModal').modal('hide');
                          });
                          document.getElementById('btnCloseCamX')?.addEventListener('click', () => {
                            if (typeof $ !== 'undefined') $('#cameraModal').modal('hide');
                          });

                          // Ambil foto -> kirim ke hidden input
                          document.getElementById('btnShot')?.addEventListener('click', () => {
                            const video = document.getElementById('camVideo');
                            const canvas = document.getElementById('camCanvas');
                            const w = video.videoWidth || 640, h = video.videoHeight || 480;
                            canvas.width = w; canvas.height = h;
                            const ctx = canvas.getContext('2d');
                            ctx.drawImage(video, 0, 0, w, h);

                            const dataUrl = canvas.toDataURL('image/jpeg', 0.9);
                            document.getElementById('foto_webcam').value = dataUrl;

                            // kosongkan file input biar tidak double
                            const fileInput = document.getElementById('foto');
                            if (fileInput) fileInput.value = '';

                            if (typeof $ !== 'undefined') $('#cameraModal').modal('hide');
                          });

                          // Info: kamera butuh HTTPS atau localhost
                          document.addEventListener('DOMContentLoaded', () => {
                            const isLocalhost = location.hostname === 'localhost' || location.hostname === '127.0.0.1';
                            if (!isLocalhost && location.protocol !== 'https:') {
                              console.warn('Akses kamera butuh https atau localhost.');
                            }
                          });
                        })();
                        </script>
                        @endonce
                        @endpush
                        {{-- ====== /SCRIPT ====== --}}

                    </div>
                </div>
            </div>
        </div>
    </section>
</x-backend>
