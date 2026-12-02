# AI metadata

Set a default provider and model in **AI Providers**. The model must support structured text output. Image metadata also requires image input. Each request sends the source image or page text to the default provider.

Run `php artisan migrate` to install the Sanctum token table. Issue a token for a verified user who can edit the relevant assets or pages. For example, in `php artisan tinker`:

```php
$user = \Narsil\Base\Models\User::findOrFail(1);
$user->createToken('Metadata MCP', ['metadata:generate'], now()->addDays(30))->plainTextToken;
```

Connect an MCP client using Streamable HTTP and pass the token in the `Authorization: Bearer <token>` header.

| Endpoint | Tool | Arguments | Structured result |
| --- | --- | --- | --- |
| `/mcp/narsil/media-metadata` | `generate-image-metadata` | `asset_id` (UUID), `language` | `alt`, `caption` |
| `/mcp/narsil/page-metadata` | `generate-page-metadata` | `page_id` (integer), `language` | `meta_description`, `open_graph_description`, `open_graph_title` |

Use a language tag such as `en`, `de`, or `fr-CA`. The media tool accepts stored JPEG, PNG, and WebP files up to 5 MiB. The page tool is available with Narsil CMS and uses the editable revision's title and active text fields in the requested language. Both tools return suggestions for review. Save accepted suggestions through the corresponding editor.
