<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Resources\Json\JsonResource;

abstract class BaseResource extends JsonResource
{
    /**
     * The "data" wrapper that should be applied.
     *
     * @var string
     */
    public static $wrap = 'status';

    protected $withs = [];

    protected $metadata = [];

    protected $status = [
        'code' => 200,
    ];

    protected function options(array $data): array
    {
        $options = [];

        foreach ($data as $key => $value) {
            $options[] = [
                'label' => $value,
                'value' => $key,
            ];
        }

        return $options;
    }

    protected function enumOptions(array|string $data): array
    {
        if (is_string($data) && enum_exists($data)) {
            return collect($data::cases())->map(fn ($case) => [
                'label' => method_exists($case, 'getLabel') ? $case->getLabel() : $case->name,
                'value' => $case->value,
            ])->toArray();
        }

        return collect($data)->map(function ($value, $key) {
            return [
                'label' => $value,
                'value' => $key,
            ];
        })->values()->toArray();
    }

    /**
     * Get additional data that should be returned with the resource array.
     *
     * @param  Request  $request
     * @return array
     */
    public function with($request)
    {
        if ($this->metadata) {
            $this->addWith('metadata', $this->metadata);
        }

        return $this->withs;
    }

    public function addWith($key, $value)
    {
        $this->withs[$key] = $value;

        return $this;
    }

    public function count($value)
    {
        $this->addWith('count', $value);

        return $this;
    }

    public function addMetadata($key, $value)
    {
        $this->metadata[$key] = $value;

        return $this;
    }

    public function status($code, $text = null)
    {
        $this->status['code'] = $code;

        if ($text) {
            $this->status['text'] = $text;
        } else {
            unset($this->status['text']);
        }

        return $this;
    }
}
