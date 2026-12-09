<?php

declare(strict_types=1);

namespace DbInterop\Benchmarks\CakePhp;

use Cake\ORM\Entity;

/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property int $age
 * @property list<Post> $posts
 */
final class User extends Entity {}
