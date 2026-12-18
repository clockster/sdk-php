<?php

declare(strict_types=1);

/**
 * Compares the public API with a release and fails where code written against that release stops
 * working: `php scripts/check_compat.php v1.0.0`. The report is Markdown on stdout.
 */

const SHAPES = 'Generated/Shapes.php';

// A warning on stdout would end up inside the dump.
ini_set('display_errors', 'stderr');

function fail(string $message): never
{
    fwrite(STDERR, $message . PHP_EOL);

    exit(2);
}

function run(string $command): string
{
    exec($command, $output, $status);

    if ($status !== 0) {
        fail(sprintf('`%s` failed with %d.', $command, $status));
    }

    return implode("\n", $output);
}

function type(?ReflectionType $type): string
{
    return $type === null ? 'mixed' : (string) $type;
}

function visibility(ReflectionClassConstant|ReflectionProperty|ReflectionMethod $member): string
{
    return $member->isPublic() ? 'public' : 'protected';
}

/**
 * Every class under the directory, as code outside the package reaches it.
 *
 * @return array<string, array<string, mixed>>
 */
function dump(string $root): array
{
    spl_autoload_register(static function (string $class) use ($root): void {
        $path = $root . '/' . str_replace('\\', '/', substr($class, strlen('Clockster\\'))) . '.php';

        if (str_starts_with($class, 'Clockster\\') && is_file($path)) {
            require $path;
        }
    });

    $names = [];

    foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS)) as $file) {
        $path = substr((string) $file, strlen($root) + 1);

        if (str_ends_with($path, '.php')) {
            $names[] = 'Clockster\\' . str_replace('/', '\\', substr($path, 0, -strlen('.php')));
        }
    }

    sort($names);
    $found = [];

    foreach ($names as $name) {
        $class = new ReflectionClass($name);
        // Protected members are reached only by extending the class.
        $seen = static fn (ReflectionClassConstant|ReflectionProperty|ReflectionMethod $member): bool => $member->isPublic() || (!$class->isFinal() && $member->isProtected());
        $ancestors = $class->getInterfaceNames();

        for ($parent = $class->getParentClass(); $parent !== false; $parent = $parent->getParentClass()) {
            $ancestors[] = $parent->getName();
        }

        $entry = [
            'kind' => match (true) {
                $class->isInterface() => 'interface',
                $class->isTrait() => 'trait',
                $class->isEnum() => 'enum',
                default => 'class',
            },
            'final' => $class->isFinal(),
            'abstract' => $class->isAbstract() && !$class->isInterface(),
            'ancestors' => $ancestors,
            'constants' => [],
            'properties' => [],
            'methods' => [],
        ];

        foreach (array_filter($class->getReflectionConstants(), $seen) as $constant) {
            $entry['constants'][$constant->getName()] = [
                'visibility' => visibility($constant),
                'type' => get_debug_type($constant->getValue()),
            ];
        }

        foreach (array_filter($class->getProperties(), $seen) as $property) {
            $entry['properties'][$property->getName()] = [
                'visibility' => visibility($property),
                'type' => type($property->getType()),
                'static' => $property->isStatic(),
                'readonly' => $property->isReadOnly(),
            ];
        }

        foreach (array_filter($class->getMethods(), $seen) as $method) {
            $entry['methods'][$method->getName()] = [
                'visibility' => visibility($method),
                'static' => $method->isStatic(),
                // In a final class every method is final already.
                'final' => $method->isFinal() && !$class->isFinal(),
                'abstract' => $method->isAbstract(),
                'returns' => type($method->getReturnType()),
                'parameters' => array_map(static fn (ReflectionParameter $parameter): array => [
                    'name' => $parameter->getName(),
                    'type' => type($parameter->getType()),
                    'optional' => $parameter->isOptional(),
                    'variadic' => $parameter->isVariadic(),
                    'byReference' => $parameter->isPassedByReference(),
                ], $method->getParameters()),
            ];
        }

        $found[$name] = $entry;
    }

    return $found;
}

/** @return list<string> */
function atoms(string $type): array
{
    $atoms = explode('|', str_starts_with($type, '?') ? substr($type, 1) . '|null' : $type);
    sort($atoms);

    return $atoms;
}

/** Whether every value of the first type is a value of the second. */
function within(string $narrow, string $wide): bool
{
    return in_array('mixed', atoms($wide), true) || array_diff(atoms($narrow), atoms($wide)) === [];
}

/**
 * Whether every call the old arguments allowed still works with the new ones, named arguments too.
 *
 * @param list<array<string, mixed>> $old
 * @param list<array<string, mixed>> $new
 */
function accepts(array $old, array $new): bool
{
    foreach (array_slice($new, count($old)) as $gained) {
        if (!$gained['optional']) {
            return false;
        }
    }

    foreach ($old as $at => $was) {
        $now = $new[$at] ?? null;

        if ($now === null
            || $now['name'] !== $was['name']
            || ($was['optional'] && !$now['optional'])
            || $now['variadic'] !== $was['variadic']
            || $now['byReference'] !== $was['byReference']
            || !within($was['type'], $now['type'])) {
            return false;
        }
    }

    return true;
}

