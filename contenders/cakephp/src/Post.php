<?php

declare(strict_types=1);

namespace DbInterop\Benchmarks\CakePhp;

use Cake\ORM\Entity;

/**
 * @property int $id
 * @property int $user_id
 * @property string $title
 * @property string $body
 * @property \DateTimeImmutable $created_at
 * @property ?User $author
 */
final class Post extends Entity {}
