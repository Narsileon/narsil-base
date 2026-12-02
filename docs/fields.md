# Field registration

Register an input type with `Narsil::field()`. The optional `icon` sets its shared icon, and `contexts` restricts where it can be selected and validated:

```php
$narsil->field(CustomInputData::TYPE, CustomInputData::class, icon: 'fa-solid-star', contexts: ['cms']);
```

Omit `contexts` to make a type available everywhere. An empty list makes it unavailable in every context. `fieldsFor('cms')` and `fieldsFor('pim')` return the types available to each package. Registering the same type again replaces its class and contexts; omitting contexts on the new registration makes it available everywhere. An icon is replaced only when the new registration explicitly supplies one.
