<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class LineageValidator
{
    // Compute child generation given parent generation (null-safe)
    public static function compute_child_generation($parent_generation)
    {
        if ($parent_generation === null)
            return null;
        return intval($parent_generation) + 1;
    }

    // Validate that child's generation equals parent+1 when both provided
    public static function validate_child_generation($parent_generation, $child_generation)
    {
        if ($parent_generation === null || $child_generation === null)
            return true; // cannot validate
        return intval($child_generation) === intval($parent_generation) + 1;
    }
}
