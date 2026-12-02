<?php

declare(strict_types=1);

namespace Narsil\Base\Livewire\Components;

#region USE

use Illuminate\Contracts\View\View;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Narsil\Base\Enums\AbilityEnum;
use Narsil\Base\Services\ModelDefinitionService;
use Narsil\Base\Validation\FormRule;

#endregion

final class InputRelations extends Component
{
    #region PROPERTIES

    /**
     * @var array<string,mixed>
     */
    #[Locked]
    public array $configuration = [];

    /**
     * @var array<string,mixed>|null
     */
    #[Locked]
    public ?array $editor = null;

    /**
     * @var string
     */
    #[Locked]
    public string $inputId = '';

    /**
     * @var array<int,array<string,mixed>>
     */
    #[Locked]
    public array $items = [];

    /**
     * @var array<int,array<string,mixed>>
     */
    #[Locked]
    public array $languages = [];

    #endregion

    #region PUBLIC METHODS

    /**
     * @param string $path
     * @param int $groupIndex
     * @param string $value
     *
     * @return void
     */
    public function addOption(string $path, int $groupIndex, string $value): void
    {
        $configuration = $this->configurationAt($path);
        $group = Arr::get($configuration, 'options.' . $groupIndex);
        $option = collect(Arr::get($group, 'options', []))->firstWhere('value', $value);
        abort_unless($group && $option, 422);
        $items = $this->itemsAt($path);
        $identifier = Arr::get($option, 'identifier');
        abort_if(Arr::get($configuration, 'unique') && collect($items)->contains('identifier', $identifier), 422);
        $valueKey = $group['optionValue'];
        $handle = $option['value'];
        $suffix = 1;

        while (collect($items)->contains($valueKey, $handle))
        {
            $handle = $option['value'] . '_' . $suffix++;
        }

        $items[] = [
            'uuid' => (string) Str::uuid(),
            'icon' => Arr::get($option, 'icon'),
            'id' => Arr::get($option, 'id'),
            'identifier' => $identifier,
            $group['optionLabel'] => $option['label'],
            $valueKey => $handle,
            'width' => 100,
        ];
        $this->putItems($path, $items);
    }

    /**
     * @return void
     */
    public function cancelEditor(): void
    {
        $this->editor = null;
        $this->resetErrorBag();
    }

    /**
     * @param string $path
     * @param string|null $uuid
     *
     * @return void
     */
    public function edit(string $path, ?string $uuid = null): void
    {
        $configuration = $this->configurationAt($path);
        abort_unless(Arr::get($configuration, 'form'), 422);
        abort_if($uuid === null && !Arr::get($configuration, 'intermediate'), 422);
        $item = [];

        if ($uuid !== null)
        {
            $item = collect($this->itemsAt($path))->firstWhere('uuid', $uuid);
            abort_unless($item, 422);
        }

        $this->resetErrorBag();
        $this->editor = ['key' => (string) Str::uuid(), 'path' => $path, 'uuid' => $uuid, 'item' => $item];
    }

    /**
     * @param mixed $input
     * @param string $inputId
     * @param mixed $languages
     * @param mixed $value
     *
     * @return void
     */
    public function mount(mixed $input, string $inputId, mixed $languages = [], mixed $value = []): void
    {
        $this->configuration = $this->normalize($input);
        $this->inputId = $inputId;
        $this->items = $this->normalizeItems($this->normalize($value), $this->configuration);
        $this->languages = $this->normalize($languages);
    }

    /**
     * @param string $path
     * @param int $groupIndex
     * @param string|int $id
     *
     * @return void
     */
    public function refreshOptions(string $path, int $groupIndex, string|int $id): void
    {
        $configuration = $this->configurationAt($path);
        $group = Arr::get($configuration, 'options.' . $groupIndex);
        $route = Arr::get($group, 'routes.create');
        abort_unless($route, 422);
        $definition = app(ModelDefinitionService::class)->resolveRoute(Str::beforeLast($route, '.'));
        $modelClass = $definition->model();
        $model = $modelClass::query()->findOrFail($id);
        Gate::authorize(AbilityEnum::VIEW, $model);
        $data = $model->toArray();

        if (method_exists($model, 'toArrayWithTranslations'))
        {
            $data = $model->toArrayWithTranslations();
        }

        $option = [
            'icon' => Arr::get($data, 'icon'),
            'id' => $model->getKey(),
            'identifier' => Arr::get($data, 'identifier'),
            'label' => Arr::get($data, $group['optionLabel']),
            'value' => Arr::get($data, $group['optionValue']),
        ];
        $prefix = '';

        if ($path !== '')
        {
            $segments = explode('.', $path);
            $pairs = collect($segments)
                ->chunk(2, preserveKeys: false)
                ->map->all();

            foreach ($pairs as $segment)
            {
                $prefix .= 'intermediate.relation.input.';
            }
        }

        $key = $prefix . 'options.' . $groupIndex . '.options';
        $configuredOptions = Arr::get($this->configuration, $key, []);
        $options = collect($configuredOptions)
            ->keyBy('identifier');

        $options[$option['identifier']] = $option;
        $updatedOptions = $options
            ->values()
            ->all();

        Arr::set($this->configuration, $key, $updatedOptions);
    }

