<?php

declare(strict_types=1);

namespace DbInterop\Benchmarks\CycleMapper;

/**
 * A row of `article_tag`: Cycle maps the link table of a many-to-many relation as an entity of its own.
 */
final class ArticleTag
{
    public ?int $articleId = null;
    public ?int $tagId = null;
}
