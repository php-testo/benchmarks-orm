<?php

declare(strict_types=1);

namespace DbInterop\Benchmarks\CakePhp;

use Cake\ORM\Entity;

/**
 * @property int $id
 * @property string $title
 * @property list<Tag> $tags
 */
final class Article extends Entity {}
