<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Pet;

class PetManager extends Component
{
    public $pets;
    public $name, $species, $breed, $age, $pet_id;
    public $isOpen = false;

    public function render()
    {
        $this->pets = Pet::all();
        return view('livewire.pet-manager');
    }

    public function create()
    {
        $this->resetFields();
        $this->openModal();
    }

    public function openModal()
    {
        $this->isOpen = true;
    }

    public function closeModal()
    {
        $this->isOpen = false;
    }

    private function resetFields()
    {
        $this->name = '';
        $this->species = '';
        $this->breed = '';
        $this->age = '';
        $this->pet_id = null;
    }

    public function store()
    {
        // Validaciones requeridas por la actividad
        $this->validate([
            'name' => 'required|string|max:255',
            'species' => 'required|string|max:255',
            'breed' => 'nullable|string|max:255',
            'age' => 'nullable|integer|min:0',
        ]);

        Pet::updateOrCreate(['id' => $this->pet_id], [
            'name' => $this->name,
            'species' => $this->species,
            'breed' => $this->breed,
            'age' => $this->age,
        ]);

        session()->flash('message', $this->pet_id ? 'Mascota actualizada con éxito.' : 'Mascota creada con éxito.');

        $this->closeModal();
        $this->resetFields();
    }

    public function edit($id)
    {
        $pet = Pet::findOrFail($id);
        $this->pet_id = $id;
        $this->name = $pet->name;
        $this->species = $pet->species;
        $this->breed = $pet->breed;
        $this->age = $pet->age;

        $this->openModal();
    }

    public function delete($id)
    {
        Pet::find($id)->delete();
        session()->flash('message', 'Mascota eliminada con éxito.');
    }
}