    /**
     * @param string $path
     * @param string $uuid
     *
     * @return void
     */
    public function remove(string $path, string $uuid): void
    {
        $this->configurationAt($path);
        $items = collect($this->itemsAt($path))->reject(function (array $item) use ($uuid): bool
        {
            return $item['uuid'] === $uuid;
        })->values()->all();
        $this->putItems($path, $items);
    }

    /**
     * @return View
     */
    public function render(): View
    {
        $editorForm = null;
        $editorLanguages = $this->languages;

        if ($this->editor !== null)
        {
            $configuration = $this->configurationAt($this->editor['path']);
            $editorForm = json_decode(json_encode($configuration['form'], JSON_THROW_ON_ERROR), false, 512, JSON_THROW_ON_ERROR);
            $editorLanguages = Arr::get($configuration, 'form.languages', $editorLanguages);
        }

        return view('narsil::livewire.input-relations.root', [
            'editorForm' => $editorForm,
            'editorLanguages' => $editorLanguages,
            'fields' => $this->hiddenFields($this->items, $this->inputName($this->inputId)),
            'list' => $this->listView('', $this->configuration),
        ]);
    }

    /**
     * @param string $path
     * @param array<int,string> $order
     *
     * @return void
     */
    public function reorder(string $path, array $order): void
    {
        $this->configurationAt($path);
        $items = collect($this->itemsAt($path))->keyBy('uuid');
        abort_unless(count($order) === $items->count() && count(array_unique($order)) === count($order), 422);
        abort_unless(collect($order)->every(function (string $uuid) use ($items): bool
        {
            return $items->has($uuid);
        }), 422);
        $this->putItems($path, Arr::map($order, function (string $uuid) use ($items): array
        {
            return $items[$uuid];
        }));
    }

    /**
     * @param string $encoded
     *
     * @return void
     */
    public function saveEditor(string $encoded): void
    {
        abort_unless($this->editor !== null, 422);
        parse_str($encoded, $submitted);
        $path = $this->editor['path'];
        $configuration = $this->configurationAt($path);
        $item = $this->editor['item'];
        $rules = [];

        foreach ($this->formFields(Arr::get($configuration, 'form.steps', [])) as $field)
        {
            $id = $field['id'];
            $value = Arr::get($submitted, $id, Arr::get($field, 'input.defaultValue'));

            if (in_array(Arr::get($field, 'input.type'), ['array', 'table', 'relations'], true) && !$value)
            {
                $value = [];
            }

            Arr::set($item, $id, $value);

            if (Arr::get($field, 'required'))
            {
                $ruleKey = $id;

                if (Arr::get($field, 'translatable'))
                {
                    $ruleKey .= '.' . Arr::get($configuration, 'form.defaultLanguage', app()->getLocale());
                }

                $rules[$ruleKey] = [
                    FormRule::REQUIRED,
                ];
            }
        }

        $this->editor['item'] = $item;
        Validator::make($item, $rules)->validate();

        $group = $this->itemGroup($configuration, $item);
        $valueKey = Arr::get($group, 'optionValue', 'handle');
        $identifier = Arr::get($item, $valueKey);
        $items = $this->itemsAt($path);
        $duplicate = collect($items)->contains(function (array $other) use ($identifier, $valueKey): bool
        {
            return $other['uuid'] !== $this->editor['uuid'] && (string) Arr::get($other, $valueKey) === (string) $identifier;
        });

        if ($duplicate || !is_scalar($identifier) || (string) $identifier === '')
        {
            $this->editor['item'] = $item;
            throw ValidationException::withMessages([
                $valueKey => trans('validation.unique', ['attribute' => $valueKey]),
            ]);
        }

        $item['uuid'] = $this->editor['uuid'] ?? (string) Str::uuid();

        if ($this->editor['uuid'] === null)
        {
            $items[] = $item;
        }
        else
        {
            foreach ($items as $index => $other)
            {
                if ($other['uuid'] === $this->editor['uuid'])
                {
                    $items[$index] = $item;
                }
            }
        }

        $this->putItems($path, $items);
        $this->cancelEditor();
    }

