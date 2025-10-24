<?php

namespace App\Livewire;

use App\Models\User;
use Livewire\Component;

class GotchaComponent extends Component
{
    public User $user;

    public bool $verified = false;

    public ?string $email;

    public function mount(User $user)
    {
        dump('Mounting...', $this->user->toArray(), $this->verified);

        $this->user = $user;
    }

    public function updatedEmail($value)
    {
        dump('Updating email: '.$value);
    }

    public function render()
    {
        return view('livewire.gotcha-component');
    }
}
