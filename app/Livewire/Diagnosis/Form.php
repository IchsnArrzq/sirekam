<?php

namespace App\Livewire\Diagnosis;

use App\DTOs\DiagnosisData;
use App\Livewire\Concerns\InteractsWithToast;
use App\Models\Diagnosis;
use App\Services\DiagnosisService;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Livewire\Component;

class Form extends Component
{
    use InteractsWithToast;

    public ?Diagnosis $diagnosis = null;

    public string $code = '';

    public string $name = '';

    public function mount(?Diagnosis $diagnosis = null): void
    {
        $this->authorize($diagnosis ? 'diagnosis.update' : 'diagnosis.create');

        if ($diagnosis) {
            $this->diagnosis = $diagnosis;
            $this->fill([
                'code' => $diagnosis->code,
                'name' => $diagnosis->name,
            ]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    protected function rules(): array
    {
        return [
            'code' => [
                'required',
                'string',
                'max:10',
                'regex:/^[A-Za-z]\d{2}(\.[0-9A-Za-z]{1,4})?$/',
                Rule::unique('diagnoses', 'code')->ignore($this->diagnosis),
            ],
            'name' => ['required', 'string', 'max:255'],
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function messages(): array
    {
        return [
            'code.regex' => 'Format kode ICD-10 tidak valid, contoh: A09 atau J06.9.',
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function validationAttributes(): array
    {
        return [
            'code' => 'kode ICD-10',
            'name' => 'nama diagnosa',
        ];
    }

    public function save(DiagnosisService $diagnoses): void
    {
        $this->authorize($this->diagnosis ? 'diagnosis.update' : 'diagnosis.create');

        $data = DiagnosisData::fromArray($this->validate());

        $diagnosis = $this->diagnosis ? $diagnoses->update($this->diagnosis, $data) : $diagnoses->create($data);

        $this->flashToast($this->diagnosis ? 'Diagnosa berhasil diperbarui.' : 'Diagnosa berhasil ditambahkan.');
        $this->redirectRoute('diagnoses.show', ['diagnosis' => $diagnosis], navigate: true);
    }

    public function render(): View
    {
        return view('livewire.diagnosis.form');
    }
}
