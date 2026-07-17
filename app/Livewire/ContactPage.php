<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Layout;

#[Layout('layouts::main', ['title' => 'Контакты'])] 
class ContactPage extends Component
{
    public array $data;

    public function mount()
    {
        $this->data = [
            [
                'title' => 'Запросы по проектам',
                'contact' => 'info@arteriya.space',
                'type' => 'mailto',
                'href' => ''
            ],
            [
                'title' => 'Пресса и вопросы',
                'contact' => 'press@arteriya.space',
                'type' => 'mailto',
                'href' => ''
            ],
            [
                'title' => 'Телефон',
                'contact' => '+7(993)253-86-04',
                'type' => 'tel',
                'href' => ''
            ],
            [
                'title' => 'Адрес',
                'contact' => '105036, Москва, Измайловский проезд, 5а, помещение 31Н',
                'type' => 'address',
                'href' => 'https://yandex.ru/maps/org/arteriya_speys/192151934464/'
            ]
        ];
    }

    public function render()
    {
        return view('contacts', ['data' => $this->data]);
    }
}
