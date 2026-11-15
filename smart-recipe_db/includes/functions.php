<?php

function e($value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
}

function recipeEmoji(string $recipeName): string
{
    $name = function_exists('mb_strtolower') ? mb_strtolower($recipeName, 'UTF-8') : strtolower($recipeName);
    if (strpos($name, 'nasi') !== false || strpos($name, 'mie') !== false) return '🍚';
    if (strpos($name, 'telur') !== false || strpos($name, 'dadar') !== false) return '🍳';
    if (strpos($name, 'kangkung') !== false || strpos($name, 'sayur') !== false) return '🥬';
    if (strpos($name, 'ayam') !== false) return '🍗';
    if (strpos($name, 'ikan') !== false) return '🐟';
    if (strpos($name, 'minum') !== false || strpos($name, 'jus') !== false) return '🥤';
    return '🍲';
}

function categoryEmoji(string $categoryName): string
{
    $name = function_exists('mb_strtolower') ? mb_strtolower($categoryName, 'UTF-8') : strtolower($categoryName);
    if (strpos($name, 'utama') !== false) return '🍛';
    if (strpos($name, 'ringan') !== false) return '🧁';
    if (strpos($name, 'minuman') !== false) return '🥤';
    if (strpos($name, 'tradisional') !== false) return '🥘';
    if (strpos($name, 'sehat') !== false) return '🥗';
    return '🍽️';
}

function recipeImageUrl(?string $imageName, string $baseUrl = ''): ?string
{
    if (!$imageName) return null;
    $safeName = basename($imageName);
    $imagePath = dirname(__DIR__) . '/assets/images/' . $safeName;
    if (!is_file($imagePath)) return null;
    return $baseUrl . 'assets/images/' . rawurlencode($safeName);
}

function recipeIllustrationUrl(string $recipeName, string $baseUrl = ''): string
{
    $name = function_exists('mb_strtolower') ? mb_strtolower($recipeName, 'UTF-8') : strtolower($recipeName);
    if (strpos($name, 'nasi') !== false || strpos($name, 'mie') !== false) {
        $file = 'rice-bowl.svg';
    } elseif (strpos($name, 'telur') !== false || strpos($name, 'dadar') !== false) {
        $file = 'omelette.svg';
    } elseif (strpos($name, 'kangkung') !== false || strpos($name, 'sayur') !== false) {
        $file = 'vegetables.svg';
    } else {
        $file = 'soup.svg';
    }
    return $baseUrl . 'assets/images/illustrations/' . $file;
}

function getIngredientsByRecipe(PDO $conn, array $recipeIds): array
{
    $ids = array_values(array_unique(array_filter(array_map('intval', $recipeIds), static function ($id) {
        return $id > 0;
    })));
    if (!$ids) return [];

    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $sql = "SELECT rb.id_resep, b.id_bahan, b.nama_bahan, rb.takaran
            FROM resep_bahan rb
            INNER JOIN bahan b ON b.id_bahan = rb.id_bahan
            WHERE rb.id_resep IN ($placeholders)
            ORDER BY rb.id_resep ASC, b.nama_bahan ASC";
    $statement = $conn->prepare($sql);
    $statement->execute($ids);

    $result = [];
    foreach ($statement->fetchAll() as $row) {
        $result[(int) $row['id_resep']][] = $row;
    }
    return $result;
}

function splitIngredientSearch(string $query): array
{
    $parts = preg_split('/[,;\n]+/u', $query) ?: [];
    $terms = [];
    foreach ($parts as $part) {
        $term = trim($part);
        if ($term !== '') {
            $key = function_exists('mb_strtolower') ? mb_strtolower($term, 'UTF-8') : strtolower($term);
            $terms[$key] = $term;
        }
    }
    return array_values($terms);
}

function textContains(string $text, string $search): bool
{
    if ($search === '') return false;
    if (function_exists('mb_stripos')) return mb_stripos($text, $search, 0, 'UTF-8') !== false;
    return stripos($text, $search) !== false;
}

function calculateRecipeMatch(array $ingredients, array $searchTerms): array
{
    $matched = [];
    $missing = [];
    $foundTerms = [];
    foreach ($ingredients as $ingredient) {
        $ingredientName = (string) $ingredient['nama_bahan'];
        $isMatched = false;
        foreach ($searchTerms as $term) {
            if (textContains($ingredientName, $term) || textContains($term, $ingredientName)) {
                $isMatched = true;
                $key = function_exists('mb_strtolower') ? mb_strtolower($term, 'UTF-8') : strtolower($term);
                $foundTerms[$key] = true;
            }
        }
        if ($isMatched) $matched[] = $ingredient;
        else $missing[] = $ingredient;
    }
    $total = count($ingredients);
    $percent = $total > 0 ? (int) round((count($matched) / $total) * 100) : 0;
    return [
        'matched' => $matched,
        'missing' => $missing,
        'matched_count' => count($matched),
        'total_count' => $total,
        'match_percent' => $percent,
        'found_terms_count' => count($foundTerms),
    ];
}

function formatNutrition($value): string
{
    return number_format((float) ($value ?? 0), 0, ',', '.');
}
