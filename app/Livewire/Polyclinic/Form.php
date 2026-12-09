<?php

namespace App\Livewire\Polyclinic;

use App\DTOs\PolyclinicData;
use App\Livewire\Concerns\InteractsWithToast;
use App\Models\Polyclinic;
use App\Services\PolyclinicService;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Livewire\Component;

class Form extends Component
{
    use InteractsWithToast;

    public ?Polyclinic $polyclinic = null;

    public string $code = '';

    public string $name = '';

    public string $description = '';

    public bool $is_active = true;

    public function mount(?Polyclinic $polyclinic = null): void
    {
        $this->authorize($polyclinic ? 'polyclinic.update' : 'polyclinic.create');

        if ($polyclinic) {
            $this->polyclinic = $polyclinic;
            $this->fill([
                'code' => $polyclinic->code,
                'name' => $polyclinic->name,
                'description' => (string) $polyclinic->description,
                'is_active' => $polyclinic->is_active,
            ]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    protected function rules(): array
    {
        return [
            'code' => ['required', 'string', 'max:10', 'alpha_dash', Rule::unique('polyclinics', 'code')->ignore($this->polyclinic)],
            'name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:500'],
            'is_active' => ['boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function validationAttributes(): array
    {
        return [
            'code' => 'kode',
            'name' => 'nama poliklinik',
            'description' => 'deskripsi',
        ];
    }

    public function save(PolyclinicService $polyclinics): void
    {
        $this->authorize($this->polyclinic ? 'polyclinic.update' : 'polyclinic.create');

        $data = PolyclinicData::fromArray($this->validate());

        $polyclinic = $this->polyclinic
            ? $polyclinics->update($this->polyclinic, $data)
            : $polyclinics->create($data);

        $this->flashToast($this->polyclinic ? 'Poliklinik berhasil diperbarui.' : 'Poliklinik berhasil ditambahkan.');
        $this->redirectRoute('polyclinics.show', ['polyclinic' => $polyclinic], navigate: true);
    }

    public function render(): View
    {
        return view('livewire.polyclinic.form');
    }
}
