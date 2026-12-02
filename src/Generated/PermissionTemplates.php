<?php

declare(strict_types=1);

namespace Clockster\Generated;

use Clockster\Exception\ApiException;
use Clockster\Exception\TransportException;
use Clockster\Http\Caller;
use Generator;

/**
 * The operations of `$clockster->permissionTemplates`.
 *
 * @phpstan-import-type PermissionTemplatesGetResponse from Shapes
 * @phpstan-import-type PermissionTemplatesListResponse from Shapes
 * @phpstan-import-type PermissionTemplatesListRow from Shapes
 * @phpstan-import-type PermissionTemplatesRole from Shapes
 */
final class PermissionTemplates
{
    public function __construct(private readonly Caller $caller)
    {
    }

    /**
     * Read one permission template.
     *
     * One template by id. Another company's id answers `404`.
     *
     * @param int $id The id of the row, as this API issued it.
     *
     * @return PermissionTemplatesGetResponse
     *
     * @throws ApiException|TransportException
     */
    public function get(int $id): array
    {
        /** @var PermissionTemplatesGetResponse $answer */
        $answer = $this->caller->call(
            'GET',
            sprintf('/company/v3/permission-templates/%d', $id),
        );

        return $answer;
    }

    /**
     * List permission templates.
     *
     * The company's permission templates, ordered by id. Each sets a role and what that role
     * may do; `is_default` marks the one a new employee gets. The abilities themselves are
     * not part of this API: pick a template by its title, and see what it allows in the web
     * application.
     *
     * @param int|null $perPage How many rows one page holds. Defaults to 50.
     * @param string|null $cursor The `meta.next_cursor` of the previous page. Omit it for the first. A cursor is bound to the filters it was issued under — change them and start again.
     * @param string|null $search Free text over the names the section lists.
     * @param string|null $updatedSince Only rows changed at or after this instant (ISO 8601). The cheap way to sync: ask for what moved, not for everything.
     * @param list<string> $include Relations to load, comma-separated. Anything not named is absent
     * from the answer rather than null.
     * @param PermissionTemplatesRole|null $role Only the templates that give this role.
     *
     * @return PermissionTemplatesListResponse
     *
     * @throws ApiException|TransportException
     */
    public function list(
        ?int $perPage = null,
        ?string $cursor = null,
        ?string $search = null,
        ?string $updatedSince = null,
        array $include = [],
        ?string $role = null,
    ): array {
        /** @var PermissionTemplatesListResponse $answer */
        $answer = $this->caller->call(
            'GET',
            '/company/v3/permission-templates',
            [
                'per_page' => $perPage,
                'cursor' => $cursor,
                'search' => $search,
                'updated_since' => $updatedSince,
                'include' => $include,
                'role' => $role,
            ],
        );

        return $answer;
    }

    /**
     * Every row of list(), a page at a time.
     *
     * A refused page is thrown where it was refused, so half a listing is never mistaken for the
     * whole of one. A cursor belongs to the filters it was issued under: change them and walk
     * again.
     *
     * @param int|null $perPage How many rows one page holds. Defaults to 50.
     * @param string|null $search Free text over the names the section lists.
     * @param string|null $updatedSince Only rows changed at or after this instant (ISO 8601). The cheap way to sync: ask for what moved, not for everything.
     * @param list<string> $include Relations to load, comma-separated. Anything not named is absent
     * from the answer rather than null.
     * @param PermissionTemplatesRole|null $role Only the templates that give this role.
     *
     * @return \Generator<int, PermissionTemplatesListRow>
     *
     * @throws ApiException|TransportException
     */
    public function listAll(
        ?int $perPage = null,
        ?string $search = null,
        ?string $updatedSince = null,
        array $include = [],
        ?string $role = null,
    ): Generator {
        $cursor = null;
        $seen = [];

        while (true) {
            $page = $this->list(
                perPage: $perPage,
                search: $search,
                updatedSince: $updatedSince,
                include: $include,
                role: $role,
                cursor: $cursor,
            );

            foreach ($page['data'] as $row) {
                yield $row;
            }

            $cursor = $page['meta']['next_cursor'] ?? null;

            // A cursor that repeats would page until the process is killed, which is worse
            // than stopping.
            if ($cursor === null || isset($seen[$cursor])) {
                return;
            }

            $seen[$cursor] = true;
        }
    }
}
