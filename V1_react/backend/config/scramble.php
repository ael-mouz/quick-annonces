<?php

return [
    /*
     * Your API path. By default, all routes starting with this path will be added to the docs.
     * If you need to change this behavior, you can add your custom routes resolver using `Scramble::routes()`.
     */
    'api_path' => 'api',

    /*
     * Your API domain. By default, app domain is used. This is also a part of the default API routes
     * matcher, so when implementing your own, make sure you use this config if needed.
     */
    'api_domain' => null,

    /*
     * The path where your OpenAPI specification will be exported.
     */
    'export_path' => 'api.json',

    'info' => [
        /*
         * API version.
         */
        'version' => env('API_VERSION', '1.0.0'),

        /*
         * Description rendered on the home page of the API documentation (`/docs/api`).
         */
        'description' => <<<'MD'
REST API of **Quick Annonces**, the classified ads website. It powers the React app (V1) and shares its database with the Blade app (V2).

## Authentication

1. Call `POST /login` with a `username` (or email) and a `password`.
2. Send the returned token on protected routes: `Authorization: Bearer <token>`.
3. Always send `Accept: application/json`.

Routes without a lock icon are public. Admin routes (under `/admin`) need an admin account.

## Conventions

- Lists are paginated: `{ data, current_page, last_page, total, ... }`, with `?page=`.
- Validation errors return **422** with an `errors` object, messages in French.
- Ads with photos are sent as `multipart/form-data` (fields `picture_1` to `picture_5`).
- The OpenAPI file is available at [`/docs/api.json`](/docs/api.json) for Postman or code generators.
MD,
    ],

    /*
     * Customize Stoplight Elements UI
     */
    'ui' => [
        /*
         * Define the title of the documentation's website. App name is used when this config is `null`.
         */
        'title' => 'Quick Annonces API',

        /*
         * Define the theme of the documentation. Available options are `light` and `dark`.
         */
        'theme' => 'light',

        /*
         * Hide the `Try It` feature. Enabled by default.
         */
        'hide_try_it' => false,

        /*
         * URL to an image that displays as a small square logo next to the title, above the table of contents.
         */
        'logo' => '',

        /*
         * Use to fetch the credential policy for the Try It feature. Options are: omit, include (default), and same-origin
         */
        'try_it_credentials_policy' => 'include',
    ],

    /*
     * The list of servers of the API. By default, when `null`, server URL will be created from
     * `scramble.api_path` and `scramble.api_domain` config variables. When providing an array, you
     * will need to specify the local server URL manually (if needed).
     *
     * Example of non-default config (final URLs are generated using Laravel `url` helper):
     *
     * ```php
     * 'servers' => [
     *     'Live' => 'api',
     *     'Prod' => 'https://scramble.dedoc.co/api',
     * ],
     * ```
     */
    'servers' => null,

    // Public docs without session or cookies (the API is stateless). Nothing private is documented.
    'middleware' => [],

    'extensions' => [],
];
