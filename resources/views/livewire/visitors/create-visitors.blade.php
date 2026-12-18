<div class="px-4 sm:px-6 lg:px-8 py-8 w-full max-w-9xl mx-auto">
    <!-- TABLE -->
    <div
        class="col-span-full xl:col-span-8 bg-white dark:bg-slate-800 shadow-lg rounded-sm border border-slate-200 dark:border-slate-700">
        <header class="px-5 py-4 border-b border-slate-100 dark:border-slate-700">
            <h2 class="font-semibold text-slate-800 dark:text-slate-100">KUNJUNGAN ANDA
                {{ strtoupper(auth()->user()->name) }}
                <div>
                    <span class="text-xs text-gray-400">Tanggal : {{ date('d-m-Y') }}
                        <span id="jam" wire:ignore></span>
                    </span>
                </div>
            </h2>
        </header>
        <div class="p-3">
            <div class="p-3">
                <div class="grid grid-cols-6 gap-6">
                    
                    
                    <div class="col-span-6 sm:col-span-3">
                        <div class="col-span-6 sm:col-span-2">
                            <x-jet-label for="gender" value="Jenis Tamu*" />
                            <div class="mt-1">
                                <div>
                                    <label class="inline-flex items-center">
                                        <input type="radio" class="form-radio" name="category" value="3"
                                            wire:model="category" >
                                        <span class="ml-2">Umum</span>
                                    </label>
                                </div>
                                <div>
                                    <label class="inline-flex items-center">
                                        <input type="radio" class="form-radio" name="category" value="1"
                                            wire:model="category" >
                                        <span class="ml-2">Pengujian</span>
                                    </label>
                                </div>
                                <div>
                                    <label class="inline-flex items-center">
                                        <input type="radio" class="form-radio" name="category" value="2"
                                            wire:model="category" >
                                        <span class="ml-2">Layanan Informasi</span>
                                    </label>
                                </div>
                            </div>
                            <x-jet-input-error for="category" class="mt-2" />
                        </div>
    
                        <div class="col-span-6 sm:col-span-6">
                            <x-jet-label for="name" value="Nama Lengkap" />
                            <x-jet-input id="name" type="text" class="bg-white mt-1 block w-full"
                                wire:model.defer="name" />
                            <x-jet-input-error for="name" class="mt-2" />
                        </div>
                        <div class="col-span-6 sm:col-span-6">
                            <x-jet-label for="tgl" value="Tanggal Kunjungan" />
                            <x-jet-input id="tgl"  type="datetime"
                                class="bg-white mt-1 block w-full" wire:model.defer="tgl" />
                            <x-jet-input-error for="tgl" class="mt-2" />
                        </div>
                        <div class="col-span-6 sm:col-span-6">
                            <x-jet-label for="origin" value="Asal *Instansi/Perusahaan/Lembaga dsb " />
                            <x-jet-input id="origin" type="text"  class="bg-white mt-1 block w-full"
                            wire:model.defer="origin" />
                        <x-jet-input-error for="origin" class="mt-2" />
                        </div> 
                        <div class="col-span-6 sm:col-span-6">
                            <x-jet-label for="purpose" value="Tujuan" />
                            <textarea id="purpose" type="text" class="bg-white rounded mt-1 block w-full" wire:model.defer="purpose"></textarea>
                            <x-jet-input-error for="purpose" class="mt-2" />
                        </div>
                        <div class="grid grid-cols-6 gap-6 mt-2">

                            <div class="col-span-6 sm:col-span-3">
                                <x-jet-label for="gender" value="Jenis Kelamin*" />
                                <div class="mt-1">
                                    <div>
                                        <label class="inline-flex items-center">
                                            <input type="radio" class="form-radio" name="gender" value="L"
                                                wire:model.defer="gender" >
                                            <span class="ml-2">Laki-Laki</span>
                                        </label>
                                    </div>
                                    <div>
                                        <label class="inline-flex items-center">
                                            <input type="radio" class="form-radio" name="gender" value="P"
                                                wire:model.defer="gender" >
                                            <span class="ml-2">Perempuan</span>
                                        </label>
                                    </div>
                                </div>
                                <x-jet-input-error for="gender" class="mt-2" />
                            </div>

                            <div class="col-span-6 sm:col-span-3">
                                <x-jet-label for="age" value="Usia (Tahun)" />
                                <x-jet-input id="age" type="number" min="0" max="150" inputmode="numeric" class="bg-white mt-1 block w-full"
                            wire:model.defer="age" />
                                <x-jet-input-error for="age" class="mt-2" />
                            </div>
                        </div>
                        <div class="col-span-6 sm:col-span-6">
                            <x-jet-label for="telp" value="No. Telp" />
                            <x-jet-input id="telp" type="tel" inputmode="numeric" minlength="10" maxlength="25" class="bg-white mt-1 block w-full"
                            wire:model.defer="telp" />
                            <x-jet-input-error for="telp" class="mt-2" />
                        </div>

                        @if ($category==2)
                            
                        <div class="col-span-6 sm:col-span-6">
                            <x-jet-label for="email" value="Email" />
                            <x-jet-input id="email" type="email"  class="bg-white mt-1 block w-full"
                            wire:model.defer="email" />
                            <x-jet-input-error for="email" class="mt-2" />
                        </div>

                        <div class="grid grid-cols-6 gap-6 mt-2">
                            <div class="col-span-6 sm:col-span-3">
                                <x-jet-label for="school" value="Pendidikan Terakhir" />
                                <select wire:model.defer="school" id="school" name="school"
                                    class="form-select rounded-md shadow-sm mt-1 block w-full">
                                    <option value="">PILIH PENDIDIKAN</option>
                                    <option value="TS">TIDAK SEKOLAH</option>
                                    <option value="SD">SEKOLAH DASAR</option>
                                    <option value="SMP">SMP / SEDERAJAT</option>
                                    <option value="SMA">SMA / SEDERAJAT</option>
                                    <option value="D3">DIPLOMA 3</option>
                                    <option value="D4">DIPLOMA 4</option>
                                    <option value="S1">STRATA 1</option>
                                    <option value="S2">STRATA 2</option>
                                    <option value="S3">STRATA 3</option>
                                </select>
                                <x-jet-input-error for="school" class="mt-2" />
                            </div>
                            <div class="col-span-6 sm:col-span-3">
                                <x-jet-label for="education" value="Jurusan" />
                                <x-jet-input id="education"  type="text"
                                    class="bg-white mt-1 block w-full" wire:model.defer="education" />
                                <x-jet-input-error for="education" class="mt-2" />
                            </div>
                        </div>

                        <div class="col-span-6 sm:col-span-6">
                            <x-jet-label for="work" value="Pekerjaan" />
                            <x-jet-input id="work" type="text"  class="bg-white mt-1 block w-full"
                            wire:model.defer="work" />
                            <x-jet-input-error for="work" class="mt-2" />
                        </div>

                        @endif
                    </div>
                    <div class="col-span-6 sm:col-span-3">
                        {{-- wire:ignore: Livewire tidak boleh menyentuh isi blok ini saat re-render,
                             kalau tidak video kamera & preview foto akan terhapus. --}}
                        <div class="col-span-6 sm:col-span-6 mt-2 mb-10" wire:ignore>
                            <div class="col-span-6 sm:col-span-3">
                                <div id="my_camera" class="w-full max-w-sm">
                                    <video id="camera-video" autoplay muted playsinline
                                        class="w-full rounded-md bg-slate-200" style="display:none;"></video>
                                    <div id="camera-status" class="text-sm text-gray-500 p-2">Menyalakan kamera...</div>
                                </div>
                                <button id="camera-btn" type="button" class="mt-5 btn w-full bg-blue-500 hover:bg-blue-600 text-white" onClick="take_snapshot()" disabled>
                                    <svg class="w-4 h-4 fill-current opacity-50 shrink-0" viewBox="0 0 16 16">
                                        <path
                                            d="M15 7H9V1c0-.6-.4-1-1-1S7 .4 7 1v6H1c-.6 0-1 .4-1 1s.4 1 1 1h6v6c0 .6.4 1 1 1s1-.4 1-1V9h6c.6 0 1-.4 1-1s-.4-1-1-1z" />
                                    </svg>
                                    <span class="ml-2">AMBIL GAMBAR</span>
                                </button>
                                <div id="upload-fallback" style="display:none;" class="mt-3">
                                    <button type="button" onclick="initWebcam()"
                                        class="mb-3 btn w-full bg-slate-200 hover:bg-slate-300 text-slate-700">
                                        Coba Nyalakan Kamera Lagi
                                    </button>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Upload Foto (kamera tidak tersedia)</label>
                                    <input type="file" accept="image/*" capture="user"
                                        class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100"
                                        onchange="handleFileUpload(this)" />
                                </div>
                            </div>
            
                            {{-- <form enctype="multipart/form-data"> --}}
            
                            <input type="hidden" name="image" class="image-tag">
            
                            <div class="col-span-6 sm:col-span-3 mt-3">
                                <div id="results" class="w-full text-sm text-gray-500">Foto yang diambil akan tampil di sini...</div>
                            </div>
                        </div>
                        
                    </div>
                    
                    
                </div>
            </div>

            <div class="grid grid-cols-6 gap-6">
                




            </div>
            <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                <span class="flex w-full rounded-md shadow-sm sm:ml-3 sm:w-auto">
                    @if ($button_enable)
                        <button wire:click.prevent="store" type="button" id="btn-store"
                            wire:loading.attr="disabled" wire:target="store,imageUpload"
                            class="inline-flex justify-center w-full rounded-md border border-transparent
                         px-4 py-2 bg-green-700 text-base leading-6 font-medium text-white shadow-sm
                          hover:bg-green-500 focus:outline-none focus:border-green-700
                          focus:shadow-outline-green transition ease-in-out duration-150
                           sm:text-sm sm:leading-5 disabled:opacity-50 disabled:cursor-wait">
                            <span wire:loading.remove wire:target="store">{{ $display_check }}</span>
                            <span wire:loading wire:target="store">Menyimpan...</span>
                        </button>
                    @else
                        <button type="button"
                            class="inline-flex justify-center w-full rounded-md border border-transparent
                         px-4 py-2 text-base leading-6 font-medium text-black shadow-sm
                          hover:bg-red-500 focus:outline-none focus:border-red-700 
                          focus:shadow-outline-green transition ease-in-out duration-150
                           sm:text-sm sm:leading-5 {{ $button_enable ? 'bg-green-700' : 'bg-red-400' }}"
                            >
                            {{ $display_check }}
                        </button>
                    @endif

                </span>
                {{-- </form> --}}

                <span class="mt-3 flex w-full rounded-md shadow-sm sm:mt-0 sm:w-auto">

                    <button type="button" wire:click.prevent="refresh"
                        class="inline-flex justify-center w-full rounded-md border border-gray-300 px-4 py-2 bg-white text-base leading-6 font-medium text-gray-700 shadow-sm hover:text-gray-500 focus:outline-none focus:border-blue-300 focus:shadow-outline-blue transition ease-in-out duration-150 sm:text-sm sm:leading-5">
                        REFRESH
                    </button>
                </span>
                </form>
            </div>

        </div>
    </div>
