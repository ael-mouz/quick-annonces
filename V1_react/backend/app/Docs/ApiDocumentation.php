<?php

namespace App\Docs;

use App\Models\Category;
use Dedoc\Scramble\Support\Generator\OpenApi;
use Dedoc\Scramble\Support\Generator\Operation;
use Dedoc\Scramble\Support\Generator\Parameter;
use Dedoc\Scramble\Support\Generator\Reference;
use Dedoc\Scramble\Support\Generator\Response;
use Dedoc\Scramble\Support\Generator\Schema;
use Dedoc\Scramble\Support\Generator\SecurityScheme;
use Dedoc\Scramble\Support\Generator\Types\ArrayType;
use Dedoc\Scramble\Support\Generator\Types\BooleanType;
use Dedoc\Scramble\Support\Generator\Types\IntegerType;
use Dedoc\Scramble\Support\Generator\Types\NumberType;
use Dedoc\Scramble\Support\Generator\Types\ObjectType;
use Dedoc\Scramble\Support\Generator\Types\StringType;
use Dedoc\Scramble\Support\Generator\Types\Type;

/**
 * Completes the OpenAPI document that Scramble builds from the routes and form requests:
 * bearer auth, the query filters, and typed response bodies (served at /docs/api).
 */
class ApiDocumentation
{
    private OpenApi $openApi;

    public function __invoke(OpenApi $openApi): void
    {
        $this->openApi = $openApi;

        // Sanctum token from POST /login. Routes marked @unauthenticated stay public.
        $openApi->secure(SecurityScheme::http('bearer'));

        $this->schemas();
        $this->queryParameters();
        $this->responses();

        // One tag per endpoint: the French group name set with @tags on each controller.
        $this->eachOperation(fn (Operation $operation) => $operation->setTags(array_slice($operation->tags, 0, 1)));
    }

    private function schemas(): void
    {
        $components = $this->openApi->components;

        $components->addSchema('Category', Schema::fromType($this->object([
            'id' => new IntegerType(),
            'cat' => (new StringType())->enum(array_values(Category::GROUPS))->setDescription('Main group'),
            'sub_cat' => $this->string('Sub category name', 'Smartphones'),
            'description' => (new StringType())->nullable(true),
            'announcements_count' => (new IntegerType())->setDescription('Only in GET /categories'),
            'created_at' => $this->date(),
            'updated_at' => $this->date(),
        ], ['id', 'cat', 'sub_cat'])));

        $components->addSchema('City', Schema::fromType($this->object([
            'id' => new IntegerType(),
            'name' => $this->string(null, 'Casablanca'),
            'zip_code' => (new IntegerType())->example(20000),
            'announcements_count' => (new IntegerType())->setDescription('Only in GET /cities'),
            'created_at' => $this->date(),
            'updated_at' => $this->date(),
        ], ['id', 'name', 'zip_code'])));

        $components->addSchema('User', Schema::fromType($this->object([
            'id' => new IntegerType(),
            'username' => $this->string(null, 'aimen'),
            'first_name' => new StringType(),
            'last_name' => new StringType(),
            'email' => (new StringType())->format('email'),
            'phone' => $this->string(null, '0661234567'),
            'gender' => (new StringType())->enum(['Homme', 'Femme']),
            'role' => (new StringType())->enum(['user', 'admin']),
            'created_at' => $this->date(),
            'updated_at' => $this->date(),
        ], ['id', 'username', 'email', 'role'])));

        $pictures = [];
        foreach (range(1, 5) as $i) {
            $pictures['picture_'.$i] = (new StringType())->nullable(true)->setDescription('Stored path or URL');
        }

        $components->addSchema('Announcement', Schema::fromType($this->object([
            'id' => new IntegerType(),
            'user_id' => new IntegerType(),
            'username' => (new StringType())->setDescription('Author'),
            'email' => (new StringType())->format('email'),
            'phone' => new StringType(),
            'category' => (new IntegerType())->setDescription('Sub category id'),
            'city' => (new IntegerType())->setDescription('City id'),
            'title' => $this->string(null, 'iPhone 13 128 Go'),
            'description' => new StringType(),
            'price' => (new NumberType())->setDescription('Price in DH')->example(4500),
            ...$pictures,
            'is_validated' => (new BooleanType())->setDescription('False while waiting for an admin'),
            'picture_urls' => (new ArrayType())->setItems((new StringType())->format('uri')),
            'picture_urls_by_field' => (new ObjectType())->additionalProperties((new StringType())->format('uri'))
                ->setDescription('picture_1 … picture_5 mapped to public URLs'),
            'cover_url' => (new StringType())->format('uri')->nullable(true)->setDescription('First photo, full size'),
            'thumb_url' => (new StringType())->format('uri')->nullable(true)->setDescription('First photo cropped to 640×480'),
            'category_relation' => $this->ref('Category'),
            'city_relation' => $this->ref('City'),
            'created_at' => $this->date(),
            'updated_at' => $this->date(),
        ], ['id', 'title', 'price', 'is_validated'])));

        foreach (['Announcement' => 'AnnouncementPage', 'User' => 'UserPage'] as $item => $name) {
            $components->addSchema($name, Schema::fromType($this->object([
                'data' => (new ArrayType())->setItems($this->ref($item)),
                'current_page' => new IntegerType(),
                'last_page' => new IntegerType(),
                'per_page' => new IntegerType(),
                'total' => new IntegerType(),
                'from' => (new IntegerType())->nullable(true),
                'to' => (new IntegerType())->nullable(true),
                'first_page_url' => new StringType(),
                'last_page_url' => new StringType(),
                'next_page_url' => (new StringType())->nullable(true),
                'prev_page_url' => (new StringType())->nullable(true),
                'path' => new StringType(),
            ], ['data', 'current_page', 'last_page', 'total'])));
        }
    }