    /**
     * @param string $path
     * @param string $uuid
     * @param int $width
     *
     * @return void
     */
    public function setWidth(string $path, string $uuid, int $width): void
    {
        $this->configurationAt($path);
        abort_unless(in_array($width, [25, 33, 50, 67, 75, 100], true), 422);
        $items = $this->itemsAt($path);

        foreach ($items as &$item)
        {
            if ($item['uuid'] === $uuid)
            {
                $item['width'] = $width;
            }
        }

        $this->putItems($path, $items);
    }

    /**
     * @param string $from
     * @param string $to
     * @param string $uuid
     * @param int $position
     *
     * @return void
     */
    public function transfer(string $from, string $to, string $uuid, int $position): void
    {
        $sourceConfiguration = $this->configurationAt($from);
        $targetConfiguration = $this->configurationAt($to);
        abort_unless($from !== $to && $sourceConfiguration === $targetConfiguration, 422);
        abort_if(Arr::get($targetConfiguration, 'intermediate'), 422);
        $source = $this->itemsAt($from);
        $target = $this->itemsAt($to);
        $item = collect($source)->firstWhere('uuid', $uuid);
        abort_unless($item && $position >= 0 && $position <= count($target), 422);
        $valueKey = Arr::get($this->itemGroup($targetConfiguration, $item), 'optionValue', 'handle');
        abort_if(collect($target)->contains($valueKey, Arr::get($item, $valueKey)), 422);
        abort_if(Arr::get($targetConfiguration, 'unique') && collect($target)->contains('identifier', Arr::get($item, 'identifier')), 422);
        $source = array_values(Arr::where($source, function (array $other) use ($uuid): bool
        {
            return $other['uuid'] !== $uuid;
        }));
        array_splice($target, $position, 0, [$item]);
        $this->putItems($from, $source);
        $this->putItems($to, $target);
    }

    #endregion

    #region PRIVATE METHODS

    /**
     * @param string $path
     *
     * @return array<string,mixed>
     */
    private function configurationAt(string $path): array
    {
        $configuration = $this->configuration;
        $items = $this->items;

        if ($path !== '')
        {
            $segments = explode('.', $path);
            abort_unless(count($segments) % 2 === 0, 422);

            $pairs = collect($segments)
                ->chunk(2, preserveKeys: false)
                ->map->all();

            foreach ($pairs as [$index, $relation])
            {
                abort_unless(ctype_digit($index) && isset($items[(int) $index]), 422);
                abort_unless($relation === Arr::get($configuration, 'intermediate.relation.id'), 422);
                $items = Arr::get($items, $index . '.' . $relation, []) ?? [];
                $configuration = Arr::get($configuration, 'intermediate.relation.input', []);
            }
        }

        return $configuration;
    }

    /**
     * @param array<int,array<string,mixed>> $elements
     *
     * @return array<int,array<string,mixed>>
     */
    private function formFields(array $elements): array
    {
        $fields = [];

        foreach ($elements as $element)
        {
            if (isset($element['input']))
            {
                $fields[] = $element;
            }
            else
            {
                $elementFields = $this->formFields($element['elements'] ?? []);

                $fields = collect($fields)
                    ->merge($elementFields)
                    ->all();
            }
        }

        return $fields;
    }

    /**
     * @param array<mixed> $values
     * @param string $prefix
     *
     * @return array<int,array{name:string,value:string}>
     */
    private function hiddenFields(array $values, string $prefix): array
    {
        $fields = [];

        foreach ($values as $key => $value)
        {
            $name = $prefix . '[' . $key . ']';

            if (is_array($value))
            {
                $nestedFields = $this->hiddenFields($value, $name);

                $fields = collect($fields)
                    ->merge($nestedFields)
                    ->all();
            }
            else
            {
                if (is_bool($value))
                {
                    $value = (int) $value;
                }

                $fields[] = ['name' => $name, 'value' => (string) $value];
            }
        }

        return $fields;
    }