/** @param list<array<string, mixed>> $parameters */
function listed(array $parameters): string
{
    return implode(', ', array_map(static fn (array $parameter): string => sprintf(
        '%s %s%s$%s%s',
        $parameter['type'],
        $parameter['byReference'] ? '&' : '',
        $parameter['variadic'] ? '...' : '',
        $parameter['name'],
        $parameter['optional'] && !$parameter['variadic'] ? ' = …' : '',
    ), $parameters));
}

/**
 * What changed in a member that breaks code using it, each phrased to follow the member's name.
 *
 * @param array<string, mixed> $before
 * @param array<string, mixed> $after
 *
 * @return list<string>
 */
function changes(string $kind, array $before, array $after, bool $interface): array
{
    $changes = [];

    if ($before['visibility'] === 'public' && $after['visibility'] !== 'public') {
        $changes[] = 'became protected';
    }

    if (($after['static'] ?? false) !== ($before['static'] ?? false)) {
        $changes[] = $after['static'] ? 'became static' : 'is no longer static';
    }

    if ($kind === 'constants' && $after['type'] !== $before['type']) {
        $changes[] = sprintf('is now %s, was %s', $after['type'], $before['type']);
    }

    if ($kind === 'properties') {
        if ($after['readonly'] && !$before['readonly']) {
            $changes[] = 'became readonly';
        }

        // A readonly property is only read, so it may narrow.
        $kept = $after['readonly'] ? within($after['type'], $before['type']) : atoms($after['type']) === atoms($before['type']);

        if (!$kept) {
            $changes[] = sprintf('is now %s, was %s', $after['type'], $before['type']);
        }
    }

    if ($kind === 'methods') {
        if ($after['final'] && !$before['final']) {
            $changes[] = 'became final';
        }

        if ($after['abstract'] && !$before['abstract']) {
            $changes[] = 'must now be implemented';
        }

        // An interface's methods are implemented as well as called, so they must stay as they were.
        $returns = $interface ? atoms($after['returns']) === atoms($before['returns']) : within($after['returns'], $before['returns']);
        $arguments = $interface ? $after['parameters'] === $before['parameters'] : accepts($before['parameters'], $after['parameters']);

        if (!$returns) {
            $changes[] = sprintf('returns %s, was %s', $after['returns'], $before['returns']);
        }

        if (!$arguments) {
            $changes[] = sprintf('took (%s) and now takes (%s)', listed($before['parameters']), listed($after['parameters']));
        }
    }

    return $changes;
}

/**
 * Each shape's type, by its name, on one line.
 *
 * @return array<string, string>
 */
function shapes(string $root): array
{
    $path = $root . '/' . SHAPES;
    $found = [];
    $name = null;

    foreach (explode("\n", is_file($path) ? (string) file_get_contents($path) : '') as $line) {
        $line = preg_replace('/^\s*\*\s?/', '', $line);

        if (preg_match('/^@phpstan-type (\w+) (.*)$/', $line, $match)) {
            [, $name, $found[$match[1]]] = $match;
        } elseif ($name !== null && substr_count($found[$name], '{') > substr_count($found[$name], '}')) {
            $found[$name] .= ' ' . trim($line);
        } else {
            $name = null;
        }
    }

    return $found;
}

/**
 * The keys of every `array{}` in a type, as paths under the prefix.
 *
 * @return list<string>
 */
function keys(string $type, string $prefix): array
{
    $found = [];
    $offset = 0;

    while (($open = strpos($type, 'array{', $offset)) !== false) {
        $depth = 0;
        $entry = '';
        $entries = [];

        for ($at = $open + strlen('array'); $at < strlen($type); $at++) {
            $char = $type[$at];
            $depth += match ($char) {
                '{', '<', '(' => 1,
                '}', '>', ')' => -1,
                default => 0,
            };

            if ($depth === 0 || ($depth === 1 && $char === ',')) {
                $entries[] = $entry;
                $entry = '';
            } elseif ($depth > 1 || $char !== '{') {
                $entry .= $char;
            }

            if ($depth === 0) {
                break;
            }
        }

        foreach (array_filter(array_map('trim', $entries)) as $pair) {
            [$key, $value] = explode(':', $pair, 2) + [1 => ''];
            $path = $prefix . '.' . rtrim(trim($key, " '\""), '?');
            $found = [...$found, $path, ...keys($value, $path)];
        }

        $offset = $at + 1;
    }

    return $found;
}

/** @return list<string> */
function literals(string $type): array
{
    preg_match_all("/'[^']*'/", $type, $found);

    return $found[0];
}