</div>

@push('scripts')
    <script>
        (function() {
            // Ukuran foto yang disimpan (sama seperti versi webcam.js sebelumnya).
            var PHOTO_W = 320, PHOTO_H = 240, PHOTO_QUALITY = 0.85;
            var stream = null;

            function jam() {
                var e = document.getElementById('jam');
                if (!e) return;
                var d = new Date();
                var p = function(n) { return n < 10 ? '0' + n : n; };
                e.innerHTML = d.getHours() + ':' + p(d.getMinutes()) + ':' + p(d.getSeconds());
            }

            function setStatus(html, isError) {
                var s = document.getElementById('camera-status');
                s.style.display = html ? 'block' : 'none';
                s.className = isError ?
                    'text-red-500 text-sm p-2 border border-red-300 rounded' :
                    'text-sm text-gray-500 p-2';
                s.innerHTML = html || '';
            }

            function showFallback(message) {
                document.getElementById('camera-video').style.display = 'none';
                document.getElementById('camera-btn').style.display = 'none';
                document.getElementById('upload-fallback').style.display = 'block';
                setStatus('<strong>Kamera tidak dapat diakses:</strong> ' + message, true);
            }

            function cameraErrorMessage(err) {
                switch (err && err.name) {
                    case 'NotAllowedError':
                    case 'SecurityError':
                        return 'izin kamera ditolak. Klik ikon gembok/kamera di address bar, izinkan kamera, lalu klik "Coba Nyalakan Kamera Lagi".';
                    case 'NotFoundError':
                    case 'OverconstrainedError':
                        return 'kamera tidak ditemukan di perangkat ini.';
                    case 'NotReadableError':
                    case 'AbortError':
                        return 'kamera sedang dipakai aplikasi/tab lain. Tutup aplikasi tersebut lalu coba lagi.';
                    default:
                        return (err && (err.message || err.name)) || 'error tidak diketahui.';
                }
            }

            function stopCamera() {
                if (stream) {
                    stream.getTracks().forEach(function(t) { t.stop(); });
                    stream = null;
                }
            }

            window.initWebcam = function() {
                var video = document.getElementById('camera-video');
                var btn = document.getElementById('camera-btn');
                stopCamera();
                btn.disabled = true;
                btn.style.display = '';
                document.getElementById('upload-fallback').style.display = 'none';
                setStatus('Menyalakan kamera...');

                if (!window.isSecureContext) {
                    showFallback('halaman harus dibuka lewat HTTPS agar kamera bisa dipakai.');
                    return;
                }
                if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                    showFallback('browser ini tidak mendukung akses kamera.');
                    return;
                }

                navigator.mediaDevices.getUserMedia({
                    video: { width: { ideal: 640 }, height: { ideal: 480 }, facingMode: 'user' },
                    audio: false
                }).then(function(s) {
                    stream = s;
                    video.srcObject = s;
                    video.style.display = 'block';
                    return video.play();
                }).then(function() {
                    setStatus('');
                    btn.disabled = false;
                }).catch(function(err) {
                    stopCamera();
                    showFallback(cameraErrorMessage(err));
                });
            };

            // Gambar sumber (video / foto upload) ke kanvas 320x240, dipotong tengah (cover).
            function toJpeg(source, srcW, srcH) {
                var canvas = document.createElement('canvas');
                canvas.width = PHOTO_W;
                canvas.height = PHOTO_H;
                var scale = Math.max(PHOTO_W / srcW, PHOTO_H / srcH);
                var w = PHOTO_W / scale, h = PHOTO_H / scale;
                canvas.getContext('2d').drawImage(source, (srcW - w) / 2, (srcH - h) / 2, w, h, 0, 0, PHOTO_W, PHOTO_H);
                return canvas.toDataURL('image/jpeg', PHOTO_QUALITY);
            }

            function setPhoto(dataUri) {
                document.querySelector('.image-tag').value = dataUri;
                document.getElementById('results').innerHTML =
                    '<img src="' + dataUri + '" width="100%" class="rounded-md" alt="Foto tamu"/>';
                window.livewire.emit('imageUpload', dataUri);
            }

            window.take_snapshot = function() {
                var video = document.getElementById('camera-video');
                if (!stream || !video.videoWidth) {
                    window.initWebcam();
                    return;
                }
                setPhoto(toJpeg(video, video.videoWidth, video.videoHeight));
            };

            // Foto dari HP bisa beberapa MB: perkecil dulu supaya request tidak berat/gagal.
            window.handleFileUpload = function(input) {
                var file = input.files[0];
                if (!file) return;
                var reader = new FileReader();
                reader.onload = function(e) {
                    var img = new Image();
                    img.onload = function() {
                        setPhoto(toJpeg(img, img.naturalWidth, img.naturalHeight));
                    };
                    img.onerror = function() {
                        alert('File bukan gambar yang valid.');
                    };
                    img.src = e.target.result;
                };
                reader.readAsDataURL(file);
            };

            // Lepas kamera saat pindah halaman supaya tidak "terkunci" untuk tab/halaman berikutnya.
            window.addEventListener('pagehide', stopCamera);

            // Sesi habis (biasanya karena halaman dibiarkan terbuka lama): muat ulang halaman.
            document.addEventListener('livewire:load', function() {
                if (window.Livewire && Livewire.onPageExpired) {
                    Livewire.onPageExpired(function() {
                        alert('Sesi sudah habis. Halaman akan dimuat ulang, silakan isi kembali data tamu.');
                        window.location.reload();
                    });
                }
            });

            function start() {
                jam();
                setInterval(jam, 1000);
                window.initWebcam();
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', start);
            } else {
                start();
            }
        })();
    </script>
@endpush
