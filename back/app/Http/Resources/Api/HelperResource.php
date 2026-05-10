<?php

namespace App\Http\Resources\Api;

use App\Enums\ContactField;
use App\Enums\ResourceUserPermissions;

class HelperResource
{
    public static function addressItemFields(): array
    {
        return [
            'uuid' => ['name' => 'uuid', 'type' => 'hidden'],

            'country' => ['name' => 'country', 'type' => 'text', 'label' => 'País'],
            'zip_code' => ['name' => 'zip_code', 'type' => 'text', 'label' => 'CEP'],
            'state' => ['name' => 'state', 'type' => 'text', 'label' => 'Estado'],
            'city' => ['name' => 'city', 'type' => 'text', 'label' => 'Cidade'],
            'district' => ['name' => 'district', 'type' => 'text', 'label' => 'Bairro'],
            'street' => ['name' => 'street', 'type' => 'text', 'label' => 'Rua'],
            'number' => ['name' => 'number', 'type' => 'text', 'label' => 'Número'],
            'complement' => ['name' => 'complement', 'type' => 'text', 'label' => 'Complemento'],
        ];
    }

    public static function contactItemFields(): array
    {
        return [
            'uuid' => [
                'name' => 'uuid',
                'type' => 'hidden',
            ],
            'field' => [
                'name' => 'field',
                'type' => 'select',
                'label' => 'Tipo',
                'options' => ContactField::options(),
                'required' => true,
            ],
            'value' => [
                'name' => 'value',
                'type' => 'text',
                'label' => 'Valor',
                'required' => true,
            ],
        ];
    }

    public static function logItemFields(): array
    {
        return [
            'uuid' => [
                'name' => 'uuid',
                'type' => 'hidden',
            ],

            'created_at' => [
                'name' => 'created_at',
                'type' => 'datetime',
                'label' => 'Data',
                'disabled' => true,
            ],

            'event' => [
                'name' => 'event',
                'type' => 'text',
                'label' => 'Evento',
                'disabled' => true,
            ],

            'title' => [
                'name' => 'title',
                'type' => 'text',
                'label' => 'Título',
                'disabled' => true,
            ],

            'description' => [
                'name' => 'description',
                'type' => 'textarea',
                'label' => 'Descrição',
                'disabled' => true,
            ],

            'actor' => [
                'name' => 'actor',
                'type' => 'text',
                'label' => 'Autor',
                'disabled' => true,
            ],
        ];
    }

    public static function permissionItemFields(): array
    {
        return [
            'uuid' => [
                'name' => 'uuid',
                'type' => 'hidden',
            ],
            'resource' => [
                'name' => 'resource',
                'type' => 'select',
                'label' => 'Recursos',
                'options' => ResourceUserPermissions::options(),
                'required' => true,
            ],
            'can_create' => [
                'name' => 'can_create',
                'type' => 'boolean',
                'label' => 'Criar',
                'required' => true,
            ],
            'can_index' => [
                'name' => 'can_index',
                'type' => 'boolean',
                'label' => 'Listar',
                'required' => true,
            ],
            'can_show' => [
                'name' => 'can_show',
                'type' => 'boolean',
                'label' => 'Visualizar',
                'required' => true,
            ],
            'can_edit' => [
                'name' => 'can_edit',
                'type' => 'boolean',
                'label' => 'Editar',
                'required' => true,
            ],
            'can_delete' => [
                'name' => 'can_delete',
                'type' => 'boolean',
                'label' => 'Excluir',
                'required' => true,
            ],
        ];
    }
}
