<?php

namespace App\View\Components;

use Illuminate\View\Component;

class CrudModal extends Component
{
    public string $id;
    public string $action;
    public string $method;
    public string $title;
    public string $submitText;

    /**
     * @param  string  $action     URL para o form
     * @param  string  $method     HTTP method (POST, PUT, DELETE…)
     * @param  string  $title      Título do modal
     * @param  string  $submitText Texto do botão de submit
     * @param  string  $id         (opcional) ID do modal
     */
    public function __construct(
        string $action,
        string $method     = 'POST',
        string $title      = '',
        string $submitText = 'Salvar',
        string $id         = 'crudModal',
    ) {
        $this->action     = $action;
        $this->method     = strtoupper($method);
        $this->title      = $title;
        $this->submitText = $submitText;
        $this->id         = $id;
    }

    public function render()
    {
        return view('components.crud-modal');
    }
}
