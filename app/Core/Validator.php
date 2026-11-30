<?php
declare(strict_types=1);

namespace App\Core;

/**
 * Noteikumi: required, email, min:N, max:N, numeric, integer, between:a,b, in:a,b,c,
 *            confirmed, url, unique:table,column, date, nullable, array, accepted
 */
final class Validator
{
    private array $errors = [];
    private array $validated = [];

    private const NAMES = [
        'name' => 'Vārds', 'email' => 'E-pasts', 'password' => 'Parole', 'headline' => 'Virsraksts',
        'bio' => 'Apraksts', 'title' => 'Virsraksts', 'body' => 'Teksts', 'message' => 'Ziņa',
        'rating' => 'Vērtējums', 'budget_max' => 'Budžets', 'subject_id' => 'Priekšmets', 'level_id' => 'Līmenis',
        'city_id' => 'Pilsēta', 'video_url' => 'Video saite', 'phone' => 'Tālrunis', 'reason' => 'Iemesls',
    ];

    public function __construct(private readonly array $data, private readonly array $rules)
    {
        $this->run();
    }

    private function run(): void
    {
        foreach ($this->rules as $field => $ruleset) {
            $rules = is_array($ruleset) ? $ruleset : explode('|', $ruleset);
            $value = $this->data[$field] ?? null;
            if (is_string($value)) {
                $value = trim($value);
            }
            $empty = $value === null || $value === '' || $value === [];
            if ($empty && in_array('nullable', $rules, true)) {
                $this->validated[$field] = null;
                continue;
            }
            foreach ($rules as $rule) {
                [$name, $arg] = array_pad(explode(':', $rule, 2), 2, null);
                $error = $this->check($field, $name, $arg, $value, $empty);
                if ($error) {
                    $this->errors[$field] = $error;
                    break;
                }
            }
            if (!isset($this->errors[$field])) {
                $this->validated[$field] = $value;
            }
        }
    }

    private function check(string $field, string $rule, ?string $arg, mixed $value, bool $empty): ?string
    {
        $label = self::NAMES[$field] ?? ucfirst(str_replace('_', ' ', $field));
        $len = is_string($value) ? mb_strlen($value) : 0;
        return match ($rule) {
            'nullable' => null,
            'required' => $empty ? "Lauks „{$label}” ir obligāts." : null,
            'accepted' => in_array($value, ['1', 'on', 1, true], true) ? null : 'Lūdzu, apstiprini.',
            'email' => !$empty && !filter_var($value, FILTER_VALIDATE_EMAIL) ? 'Ievadi derīgu e-pasta adresi.' : null,
            'min' => $this->isNumericField($field)
                ? ((float) $value < (float) $arg ? "Vērtībai jābūt vismaz {$arg}." : null)
                : (is_array($value) ? (count($value) < (int) $arg ? "Izvēlies vismaz {$arg}." : null)
                    : ($len < (int) $arg ? "Jābūt vismaz {$arg} rakstzīmēm." : null)),
            'max' => $this->isNumericField($field)
                ? ((float) $value > (float) $arg ? "Vērtība nedrīkst pārsniegt {$arg}." : null)
                : (is_array($value) ? (count($value) > (int) $arg ? "Ne vairāk kā {$arg}." : null)
                    : ($len > (int) $arg ? "Ne vairāk kā {$arg} rakstzīmes." : null)),
            'numeric' => !$empty && !is_numeric($value) ? 'Jābūt skaitlim.' : null,
            'integer' => !$empty && filter_var($value, FILTER_VALIDATE_INT) === false ? 'Jābūt veselam skaitlim.' : null,
            'between' => (function () use ($arg, $value) {
                [$a, $b] = explode(',', (string) $arg);
                return ((float) $value < (float) $a || (float) $value > (float) $b) ? "Vērtībai jābūt no {$a} līdz {$b}." : null;
            })(),
            'in' => !$empty && !in_array((string) $value, explode(',', (string) $arg), true) ? 'Nederīga izvēle.' : null,
            'confirmed' => $value !== ($this->data[$field . '_confirmation'] ?? null) ? 'Paroles nesakrīt.' : null,
            'url' => !$empty && !filter_var($value, FILTER_VALIDATE_URL) ? 'Ievadi derīgu saiti (https://…).' : null,
            'date' => !$empty && strtotime((string) $value) === false ? 'Nederīgs datums.' : null,
            'array' => !is_array($value) ? 'Nederīga vērtība.' : null,
            'unique' => (function () use ($arg, $value) {
                [$table, $col] = explode(',', (string) $arg);
                return Database::value("SELECT 1 FROM $table WHERE lower($col) = lower(?)", [$value]) ? 'Šāds ieraksts jau eksistē.' : null;
            })(),
            'exists' => (function () use ($arg, $value) {
                [$table, $col] = explode(',', (string) $arg);
                return Database::value("SELECT 1 FROM $table WHERE $col = ?", [$value]) ? null : 'Nederīga izvēle.';
            })(),
            default => throw new \LogicException("Nezināms noteikums: $rule"),
        };
    }

    private function isNumericField(string $field): bool
    {
        $r = $this->rules[$field] ?? [];
        $r = is_array($r) ? $r : explode('|', $r);
        return in_array('numeric', $r, true) || in_array('integer', $r, true);
    }

    public function fails(): bool
    {
        return $this->errors !== [];
    }

    public function errors(): array
    {
        return $this->errors;
    }

    public function validated(): array
    {
        return $this->validated;
    }
}
