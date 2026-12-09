<?php

namespace App\Livewire;

use App\Models\UnitProduksiPaket;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.app')]
#[Title('Kelola Unit Produksi')]
class UnitProduksiPaketManager extends Component
{
    public array $pakets = [];
    public string $search = '';
    public ?int $paketId = null;

    public string $nama = '';
    public int|string $harga = 0;
    public int|string $halaman = 1;
    public int|string $waktu = 1;
    public string $disk = '1 GB';
    public int|string $email = 1;
    public int|string $subdomain = 0;
    public int|string $database = 0;
    public int|string $setup = 0;
    public bool $highlight = false;
    public int|string $order = 0;
    public bool $is_active = true;

    public bool $showModal = false;

    protected function rules(): array
    {
        return [
            'nama' => 'required|string|max:80',
            'harga' => 'required|integer|min:0',
            'halaman' => 'required|integer|min:0',
            'waktu' => 'required|integer|min:0',
            'disk' => 'required|string|max:50',
            'email' => 'required|integer|min:0',
            'subdomain' => 'required|integer|min:0',
            'database' => 'required|integer|min:0',
            'setup' => 'required|integer|min:0',
            'highlight' => 'boolean',
            'order' => 'required|integer|min:0',
            'is_active' => 'boolean',
        ];
    }

    protected array $messages = [
        'nama.required' => 'Nama paket wajib diisi.',
        'nama.max' => 'Nama paket maksimal 80 karakter.',
        'harga.required' => 'Harga wajib diisi.',
        'harga.integer' => 'Harga harus berupa angka.',
        'harga.min' => 'Harga tidak boleh negatif.',
        'halaman.required' => 'Jumlah halaman wajib diisi.',
        'halaman.integer' => 'Jumlah halaman harus berupa angka.',
        'waktu.required' => 'Waktu pengerjaan wajib diisi.',
        'waktu.integer' => 'Waktu pengerjaan harus berupa angka.',
        'disk.required' => 'Kapasitas disk wajib diisi.',
        'disk.max' => 'Kapasitas disk maksimal 50 karakter.',
        'email.integer' => 'Jumlah email harus berupa angka.',
        'subdomain.integer' => 'Jumlah subdomain harus berupa angka.',
        'database.integer' => 'Jumlah database harus berupa angka.',
        'setup.integer' => 'Biaya setup harus berupa angka.',
        'order.required' => 'Urutan wajib diisi.',
        'order.integer' => 'Urutan harus berupa angka.',
    ];

    public function mount(): void
    {
        $this->loadPakets();
    }

    public function loadPakets(): void
    {
        $this->pakets = UnitProduksiPaket::query()
            ->when($this->search !== '', function ($query) {
                $query->where('nama', 'like', '%'.$this->search.'%');
            })
            ->ordered()
            ->get()
            ->toArray();
    }

    public function updatedSearch(): void
    {
        $this->loadPakets();
    }

    public function openCreateModal(): void
    {
        $this->resetForm();
        $this->order = (int) UnitProduksiPaket::max('order') + 1;
        $this->showModal = true;
    }

    public function openEditModal(int $id): void
    {
        $paket = UnitProduksiPaket::findOrFail($id);

        $this->paketId = $paket->id;
        $this->nama = $paket->nama;
        $this->harga = $paket->harga;
        $this->halaman = $paket->halaman;
        $this->waktu = $paket->waktu;
        $this->disk = $paket->disk;
        $this->email = $paket->email;
        $this->subdomain = $paket->subdomain;
        $this->database = $paket->database;
        $this->setup = $paket->setup;
        $this->highlight = $paket->highlight;
        $this->order = $paket->order;
        $this->is_active = $paket->is_active;

        $this->resetValidation();
        $this->showModal = true;
    }

    public function closeModal(): void
    {
        $this->showModal = false;
        $this->resetForm();
    }

    public function save(): void
    {
        $this->validate();

        $data = [
            'nama' => trim($this->nama),
            'harga' => (int) $this->harga,
            'halaman' => (int) $this->halaman,
            'waktu' => (int) $this->waktu,
            'disk' => trim($this->disk),
            'email' => (int) $this->email,
            'subdomain' => (int) $this->subdomain,
            'database' => (int) $this->database,
            'setup' => (int) $this->setup,
            'highlight' => $this->highlight,
            'order' => (int) $this->order,
            'is_active' => $this->is_active,
        ];

        if ($this->paketId) {
            UnitProduksiPaket::findOrFail($this->paketId)->update($data);
            session()->flash('message', 'Paket unit produksi berhasil diperbarui.');
        } else {
            UnitProduksiPaket::create($data);
            session()->flash('message', 'Paket unit produksi berhasil ditambahkan.');
        }

        $this->closeModal();
        $this->loadPakets();
    }

    public function toggleActive(int $id): void
    {
        $paket = UnitProduksiPaket::findOrFail($id);
        $paket->update(['is_active' => ! $paket->is_active]);

        $this->loadPakets();
        session()->flash('message', 'Status paket berhasil diubah.');
    }

    public function delete(int $id): void
    {
        UnitProduksiPaket::findOrFail($id)->delete();

        $this->loadPakets();
        session()->flash('message', 'Paket unit produksi berhasil dihapus.');
    }

    private function resetForm(): void
    {
        $this->paketId = null;
        $this->nama = '';
        $this->harga = 0;
        $this->halaman = 1;
        $this->waktu = 1;
        $this->disk = '1 GB';
        $this->email = 1;
        $this->subdomain = 0;
        $this->database = 0;
        $this->setup = 0;
        $this->highlight = false;
        $this->order = 0;
        $this->is_active = true;
        $this->resetValidation();
    }

    public function render()
    {
        return view('livewire.unit-produksi-paket-manager');
    }
}