    private function queryParameters(): void
    {
        $page = $this->query('page', new IntegerType(), 'Page number (8 ads per page)', 1);

        $this->operation('get', 'announcements')?->addParameters([
            $this->query('search', new StringType(), 'Words to find in the title or the description', 'iphone'),
            $this->query('group', (new StringType())->enum(array_keys(Category::GROUPS)), 'Main group slug (see `groups` in GET /categories)'),
            $this->query('category', new IntegerType(), 'Sub category id'),
            $this->query('city', new IntegerType(), 'City id'),
            $this->query('min_price', new NumberType(), 'Minimum price in DH'),
            $this->query('max_price', new NumberType(), 'Maximum price in DH'),
            $this->query('sort', (new StringType())->enum(['created_at', 'price', 'title']), 'Sort field, `created_at` by default'),
            $this->query('order', (new StringType())->enum(['asc', 'desc']), 'Sort order, `desc` by default'),
            $page,
        ]);
        $this->operation('get', 'my-announcements')?->addParameters([$page]);
        $this->operation('get', 'admin/announcements')?->addParameters([
            $this->query('status', (new StringType())->enum(['pending']), 'Only the ads waiting for validation'),
            $page,
        ]);
        $this->operation('get', 'admin/users')?->addParameters([
            $this->query('page', new IntegerType(), 'Page number (10 members per page)', 1),
        ]);
    }