/** @return array<string, array<string, mixed>> */
function dumped(string $root): array
{
    $json = run(sprintf('%s %s --dump %s', escapeshellarg(PHP_BINARY), escapeshellarg(__FILE__), escapeshellarg($root)));

    return json_decode($json, true, flags: JSON_THROW_ON_ERROR);
}

if (($argv[1] ?? '') === '--dump') {
    echo json_encode(dump($argv[2]), JSON_THROW_ON_ERROR);

    exit(0);
}

$tag = $argv[1] ?? fail('Usage: php scripts/check_compat.php <tag>');
chdir(__DIR__ . '/..');
$scratch = sys_get_temp_dir() . '/compat-' . bin2hex(random_bytes(4));
mkdir($scratch);
register_shutdown_function(static fn () => exec('rm -rf ' . escapeshellarg($scratch)));
run(sprintf('git archive --output=%s %s src', escapeshellarg($scratch . '/base.tar'), escapeshellarg($tag)));
run(sprintf('tar -xf %s -C %s', escapeshellarg($scratch . '/base.tar'), escapeshellarg($scratch)));

$was = dumped($scratch . '/src');
$now = dumped(getcwd() . '/src');
$breaks = [];
$added = [];
$changed = [];

foreach ($was as $class => $old) {
    $new = $now[$class] ?? null;

    if ($new === null) {
        $breaks[] = sprintf('`%s` was removed', $class);

        continue;
    }

    if ($new['kind'] !== $old['kind']) {
        $breaks[] = sprintf('`%s` changed from %s to %s', $class, $old['kind'], $new['kind']);

        continue;
    }

    foreach (['final', 'abstract'] as $flag) {
        if ($new[$flag] && !$old[$flag]) {
            $breaks[] = sprintf('`%s` became %s', $class, $flag);
        }
    }

    foreach (array_diff($old['ancestors'], $new['ancestors']) as $ancestor) {
        $breaks[] = sprintf('`%s` no longer extends or implements `%s`', $class, $ancestor);
    }

    foreach (['constants' => '`%s::%s`', 'properties' => '`%s::$%s`', 'methods' => '`%s::%s()`'] as $kind => $format) {
        foreach ($old[$kind] as $name => $before) {
            $label = sprintf($format, $class, $name);

            if (!isset($new[$kind][$name])) {
                $breaks[] = $label . ' was removed';

                continue;
            }

            $after = $new[$kind][$name];
            $broken = changes($kind, $before, $after, $new['kind'] === 'interface');

            foreach ($broken as $change) {
                $breaks[] = $label . ' ' . $change;
            }

            $gained = array_diff(array_column($after['parameters'] ?? [], 'name'), array_column($before['parameters'] ?? [], 'name'));

            foreach ($gained as $parameter) {
                $added[] = sprintf('`%s::%s($%s)`', $class, $name, $parameter);
            }

            if ($broken === [] && $gained === [] && $after !== $before) {
                $changed[] = $label;
            }
        }

        foreach (array_diff_key($new[$kind], $old[$kind]) as $name => $after) {
            $label = sprintf($format, $class, $name);

            if ($after['abstract'] ?? false) {
                $breaks[] = $label . ' must now be implemented';
            } else {
                $added[] = $label;
            }
        }
    }
}

foreach (array_keys(array_diff_key($now, $was)) as $class) {
    $added[] = sprintf('`%s`', $class);
}

$before = shapes($scratch . '/src');
$after = shapes(getcwd() . '/src');

foreach (array_keys(array_diff_key($before, $after)) as $shape) {
    $breaks[] = sprintf('shape `%s` was removed', $shape);
}

foreach (array_keys(array_diff_key($after, $before)) as $shape) {
    $added[] = sprintf('shape `%s`', $shape);
}

// Shapes are read by a static analyser alone, so what they gain or lose is listed, not judged.
foreach (array_intersect_key($after, $before) as $shape => $type) {
    $had = keys($before[$shape], $shape);
    $has = keys($type, $shape);
    $values = str_contains($type, 'array{') ? [] : array_diff(literals($type), literals($before[$shape]));

    foreach ([...array_diff($has, $had), ...$values] as $item) {
        $added[] = str_contains($item, "'") ? sprintf('shape `%s` value %s', $shape, $item) : sprintf('shape `%s`', $item);
    }

    foreach (array_diff($had, $has) as $key) {
        $changed[] = sprintf('shape `%s` was removed', $key);
    }

    if (array_diff($has, $had) === [] && array_diff($had, $has) === [] && $values === [] && $type !== $before[$shape]) {
        $changed[] = sprintf('shape `%s`', $shape);
    }
}

echo "### API against {$tag}\n\n";
echo $breaks === [] ? "No breaking change.\n" : '- ' . implode("\n- ", $breaks) . "\n";
echo $added === [] ? '' : "\nAdded:\n\n- " . implode("\n- ", $added) . "\n";
echo $changed === [] ? '' : "\nChanged:\n\n- " . implode("\n- ", $changed) . "\n";

exit($breaks === [] ? 0 : 1);
