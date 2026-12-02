<?php
declare(strict_types=1);

namespace Paysera\Bundle\CodeGeneratorBundle\Service;

use Paysera\Bundle\CodeGeneratorBundle\Entity\Definition\DateTimeTypeDefinition;
use Paysera\Bundle\CodeGeneratorBundle\Entity\Definition\PropertyDefinition;

class PropertyTypeResolver
{
    private const UNION_SEPARATOR = '|';
    private const NULLABLE_UNION_MEMBERS = 2;
    private const NULLABLE_SHORTHAND_SUFFIX = '?';
    private const NULL_TYPE_NAME = 'nil';

    public function resolveType(array $definition) : ?string
    {
        if (!isset($definition['type'])) {
            return null;
        }

        return $this->resolveNullableType($definition) ?? $definition['type'];
    }

    public function isNullable(array $definition) : bool
    {
        return $this->resolveNullableType($definition) !== null;
    }

    public function hasNullMember(array $definition) : bool
    {
        if (!isset($definition['type'])) {
            return false;
        }

        if ($this->hasNullableShorthandSuffix($definition['type'])) {
            return true;
        }

        return count($this->filterNullTypeNames($this->splitUnionMembers($definition['type']))) > 0;
    }

    public function isDateTime(array $definition) : bool
    {
        $type = $this->resolveType($definition);

        return (
            in_array($type, DateTimeTypeDefinition::$supportedTypes, true)
            || (
                $type === PropertyDefinition::TYPE_INTEGER
                && array_key_exists(DateTimeTypeDefinition::ANNOTATION_TIMESTAMP, $definition)
            )
        );
    }

    private function resolveNullableType(array $definition) : ?string
    {
        if (!isset($definition['type'])) {
            return null;
        }

        $unwrappedType = $this->unwrapNullableType($definition['type']);
        if ($unwrappedType === null || !$this->isExpressibleType($unwrappedType)) {
            return null;
        }

        return $unwrappedType;
    }

    private function unwrapNullableType(string $type) : ?string
    {
        if ($this->hasNullableShorthandSuffix($type)) {
            return trim(substr($type, 0, -1));
        }

        $members = $this->splitUnionMembers($type);
        if (count($members) !== self::NULLABLE_UNION_MEMBERS) {
            return null;
        }

        $nilPositions = array_keys($this->filterNullTypeNames($members));
        if (count($nilPositions) !== 1) {
            return null;
        }

        return $members[$nilPositions[0] === 0 ? 1 : 0];
    }

    private function hasNullableShorthandSuffix(string $type) : bool
    {
        return substr($type, -1) === self::NULLABLE_SHORTHAND_SUFFIX;
    }

    private function splitUnionMembers(string $type) : array
    {
        return array_map('trim', explode(self::UNION_SEPARATOR, $type));
    }

    private function filterNullTypeNames(array $members) : array
    {
        return array_filter($members, [$this, 'isNullTypeName']);
    }

    private function isNullTypeName(string $member) : bool
    {
        return $member === self::NULL_TYPE_NAME;
    }

    private function isExpressibleType(string $type) : bool
    {
        return !(
            $type === ''
            || $type === PropertyDefinition::TYPE_ARRAY
            || $this->isNullTypeName($type)
            || strpos($type, self::UNION_SEPARATOR) !== false
            || $this->hasNullableShorthandSuffix($type)
            || strpos($type, '[]') !== false
        );
    }
}