    /**
     * @param string $id
     *
     * @return string
     */
    private function inputName(string $id): string
    {
        $parts = explode('.', $id);
        $name = array_shift($parts);

        foreach ($parts as $part)
        {
            $name .= '[' . $part . ']';
        }

        return $name;
    }

    /**
     * @param array<string,mixed> $configuration
     * @param array<string,mixed> $item
     *
     * @return array<string,mixed>
     */
    private function itemGroup(array $configuration, array $item): array
    {
        $group = Arr::get($configuration, 'intermediate');

        if (!$group)
        {
            $group = collect(Arr::get($configuration, 'options', []))->first(function (array $option) use ($item): bool
            {
                return Str::startsWith((string) Arr::get($item, 'identifier'), $option['identifier'] . '-');
            }) ?? [];
        }

        return $group;
    }

    /**
     * @param string $path
     *
     * @return array<int,array<string,mixed>>
     */
    private function itemsAt(string $path): array
    {
        $items = $this->items;

        if ($path !== '')
        {
            $items = Arr::get($items, $path, []) ?? [];
        }

        return $items;
    }

    /**
     * @param string $path
     * @param array<string,mixed> $configuration
     *
     * @return array<string,mixed>
     */
    private function listView(string $path, array $configuration): array
    {
        $items = $this->itemsAt($path);
        $rows = [];
        $relation = Arr::get($configuration, 'intermediate.relation');

        foreach ($items as $index => $item)
        {
            $group = $this->itemGroup($configuration, $item);
            $label = Arr::get($item, Arr::get($group, 'optionLabel', 'label'), '');

            if (is_array($label))
            {
                $label = $label[app()->getLocale()] ?? Arr::first($label);
            }

            $row = [
                'uuid' => $item['uuid'],
                'label' => $label,
                'value' => Arr::get($item, Arr::get($group, 'optionValue', 'handle'), ''),
                'icon' => Arr::get($item, 'icon'),
                'width' => Arr::get($item, 'width', 100),
                'children' => null,
            ];

            if ($relation)
            {
                $childPath = Str::ltrim($path . '.' . $index . '.' . $relation['id'], '.');
                $row['children'] = $this->listView($childPath, $relation['input']);
            }

            $rows[] = $row;
        }

        $groups = Arr::get($configuration, 'options', []);

        foreach ($groups as &$group)
        {
            $group['createUrl'] = null;

            if (Arr::get($group, 'routes.create'))
            {
                $group['createUrl'] = route($group['routes']['create'], Arr::get($group, 'routes.parameters', []));
            }

            if (Arr::get($configuration, 'unique'))
            {
                $group['options'] = array_values(Arr::where($group['options'], function (array $option) use ($items): bool
                {
                    return !collect($items)->contains('identifier', Arr::get($option, 'identifier'));
                }));
            }
        }

        return [
            'columns' => Arr::get($configuration, 'columns', 2),
            'editable' => (bool) Arr::get($configuration, 'form'),
            'grid' => $relation !== null,
            'groups' => $groups,
            'path' => $path,
            'rows' => $rows,
            'showValue' => !Arr::get($configuration, 'unique', false),
        ];
    }

    /**
     * @param mixed $value
     *
     * @return array<mixed>
     */
    private function normalize(mixed $value): array
    {
        return json_decode(json_encode($value, JSON_THROW_ON_ERROR), true, 512, JSON_THROW_ON_ERROR) ?? [];
    }

    /**
     * @param array<int,array<string,mixed>> $items
     * @param array<string,mixed> $configuration
     *
     * @return array<int,array<string,mixed>>
     */
    private function normalizeItems(array $items, array $configuration): array
    {
        foreach ($items as &$item)
        {
            unset($item['base'], $item['pivot']);
            $item['uuid'] ??= (string) Str::uuid();
            $relation = Arr::get($configuration, 'intermediate.relation');

            if ($relation)
            {
                $item[$relation['id']] = $this->normalizeItems($item[$relation['id']] ?? [], $relation['input']);
            }
        }

        return collect($items)
            ->values()
            ->all();
    }

    /**
     * @param string $path
     * @param array<int,array<string,mixed>> $items
     *
     * @return void
     */
    private function putItems(string $path, array $items): void
    {
        foreach ($items as $index => &$item)
        {
            $item['position'] = $index;
        }

        if ($path === '')
        {
            $this->items = $items;
        }
        else
        {
            Arr::set($this->items, $path, $items);
        }
    }

    #endregion
}
