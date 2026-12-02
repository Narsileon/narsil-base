# AI metadata

Set a default provider and model in **AI Providers**. The model must support structured text output. Image metadata also requires image input. Each request sends the source image or page text to the default provider.

For Gemini with Laravel AI 1.3, the verified model and endpoint are `gemini-3.1-flash-lite` and `GEMINI_URL=https://generativelanguage.googleapis.com/v1`. Set the endpoint in the host app environment.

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

## Customize prompts

Open **AI → AI Prompts** and edit the image or page prompt. Each record has model instructions and a request template. Narsil supplies the requested output language automatically. The image action attaches the stored image and the page action includes text from the editable revision. The next generation uses the saved text.

Run `php artisan db:seed --class="Narsil\Base\Database\Seeders\AiPromptSeeder"` after migrating to install the defaults. The seeder finds registered actions that implement `DefinesAiPrompt` and creates their missing prompts. Existing prompt edits are preserved. Each action looks up its prompt by type. The built-in types are `image` and `page`. Package actions can use their own type strings.

The app can also replace either action through Narsil's action registry. Register an implementation of `Narsil\Base\Contracts\Actions\Mcp\GenerateImageMetadata` or `Narsil\Cms\Contracts\Actions\Mcp\GeneratePageMetadata` with `$narsil->action($contract, $implementation)`. An editor interface can call the same action after checking the relevant update permission. Keep the action's structured result fields when replacing it.
