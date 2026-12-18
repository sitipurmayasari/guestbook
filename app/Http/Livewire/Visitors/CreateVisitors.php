<?php

namespace App\Http\Livewire\Visitors;

use App\Models\Guest\Visitor;
use Livewire\Component;
use Livewire\WithFileUploads;

class CreateVisitors extends Component
{
    use WithFileUploads;
    public $name, $category=0, $origin, $telp,$email, $purpose, $gender,$tgl,
    $age, $school, $education, $work, $image,$button_enable = true;

    public $is_check_in = true,$display_check="CHECK IN", $saved = false;

    public $option_pegawai = [];
    protected $listeners = ['imageUpload'];

    public function mount(){
      
    }
    
    public function render()
    {
        $this->tgl = date('d-m-Y');
        return view('livewire.visitors.create-visitors');
    }

    public function imageUpload($dataUri)
    {
        $this->image = $dataUri;
    }

    public function refresh(){
        return redirect()->route('visitors.create');
    }
  
    public function store(){
        // Sudah tersimpan di request sebelumnya (klik ganda / request antre): jangan simpan lagi.
        if ($this->saved) {
            return redirect()->route('visitors');
        }

        $this->name = trim((string) $this->name);
        $this->telp = preg_replace('/[^0-9+]/', '', (string) $this->telp);
        $this->age = trim((string) $this->age) === '' ? null : trim((string) $this->age);

        $this->validate([
            // Kolom `category` bertipe ENUM('0','1','2','3'): nilai integer 0 ditolak MySQL strict mode.
            'category' => 'required|in:1,2,3',
            'name' => 'required|max:255',
            'telp' => 'required|min:10|max:25',
            'origin' => 'required|max:255',
            'purpose' => 'required',
            'age' => 'nullable|integer|min:0|max:150',
            'email' => 'nullable|email|max:150',
            'school' => 'nullable|max:50',
            'education' => 'nullable|max:100',
            'work' => 'nullable|max:255',
        ], [
            'category.required' => 'Jenis Tamu wajib dipilih.',
            'category.in' => 'Jenis Tamu wajib dipilih.',
        ], [
            'name' => 'Nama',
            'telp' => 'No. Telp',
            'origin' => 'Asal',
            'purpose' => 'Tujuan',
            'age' => 'Usia',
        ]);
        if ($this->image == null || !str_starts_with($this->image, 'data:image/')) {
            $this->alertError('Foto tidak boleh kosong. Klik AMBIL GAMBAR dulu.');
            return;
        }
        if ($this->is_check_in) {
            // Cegah data ganda: tamu yang sama (nama + telp) dalam 5 menit terakhir dianggap sudah tersimpan.
            $duplicate = Visitor::where('name', $this->name)
                ->where('telp', $this->telp)
                ->where('created_at', '>=', now()->subMinutes(5))
                ->exists();

            if (!$duplicate) {
                $data = [
                    'category' => (string) $this->category,
                    'gender' => $this->gender,
                    'telp' => $this->telp,
                    'name' => $this->name,
                    'purpose' => $this->purpose,
                    'origin' => $this->origin,
                    'email' => $this->email ?: null,
                    'age' => $this->age === null ? null : (int) $this->age,
                    'school' => $this->school ?: null,
                    'education' => $this->education ?: null,
                    'work' => $this->work ?: null,
                    'foto' => $this->image,
                ];

                try {
                    Visitor::create($data);
                } catch (\Throwable $e) {
                    report($e);
                    $this->alertError('Gagal menyimpan data, silakan coba lagi.');
                    return;
                }
            }

            $this->saved = true;
            $this->button_enable = false;
            $this->alertSuccess('Visitor Masuk berhasil Check In');
        }else{
            $absensi = Visitor::where('pegawai_id', $this->pegawai_id)
                                ->where('tanggal', date('Y-m-d'))->first();
            $absensi->foto_keluar = $this->image;
            $absensi->save();
            $this->alertSuccess('Visitor Keluar berhasil Check Out');
        }
       
        return redirect()->route('visitors');
    }

    public function alertSuccess($message)
    {
        $this->dispatchBrowserEvent(
            'alert',
            ['type' => 'success',  'message' => $message]
        );
    }

    public function alertError($message)
    {
        $this->dispatchBrowserEvent(
            'alert',
            ['type' => 'error',  'message' => $message]
        );
    }
}