    private function responses(): void
    {
        $message = fn (string $example) => ['message' => $this->string(null, $example)];
        $announcement = fn (string $msg) => $this->object([...$message($msg), 'announcement' => $this->ref('Announcement')], ['message', 'announcement']);
        $session = fn (string $msg) => $this->object([
            ...$message($msg),
            'user' => $this->ref('User'),
            'token' => $this->string('Send it as `Authorization: Bearer <token>`', '12|n8Xb2…'),
        ], ['message', 'user', 'token']);

        $this->respond('get', 'announcements', 200, $this->ref('AnnouncementPage'));
        $this->respond('get', 'my-announcements', 200, $this->ref('AnnouncementPage'));
        $this->respond('get', 'admin/announcements', 200, $this->ref('AnnouncementPage'));
        $this->respond('get', 'announcements/{id}', 200, $this->object([
            'announcement' => $this->ref('Announcement'),
            'related' => (new ArrayType())->setItems($this->ref('Announcement'))->setDescription('Up to 4 ads from the same sub category'),
            'can_manage' => (new BooleanType())->setDescription('True when the caller may edit or delete the ad'),
        ], ['announcement', 'related', 'can_manage']));
        $this->respond('post', 'announcements', 201, $announcement('Annonce envoyée. Elle sera visible après validation par un administrateur.'));
        $this->respond('post', 'announcements/{id}', 200, $announcement('Annonce mise à jour avec succès.'));
        $this->respond('put', 'admin/announcements/{id}/validate', 200, $announcement('Annonce validée avec succès.'));

        $this->respond('post', 'register', 201, $session('Votre compte a été créé avec succès.'));
        $this->respond('post', 'login', 200, $session('Bienvenue aimen !'));
        $this->respond('get', 'me', 200, $this->object(['user' => $this->ref('User')], ['user']));
        $this->respond('get', 'admin/users', 200, $this->ref('UserPage'));

        $this->respond('get', 'categories', 200, $this->object([
            'categories' => (new ArrayType())->setItems($this->ref('Category')),
            'groups' => (new ArrayType())->setItems($this->object([
                'slug' => $this->string(null, 'emploi'),
                'value' => $this->string(null, 'emploi & services'),
                'label' => $this->string(null, 'Emploi & services'),
            ], ['slug', 'value', 'label'])),
        ], ['categories', 'groups']));
        $this->respond('get', 'admin/categories/{id}', 200, $this->object(['category' => $this->ref('Category')], ['category']));
        $this->respond('post', 'admin/categories', 201, $this->object([...$message('Catégorie ajoutée avec succès.'), 'category' => $this->ref('Category')], ['message', 'category']));
        $this->respond('put', 'admin/categories/{id}', 200, $this->object([...$message('Catégorie mise à jour avec succès.'), 'category' => $this->ref('Category')], ['message', 'category']));

        $this->respond('get', 'cities', 200, $this->object(['cities' => (new ArrayType())->setItems($this->ref('City'))], ['cities']));
        $this->respond('get', 'admin/cities/{id}', 200, $this->object(['city' => $this->ref('City')], ['city']));
        $this->respond('post', 'admin/cities', 201, $this->object([...$message('Ville ajoutée avec succès.'), 'city' => $this->ref('City')], ['message', 'city']));
        $this->respond('put', 'admin/cities/{id}', 200, $this->object([...$message('Ville mise à jour avec succès.'), 'city' => $this->ref('City')], ['message', 'city']));
    }

    /** Replaces the inferred response for one status code. */
    private function respond(string $method, string $path, int $code, Type $schema): void
    {
        $operation = $this->operation($method, $path);
        if (!$operation) {
            return;
        }

        $operation->responses = array_values(array_filter(
            $operation->responses ?? [],
            fn ($response) => !($response instanceof Response && in_array($response->code, [200, 201], true)),
        ));
        array_unshift($operation->responses, Response::make($code)->description('')->setContent('application/json', Schema::fromType($schema)));
    }

    private function operation(string $method, string $path): ?Operation
    {
        foreach ($this->openApi->paths as $item) {
            if (trim($item->path, '/') === $path && isset($item->operations[$method])) {
                return $item->operations[$method];
            }
        }

        return null;
    }

    private function eachOperation(callable $callback): void
    {
        foreach ($this->openApi->paths as $item) {
            foreach ($item->operations as $operation) {
                $callback($operation);
            }
        }
    }

    private function object(array $properties, array $required = []): ObjectType
    {
        $object = new ObjectType();
        foreach ($properties as $name => $type) {
            $object->addProperty($name, $type);
        }

        return $object->setRequired($required);
    }

    private function ref(string $schema): Reference
    {
        return new Reference('schemas', $schema, $this->openApi->components);
    }

    private function string(?string $description = null, ?string $example = null): StringType
    {
        $type = new StringType();
        if ($description) {
            $type->setDescription($description);
        }
        if ($example) {
            $type->example($example);
        }

        return $type;
    }

    private function date(): StringType
    {
        return (new StringType())->format('date-time');
    }

    private function query(string $name, Type $type, string $description, $example = null): Parameter
    {
        $parameter = Parameter::make($name, 'query')->setSchema(Schema::fromType($type))->description($description);

        return $example === null ? $parameter : $parameter->example($example);
    }
}
